<?php
/**
 * Zeyvro PrestaShop Module
 *
 * @author    Zeyvro <admin@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/MIT  MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Guard de OPcache. Con `opcache.validate_timestamps=0` el servidor puede seguir sirviendo el bytecode
 * cacheado de un .php del módulo aunque el ZIP ya haya puesto en disco una versión distinta (la clase
 * vieja sigue en memoria y no carga las clases nuevas ni los métodos nuevos).
 *
 * Se incluye con `require_once` ANTES que cualquier otra clase del módulo en cada punto de entrada
 * (`zeyvro_deliverydate.php`) y `ensure()` se llama antes de cualquier otro `require_once` del módulo:
 * compara la marca de disco (`filemtime` de `zeyvro_deliverydate.php`, tras `clearstatcache`) con la
 * guardada en `Configuration` y, si no coincide, invalida en OPcache todos los .php del módulo, así la
 * siguiente clase que se requiera en esa misma petición ya se compila desde el disco actual.
 */
class ZeyvroDeliverydateOpcacheGuard
{
    public const CONFIG_KEY = 'ZEYVRODELIVERYDATE_OPCACHE_MTIME';

    /**
     * Sin OPcache cargado (o apagado, o en CLI: la OPcache del proceso CLI no es la del servidor web)
     * no hace nada: nunca rompe la petición.
     */
    public static function ensure(): void
    {
        if (PHP_SAPI === 'cli'
            || !function_exists('opcache_invalidate')
            || !filter_var(ini_get('opcache.enable'), FILTER_VALIDATE_BOOLEAN)
        ) {
            return;
        }

        $moduleDir = dirname(__DIR__);
        $mainFile = $moduleDir . '/zeyvro_deliverydate.php';
        clearstatcache(true, $mainFile);
        $mtime = @filemtime($mainFile);
        if ($mtime === false) {
            return;
        }
        $mtime = (string) $mtime;

        if (!class_exists('Configuration', false)) {
            return;
        }
        if (Configuration::get(self::CONFIG_KEY) === $mtime) {
            return;
        }

        self::invalidateAll($moduleDir);
        // El fichero principal es el que se está ejecutando: invalidarlo lo saca de OPcache y la siguiente
        // petición lo recompilaría tarde. Se recompila desde el disco actual para que quede cacheado.
        if (function_exists('opcache_compile_file')) {
            try {
                @opcache_compile_file($mainFile);
            } catch (Throwable $t) {
                // best-effort: nunca rompe la petición
            }
        }
        Configuration::updateValue(self::CONFIG_KEY, $mtime);
    }

    private static function invalidateAll(string $moduleDir): void
    {
        try {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($moduleDir . '/', FilesystemIterator::SKIP_DOTS)
            );
            foreach ($files as $file) {
                if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
                    @opcache_invalidate($file->getPathname(), true);
                }
            }
        } catch (Throwable $t) {
            // best-effort: nunca rompe la petición
        }
    }
}
