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
 * v2.0.14 — Fecha en carrito, checkout y correos del pedido.
 *
 * Claves nuevas: DD_SHOW_CART, DD_SHOW_CHECKOUT y DD_SHOW_EMAIL (1 = activadas). Solo se crean si no existen: una
 * actualización repetida no pisa lo que el comerciante haya guardado.
 *
 * Ganchos nuevos: displayShoppingCartFooter, displayAfterCarrier y actionEmailAddAfterContent. Cada uno, idempotente:
 * si ya está registrado en todas las tiendas no se toca; si no, `registerHook()` en try/catch y, si lanza (con
 * _PS_MODE_DEV_ activo PrestaShopModuleException, porque comprueba el método sobre la clase vieja aún cargada),
 * inserción idempotente en `hook_module` (una fila por tienda, posición = la última + 1). Devuelve false si algún
 * gancho queda sin registrar.
 *
 * Invalida en OPcache solo los .php del propio módulo (nunca opcache_reset()) y limpia la caché del módulo. Sin
 * tablas. No usa clases del módulo: con OPcache `validate_timestamps=0` el fichero principal viejo puede seguir en
 * memoria. Idempotente.
 *
 * Ganchos que registra: displayShoppingCartFooter, displayAfterCarrier, actionEmailAddAfterContent.
 */
function upgrade_module_2_0_14($module)
{
    foreach (['DD_SHOW_CART', 'DD_SHOW_CHECKOUT', 'DD_SHOW_EMAIL'] as $key) {
        if (Configuration::get($key) === false) {
            Configuration::updateValue($key, 1);
        }
    }

    $allOk = true;
    foreach (['displayShoppingCartFooter', 'displayAfterCarrier', 'actionEmailAddAfterContent'] as $hook) {
        $ok = zeyvro_deliverydate_upgrade_2_0_14_hook_ok($module, $hook);
        if (!$ok) {
            try {
                $module->registerHook($hook);
            } catch (Throwable $t) {
                // registerHook() lanza con _PS_MODE_DEV_ si el método aún no existe en la clase vieja cargada.
            }
            $ok = zeyvro_deliverydate_upgrade_2_0_14_hook_ok($module, $hook);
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
                    'zeyvro_deliverydate upgrade 2.0.14: ' . $hook . ': ' . $t->getMessage(),
                    3, null, 'ZeyvroDeliverydate', 0, true
                );
            }
            $ok = zeyvro_deliverydate_upgrade_2_0_14_hook_ok($module, $hook);
        }
        if (!$ok) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate upgrade 2.0.14: hook ' . $hook . ' not registered',
                3, null, 'ZeyvroDeliverydate', 0, true
            );
            $allOk = false;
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
                'zeyvro_deliverydate upgrade 2.0.14: OPcache not invalidated, the server may still serve the old code',
                2, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }
    $module->clearAllCaches();

    return $allOk;
}

/**
 * ¿Está el gancho registrado para este módulo en todas las tiendas? Función aparte para releer el estado real
 * tras cada intento.
 */
function zeyvro_deliverydate_upgrade_2_0_14_hook_ok($module, $hook)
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
