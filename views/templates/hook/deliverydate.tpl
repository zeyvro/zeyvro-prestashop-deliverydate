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
 * deliverydate.tpl v2
 * Bloque "Recíbelo el [día]" en la ficha de producto.
 *}
<div class="dd-wrapper dd--{$dd_state|escape:'html':'UTF-8'} dd--ctx-{$dd_context|escape:'html':'UTF-8'}" style="{$dd_style|escape:'html':'UTF-8'}">

    {if $dd_show_icon && $dd_icon}
        <span class="dd-icon" aria-hidden="true">{$dd_icon|escape:'html':'UTF-8'}</span>
    {/if}

    {if $dd_state == 'out'}
        <span class="dd-text dd-text--out">
            {$dd_label|escape:'html':'UTF-8'}
        </span>
    {else}
        <span class="dd-text">
            <span class="dd-label">{$dd_label|escape:'html':'UTF-8'}</span>
            {if $dd_date}
                {if $dd_date_bold}
                    <strong class="dd-date">{$dd_date|escape:'html':'UTF-8'}</strong>
                {else}
                    <span class="dd-date">{$dd_date|escape:'html':'UTF-8'}</span>
                {/if}
            {/if}
            {if $dd_countdown > 0}
                <span class="dd-countdown" data-dd-seconds="{$dd_countdown|intval}">{$dd_countdown_label|escape:'html':'UTF-8'} <strong class="dd-countdown__time">{$dd_countdown_time|escape:'html':'UTF-8'}</strong></span>
            {/if}
        </span>
    {/if}

</div>
