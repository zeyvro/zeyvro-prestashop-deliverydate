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
 * v2.0.18 — Plazos calculados con el historial de estados de los pedidos reales.
 *
 * Claves nuevas: DD_AUTO_TIMING (0: apagado), DD_AUTO_DAYS (90) y DD_AUTO_MIN_ORDERS (10). Solo se crean si no
 * existen: una actualización repetida no pisa lo que el comerciante haya guardado. DD_AUTO_STATS (la estadística)
 * la crea el propio módulo al calcularla. Sin tablas y sin ganchos nuevos. Invalida en OPcache solo los .php del
 * propio módulo (nunca opcache_reset()) y limpia la caché del módulo. Idempotente.
 *
 * Ganchos que registra: ninguno.
 */
function upgrade_module_2_0_18($module)
{
    $defaults = ['DD_AUTO_TIMING' => 0, 'DD_AUTO_DAYS' => 90, 'DD_AUTO_MIN_ORDERS' => 10];
    foreach ($defaults as $key => $value) {
        if (Configuration::get($key) === false) {
            Configuration::updateValue($key, $value);
        }
    }

    if (filter_var(ini_get('opcache.enable'), FILTER_VALIDATE_BOOLEAN)) {
        $okOpcache = function_exists('opcache_invalidate');
        if ($okOpcache) {
            try {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator(_PS_MODULE_DIR_ . 'zeyvro_deliverydate/', FilesystemIterator::SKIP_DOTS)
                );
                foreach ($files as $file) {
                    if ($file->isFile() && strtolower($file->getExtension()) === 'php'
                        && !@opcache_invalidate($file->getPathname(), true)
                    ) {
                        $okOpcache = false;
                    }
                }
            } catch (Throwable $e) {
                $okOpcache = false;
            }
        }
        if (!$okOpcache) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate upgrade 2.0.18: OPcache not invalidated, the server may still serve the old code',
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return true;
}
