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
 * v2.0.17 — Cuenta atrás hasta la hora de corte.
 *
 * Claves nuevas: DD_SHOW_COUNTDOWN (1) y DD_LABEL_COUNTDOWN (texto antes del contador). Solo se crean si no existen:
 * una actualización repetida no pisa lo que el comerciante haya guardado. Sin tablas y sin ganchos nuevos (la hoja
 * de JS se carga desde displayHeader, ya registrado). Invalida en OPcache solo los .php del propio módulo (nunca
 * opcache_reset()) y limpia la caché del módulo. Idempotente.
 *
 * Ganchos que registra: ninguno.
 */
function upgrade_module_2_0_17($module)
{
    if (Configuration::get('DD_SHOW_COUNTDOWN') === false) {
        Configuration::updateValue('DD_SHOW_COUNTDOWN', 1);
    }
    if (Configuration::get('DD_LABEL_COUNTDOWN') === false) {
        Configuration::updateValue('DD_LABEL_COUNTDOWN', 'Pídelo en las próximas');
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
                'zeyvro_deliverydate upgrade 2.0.17: OPcache not invalidated, the server may still serve the old code',
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return true;
}
