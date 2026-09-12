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
 * v2.0.6 — runAutoUpgrade() ya no actúa en la gestión de módulos del BO (ver zeyvro_deliverydate.php).
 *
 * Sin cambios de esquema. Como zeyvroseoredirect 1.7.1: invalida en OPcache solo los .php del propio módulo,
 * para que la siguiente petición sirva ya la clase principal nueva. NUNCA opcache_reset(): vaciaría la caché
 * de toda la tienda. Si no puede, lo anota en el log de PrestaShop y la actualización sigue.
 *
 * Idempotente: re-ejecutarlo es inocuo.
 */
function upgrade_module_2_0_6($module)
{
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
                'zeyvro_deliverydate upgrade 2.0.6: OPcache not invalidated, the server may still serve the old code',
                2, null, 'zeyvro_deliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return true;
}
