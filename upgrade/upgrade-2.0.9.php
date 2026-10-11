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
 * v2.0.9 — Base: compatible hasta PrestaShop 9.2.0, trait común, hooks actuales y guard de OPcache.
 *
 * - Hooks: el CSS pasa de `header` a `displayHeader` y se quita `displayProductButtons` (devolvía '' a
 *   propósito). Se desregistran los dos viejos y se registra `displayHeader` (idempotente): `registerHook()` en
 *   try/catch y, si lanza (con _PS_MODE_DEV_ activo PrestaShopModuleException, porque comprueba el método sobre
 *   la clase vieja aún cargada), inserción idempotente en `hook_module` (una fila por tienda, posición = la
 *   última + 1). Devuelve false si `displayHeader` queda sin registrar.
 * - Las claves DD_* no se tocan.
 * - Invalida en OPcache solo los .php del propio módulo, nunca opcache_reset().
 *
 * Sin cambios de esquema. Idempotente: re-ejecutarlo es inocuo. No usa clases del módulo: con OPcache
 * `validate_timestamps=0` el fichero principal viejo puede seguir en memoria.
 *
 * Ganchos que registra: displayHeader.
 */
function upgrade_module_2_0_9($module)
{
    foreach (['header', 'displayProductButtons'] as $old) {
        try {
            if (!$module->unregisterHook($old)) {
                PrestaShopLogger::addLog(
                    'zeyvro_deliverydate upgrade 2.0.9: ' . $old . ' not unregistered',
                    2, null, 'ZeyvroDeliverydate', 0, true
                );
            }
        } catch (Throwable $t) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate upgrade 2.0.9: ' . $old . ': ' . $t->getMessage(),
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }

    $hook = 'displayHeader';
    $ok = zeyvro_deliverydate_upgrade_2_0_9_hook_ok($module, $hook);
    if (!$ok) {
        try {
            $module->registerHook($hook);
        } catch (Throwable $t) {
            // registerHook() lanza con _PS_MODE_DEV_ si el método aún no existe en la clase vieja cargada.
        }
        $ok = zeyvro_deliverydate_upgrade_2_0_9_hook_ok($module, $hook);
    }
    if (!$ok) {
        try {
            $idHook = (int) Hook::getIdByName($hook);
            if (!$idHook) {
                $newHook = new Hook();
                $newHook->name = $hook;
                $newHook->title = $hook;
                $newHook->description = '';
                $newHook->add();
                $idHook = (int) $newHook->id;
            }
            if ($idHook) {
                foreach (Shop::getShops(false, null, true) as $idShop) {
                    $idShop = (int) $idShop;
                    $exists = Db::getInstance()->getValue(
                        'SELECT `id_module` FROM `' . _DB_PREFIX_ . 'hook_module`
                        WHERE `id_module` = ' . (int) $module->id . ' AND `id_hook` = ' . $idHook . ' AND `id_shop` = ' . $idShop
                    );
                    if ($exists) {
                        continue;
                    }
                    $last = Db::getInstance()->getValue(
                        'SELECT MAX(`position`) FROM `' . _DB_PREFIX_ . 'hook_module`
                        WHERE `id_hook` = ' . $idHook . ' AND `id_shop` = ' . $idShop
                    );
                    Db::getInstance()->insert('hook_module', [
                        'id_module' => (int) $module->id,
                        'id_shop' => $idShop,
                        'id_hook' => $idHook,
                        'position' => (int) $last + 1,
                    ]);
                }
            }
        } catch (Throwable $t) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate upgrade 2.0.9: ' . $hook . ': ' . $t->getMessage(),
                3, null, 'ZeyvroDeliverydate', 0, true
            );
        }
        $ok = zeyvro_deliverydate_upgrade_2_0_9_hook_ok($module, $hook);
    }
    if (!$ok) {
        PrestaShopLogger::addLog(
            'zeyvro_deliverydate upgrade 2.0.9: hook ' . $hook . ' not registered',
            3, null, 'ZeyvroDeliverydate', 0, true
        );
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
                'zeyvro_deliverydate upgrade 2.0.9: OPcache not invalidated, the server may still serve the old code',
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return $ok;
}

/**
 * ¿Está el hook registrado para este módulo en todas las tiendas? Función aparte para releer el estado real
 * tras cada intento.
 */
function zeyvro_deliverydate_upgrade_2_0_9_hook_ok($module, $hook)
{
    $shops = array_map('intval', Shop::getShops(false, null, true));
    $rows = (int) Db::getInstance()->getValue(
        'SELECT COUNT(DISTINCT hm.`id_shop`) FROM `' . _DB_PREFIX_ . 'hook_module` hm
        INNER JOIN `' . _DB_PREFIX_ . 'hook` h ON h.`id_hook` = hm.`id_hook`
        WHERE hm.`id_module` = ' . (int) $module->id . ' AND h.`name` = \'' . pSQL($hook) . '\'
        AND hm.`id_shop` IN (' . implode(',', $shops ?: [0]) . ')'
    );

    return $rows >= count($shops);
}
