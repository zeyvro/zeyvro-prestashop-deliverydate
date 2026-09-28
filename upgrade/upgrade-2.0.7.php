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
 * v2.0.7 — Se quita la opción «mostrar en listados y búsqueda»: los temas del núcleo (classic y hummingbird,
 * PS 8.0-9.1) solo llaman a displayProductPriceBlock type after_price en la ficha, así que fuera de ella el
 * bloque no se pintaba nunca.
 *
 * - Desregistra displayProductPriceBlock, que se queda sin uso. Si no puede, lo anota en el log y sigue: un hook
 *   registrado sin método no pinta nada.
 * - Las claves DD_SHOW_LISTING y DD_SHOW_SEARCH NO se borran: son configuración del cliente y el módulo ya no las
 *   lee (uninstall() tampoco borra ninguna clave DD_*).
 * - Como la 2.0.6: invalida en OPcache solo los .php del propio módulo, nunca opcache_reset().
 *
 * Sin cambios de esquema. Idempotente: re-ejecutarlo es inocuo.
 */
function upgrade_module_2_0_7($module)
{
    if (!$module->unregisterHook('displayProductPriceBlock')) {
        PrestaShopLogger::addLog(
            'zeyvro_deliverydate upgrade 2.0.7: displayProductPriceBlock not unregistered',
            2, null, 'zeyvro_deliverydate', 0, true
        );
    }
    if (filter_var(ini_get('opcache.enable'), FILTER_VALIDATE_BOOLEAN)) {
        $ok = function_exists('opcache_invalidate');
        if ($ok) {
            try {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator(_PS_MODULE_DIR_ . 'zeyvro_deliverydate/', FilesystemIterator::SKIP_DOTS)
                );
                foreach ($files as $file) {
                    if ($file->isFile() && strtolower($file->getExtension()) === 'php'
                        && !@opcache_invalidate($file->getPathname(), true)
                    ) {
                        $ok = false;
                    }
                }
            } catch (Throwable $e) {
                $ok = false;
            }
        }
        if (!$ok) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate upgrade 2.0.7: OPcache not invalidated, the server may still serve the old code',
                2, null, 'zeyvro_deliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return true;
}
