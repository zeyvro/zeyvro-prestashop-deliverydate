{**
 * deliverydate.tpl v2
 * Bloque "Recíbelo el [día]" en ficha y listados.
 *}
<div class="dd-wrapper dd--{$dd_state|escape:'html'} dd--ctx-{$dd_context|escape:'html'}" style="{$dd_style|escape:'html'}">

    {if $dd_show_icon && $dd_icon}
        <span class="dd-icon" aria-hidden="true">{$dd_icon|escape:'html'}</span>
    {/if}

    {if $dd_state == 'out'}
        <span class="dd-text dd-text--out">
            {$dd_label|escape:'html'}
        </span>
    {else}
        <span class="dd-text">
            <span class="dd-label">{$dd_label|escape:'html'}</span>
            {if $dd_date}
                {if $dd_date_bold}
                    <strong class="dd-date">{$dd_date|escape:'html'}</strong>
                {else}
                    <span class="dd-date">{$dd_date|escape:'html'}</span>
                {/if}
            {/if}
        </span>
    {/if}

</div>
