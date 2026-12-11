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
 * v2.0.29 — Compatibilidad con PrestaShop 9.2.1: `ps_versions_compliancy` sube su máximo de 9.2.0 a 9.2.1.
 * Aquí no hay nada que migrar: ni base de datos, ni hooks, ni configuración.
 *
 * Idempotente: re-ejecutarlo es inocuo.
 */
function upgrade_module_2_0_29($module)
{
    return true;
}
