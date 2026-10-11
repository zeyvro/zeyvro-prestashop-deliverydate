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
 * v2.0.13 — Configuración por transportista.
 *
 * Clave nueva: DD_CARRIER_RULES (JSON con las reglas por id_reference de transportista, '{}' = sin reglas). Solo se
 * crea si no existe: una actualización repetida no pisa lo que el comerciante haya guardado. Sin tablas y sin ganchos
 * nuevos. Invalida en OPcache solo los .php del propio módulo (nunca opcache_reset()) y limpia la caché del módulo.
 * Idempotente.
 *
 * Ganchos que registra: ninguno.
 */
function upgrade_module_2_0_13($module)
{
    if (Configuration::get('DD_CARRIER_RULES') === false) {
        Configuration::updateValue('DD_CARRIER_RULES', '{}');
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
                'zeyvro_deliverydate upgrade 2.0.13: OPcache not invalidated, the server may still serve the old code',
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return true;
}
