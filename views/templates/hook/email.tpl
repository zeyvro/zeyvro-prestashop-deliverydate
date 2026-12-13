{*
 * Zeyvro - Delivery Date for PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MIT License
 * that is bundled with this package in the file LICENSE.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/MIT
 *
 * @author    Zeyvro <admin@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/MIT  MIT License
 *}
{**
 * email.tpl v2.0.21
 * Bloque de fecha estimada que se añade al HTML del correo de confirmación del pedido.
 *}
<div style="{$dd_email_style|escape:'html':'UTF-8'}">{if $dd_icon}{$dd_icon|escape:'html':'UTF-8'} {/if}{$dd_label|escape:'html':'UTF-8'}{if $dd_date} <strong>{$dd_date|escape:'html':'UTF-8'}</strong>{/if}</div>
