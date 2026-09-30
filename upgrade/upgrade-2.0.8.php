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
 * v2.0.8 — La hoja de estilos no cargaba en PrestaShop 9.1.3: el módulo se registraba en los nombres antiguos
 * `header` y `displayProductButtons`. En 9.1.3 el núcleo crea para ellos filas propias en la tabla de hooks y, al
 * pintar `displayHeader`, no ejecuta lo enganchado a `header`.
 *
 * - Desengancha el módulo de las filas `header` y `displayProductButtons` si existen como filas propias
 *   (Hook::unregisterHook busca el nombre sin alias: donde el núcleo ya guardó el enganche con el nombre nuevo no
 *   toca nada, y el enganche a displayProductAdditionalInfo no se pierde).
 * - Registra `displayHeader` (no hace nada si ya estaba).
 * - Como la 2.0.6 y la 2.0.7: invalida en OPcache solo los .php del propio módulo, nunca opcache_reset().
 *
 * Sin cambios de esquema ni de configuración. Idempotente: re-ejecutarlo es inocuo.
 */
function upgrade_module_2_0_8($module)
{
    $module->unregisterHook('header');
    $module->unregisterHook('displayProductButtons');

    $left = (int) Db::getInstance()->getValue(
        'SELECT COUNT(*) FROM `' . _DB_PREFIX_ . 'hook_module` hm
         INNER JOIN `' . _DB_PREFIX_ . 'hook` h ON h.`id_hook` = hm.`id_hook`
         WHERE hm.`id_module` = ' . (int) $module->id . '
           AND h.`name` IN ("header", "displayProductButtons")'
    );
    if ($left > 0) {
        PrestaShopLogger::addLog(
            'zeyvro_deliverydate upgrade 2.0.8: still registered on the legacy hooks header / displayProductButtons',
            2, null, 'ZeyvroDeliverydate', 0, true
        );
    }

    $registered = (bool) $module->registerHook('displayHeader');
    if (!$registered) {
        PrestaShopLogger::addLog(
            'zeyvro_deliverydate upgrade 2.0.8: displayHeader not registered, the stylesheet will not load',
            3, null, 'ZeyvroDeliverydate', 0, true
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
                'zeyvro_deliverydate upgrade 2.0.8: OPcache not invalidated, the server may still serve the old code',
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return $registered;
}
