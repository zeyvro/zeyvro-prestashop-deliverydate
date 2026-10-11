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
 * config.tpl - Panel de configuración Delivery Date v2
 *}

<style>
/* ===== ADMIN PANEL STYLES ===== */
.dd-admin {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    max-width: 960px;
}
.dd-section {
    background: #fff;
    border: 1px solid #e0e4ea;
    border-radius: 10px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}
.dd-section__header {
    background: #f7f8fa;
    border-bottom: 1px solid #e0e4ea;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.dd-section__header h3 {
    margin: 0;
    font-size: 0.97rem;
    font-weight: 700;
    color: #2c3e50;
}
.dd-section__header .dd-section__icon {
    font-size: 1.2rem;
}
.dd-section__body {
    padding: 20px;
}
.dd-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.dd-grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
}
.dd-field {
    margin-bottom: 14px;
}
.dd-field label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.dd-field input[type="text"],
.dd-field input[type="number"],
.dd-field textarea,
.dd-field select {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #d0d5dd;
    border-radius: 6px;
    font-size: 0.92rem;
    color: #333;
    box-sizing: border-box;
    transition: border-color 0.15s;
}
.dd-field input:focus,
.dd-field textarea:focus {
    border-color: #4285f4;
    outline: none;
    box-shadow: 0 0 0 3px rgba(66,133,244,0.1);
}
.dd-field input[type="color"] {
    width: 48px;
    height: 38px;
    padding: 2px 4px;
    border: 1px solid #d0d5dd;
    border-radius: 6px;
    cursor: pointer;
}
.dd-color-row {
    display: flex;
    align-items: center;
    gap: 8px;
}
.dd-color-row input[type="text"] {
    flex: 1;
    font-family: monospace;
}
.dd-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border: 1px solid #e0e4ea;
    border-radius: 8px;
    background: #f9fafb;
    cursor: pointer;
    transition: background 0.15s;
}
.dd-toggle:hover { background: #f0f4ff; }
.dd-toggle input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #4285f4;
}
.dd-toggle span {
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
}
.dd-toggle small {
    display: block;
    font-size: 0.78rem;
    color: #888;
    font-weight: 400;
}

/* Estado cards */
.dd-state-card {
    border: 2px solid #e0e4ea;
    border-radius: 10px;
    overflow: hidden;
}
.dd-state-card__header {
    padding: 10px 14px;
    font-weight: 700;
    font-size: 0.88rem;
    display: flex;
    align-items: center;
    gap: 8px;
}
.dd-state-card--fast .dd-state-card__header { background: #edfaf0; color: #1a6b3c; border-bottom: 2px solid #b2dfce; }
.dd-state-card--slow .dd-state-card__header { background: #fff8e1; color: #7a5100; border-bottom: 2px solid #ffe082; }
.dd-state-card--out  .dd-state-card__header { background: #fdecea; color: #9b1c1c; border-bottom: 2px solid #f5c6c2; }
.dd-state-card__body { padding: 14px; }

/* Preview */
.dd-preview-box {
    background: #f7f8fa;
    border: 1px dashed #c0c8d8;
    border-radius: 8px;
    padding: 16px 20px;
    margin-top: 4px;
}
.dd-preview-box h4 {
    margin: 0 0 12px;
    font-size: 0.8rem;
    text-transform: uppercase;
    color: #888;
    letter-spacing: 0.05em;
}
.dd-preview-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid transparent;
    font-size: 0.92rem;
    margin-bottom: 8px;
    width: 100%;
    box-sizing: border-box;
}

/* Botón guardar */
.dd-save-bar {
    background: #fff;
    border: 1px solid #e0e4ea;
    border-radius: 10px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}
.dd-save-bar .btn-primary {
    background: #4285f4;
    border-color: #3271d8;
    padding: 10px 28px;
    font-size: 0.97rem;
    font-weight: 600;
    border-radius: 7px;
}
.dd-save-bar .btn-primary:hover { background: #3271d8; }
.dd-hint { font-size: 0.82rem; color: #888; }

hr.dd-sep { border: none; border-top: 1px solid #e8eaed; margin: 14px 0; }
</style>

<div class="dd-admin">
<form action="{$form_action|escape:'html':'UTF-8'}" method="post">

    {* ===== SECCIÓN 1: VISIBILIDAD ===== *}
    <div class="dd-section">
        <div class="dd-section__header">
            <span class="dd-section__icon">👁️</span>
            <h3>Dónde mostrar el bloque de entrega</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-3">
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SHOW_PRODUCT" value="1" {if $DD_SHOW_PRODUCT}checked{/if}>
                    <div>
                        <span>🛒 Ficha de producto</span>
                        <small>Debajo del botón añadir al carrito</small>
                    </div>
                </label>
            </div>
        </div>
    </div>

    {* ===== SECCIÓN 1-bis: CARRITO, CHECKOUT Y CORREOS (v2.0.14) ===== *}
    <div class="dd-section" id="zvddCartMail">
        <div class="dd-section__header">
            <span class="dd-section__icon">🧾</span>
            <h3>Carrito, checkout y correos del pedido</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-3">
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SHOW_CART" value="1" {if $DD_SHOW_CART}checked{/if}>
                    <div>
                        <span>🛍️ Carrito</span>
                        <small>Fecha estimada de todo el pedido, bajo la lista de productos</small>
                    </div>
                </label>
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SHOW_CHECKOUT" value="1" {if $DD_SHOW_CHECKOUT}checked{/if}>
                    <div>
                        <span>💳 Checkout</span>
                        <small>En el paso de envío, tras la lista de transportistas</small>
                    </div>
                </label>
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SHOW_EMAIL" value="1" {if $DD_SHOW_EMAIL}checked{/if}>
                    <div>
                        <span>✉️ Correo de confirmación</span>
                        <small>Fecha estimada al pie del correo de confirmación del pedido, en el idioma del cliente</small>
                    </div>
                </label>
            </div>
        </div>
    </div>

    {* ===== SECCIÓN 1-ter: CUENTA ATRÁS HASTA LA HORA DE CORTE (v2.0.17) ===== *}
    <div class="dd-section" id="zvddCountdown">
        <div class="dd-section__header">
            <span class="dd-section__icon">⏳</span>
            <h3>Cuenta atrás hasta la hora de corte</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-2">
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SHOW_COUNTDOWN" value="1" {if $DD_SHOW_COUNTDOWN}checked{/if}>
                    <div>
                        <span>⏳ Mostrar la cuenta atrás</span>
                        <small>En la ficha, el carrito y el checkout, mientras falte tiempo para la hora límite de pedido de hoy (no sale en fines de semana ni festivos)</small>
                    </div>
                </label>
                <div class="dd-field">
                    <label>Texto antes del contador</label>
                    <input type="text" name="DD_LABEL_COUNTDOWN" value="{$DD_LABEL_COUNTDOWN|escape:'html':'UTF-8'}">
                    <small style="color:#888;font-size:0.78rem">Ej: «Pídelo en las próximas» → Pídelo en las próximas 02:15:09</small>
                </div>
            </div>
        </div>
    </div>

    {* ===== SECCIÓN 1-quater: PLAZOS CALCULADOS CON LOS PEDIDOS REALES (v2.0.18) ===== *}
    <div class="dd-section" id="zvddAuto">
        <div class="dd-section__header">
            <span class="dd-section__icon">📈</span>
            <h3>Plazos calculados con los pedidos reales</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-3">
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_AUTO_TIMING" value="1" {if $DD_AUTO_TIMING}checked{/if}>
                    <div>
                        <span>📈 Usar los plazos reales</span>
                        <small>En el estado «con stock», los días mín. y máx. salen del historial de estados de tus pedidos (pedido → enviado → entregado) en vez de los valores a mano. La regla de un transportista tiene preferencia</small>
                    </div>
                </label>
                <div class="dd-field">
                    <label>Pedidos de los últimos (días)</label>
                    <input type="number" name="DD_AUTO_DAYS" value="{$DD_AUTO_DAYS|escape:'html':'UTF-8'}" min="7" max="365">
                </div>
                <div class="dd-field">
                    <label>Pedidos mínimos para fiarse</label>
                    <input type="number" name="DD_AUTO_MIN_ORDERS" value="{$DD_AUTO_MIN_ORDERS|escape:'html':'UTF-8'}" min="3" max="1000">
                    <small style="color:#888;font-size:0.78rem">Con menos pedidos entregados se siguen usando los plazos a mano</small>
                </div>
            </div>
            <p class="dd-hint" id="zvddAutoStats">
                {if $dd_auto_stats && $dd_auto_stats.n > 0}
                    Medido con {$dd_auto_stats.n|intval} pedidos enviados y entregados en los últimos {$dd_auto_stats.days|intval} días (días laborables, mediana / percentil 80):
                    preparación {$dd_auto_stats.prep_med|intval} / {$dd_auto_stats.prep_max|intval} ·
                    tránsito {$dd_auto_stats.transit_med|intval} / {$dd_auto_stats.transit_max|intval} ·
                    plazo total {$dd_auto_stats.min|intval} – {$dd_auto_stats.max|intval}.
                    {if $dd_auto_stats.n < $DD_AUTO_MIN_ORDERS}Aún no hay pedidos suficientes: se usan los plazos a mano.{/if}
                {else}
                    Todavía no hay pedidos que hayan pasado por un estado «enviado» y uno «entregado» en este periodo: se usan los plazos a mano.
                {/if}
            </p>
            <p class="dd-hint">Se recalcula al guardar y como mucho una vez al día. Los estados «enviado» y «entregado» son los que marcan así en Pedidos → Estados.</p>
        </div>
    </div>

    {* ===== SECCIÓN 2: COMPORTAMIENTO ===== *}
    <div class="dd-section">
        <div class="dd-section__header">
            <span class="dd-section__icon">⚙️</span>
            <h3>Comportamiento y cálculo de fechas</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-2">
                <div class="dd-field">
                    <label>🕐 Hora límite de pedido (formato 24h)</label>
                    <input type="number" name="DD_CUTOFF_HOUR" value="{$DD_CUTOFF_HOUR|escape:'html':'UTF-8'}" min="0" max="23">
                    <small style="color:#888;font-size:0.78rem">Pedidos antes de esta hora salen el mismo día. Ej: 16 = hasta las 16:00h</small>
                </div>
                <div class="dd-field">
                    <label>🏖️ Festivos (YYYY-MM-DD, uno por línea)</label>
                    <textarea name="DD_HOLIDAYS" rows="4" placeholder="2025-12-25&#10;2025-01-01">{$DD_HOLIDAYS|escape:'html':'UTF-8'}</textarea>
                </div>
            </div>
        </div>
    </div>

    {* ===== SECCIÓN 2-ter: CONFIGURACIÓN POR TRANSPORTISTA (v2.0.13) ===== *}
    <div class="dd-section" id="zvddCarriers">
        <div class="dd-section__header">
            <span class="dd-section__icon">🚚</span>
            <h3>Configuración por transportista</h3>
        </div>
        <div class="dd-section__body">
            <p class="dd-hint">Activa un transportista para darle sus propios plazos. Un campo vacío usa el valor general de este panel. En la ficha de producto se usa el transportista del carrito si tiene regla; si no, el activo con menos días máx.</p>
            {if $dd_carriers}
                <table class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Transportista</th>
                            <th>Activar</th>
                            <th>Rápida mín.</th>
                            <th>Rápida máx.</th>
                            <th>Normal mín.</th>
                            <th>Normal máx.</th>
                            <th>Hora límite</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$dd_carriers item=c}
                            <tr>
                                <td>{$c.name|escape:'html':'UTF-8'}</td>
                                <td><input type="checkbox" name="dd_carrier[{$c.ref|intval}][on]" value="1" {if $c.on}checked{/if}></td>
                                <td><input type="number" name="dd_carrier[{$c.ref|intval}][fmin]" value="{$c.fmin|escape:'html':'UTF-8'}" min="0" max="60" style="width:70px"></td>
                                <td><input type="number" name="dd_carrier[{$c.ref|intval}][fmax]" value="{$c.fmax|escape:'html':'UTF-8'}" min="0" max="60" style="width:70px"></td>
                                <td><input type="number" name="dd_carrier[{$c.ref|intval}][smin]" value="{$c.smin|escape:'html':'UTF-8'}" min="0" max="60" style="width:70px"></td>
                                <td><input type="number" name="dd_carrier[{$c.ref|intval}][smax]" value="{$c.smax|escape:'html':'UTF-8'}" min="0" max="60" style="width:70px"></td>
                                <td><input type="number" name="dd_carrier[{$c.ref|intval}][cutoff]" value="{$c.cutoff|escape:'html':'UTF-8'}" min="0" max="23" style="width:70px"></td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            {else}
                <p class="dd-hint" id="zvddCarriersEmpty">No hay transportistas activos en la tienda.</p>
            {/if}
        </div>
    </div>

    {* ===== SECCIÓN 2-bis: DATOS ESTRUCTURADOS DE ENVÍO (v2.0.12) ===== *}
    <div class="dd-section" id="zvddShipping">
        <div class="dd-section__header">
            <span class="dd-section__icon">🔎</span>
            <h3>Datos estructurados de envío para Google</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-2">
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SCHEMA_SHIPPING" value="1" {if $DD_SCHEMA_SHIPPING}checked{/if}>
                    <div>
                        <span>Añadir OfferShippingDetails en la ficha</span>
                        <small>Plazo de preparación, plazo de tránsito, hora de corte y días laborables, para Google</small>
                    </div>
                </label>
                <div class="dd-field">
                    <label>📦 Días máx. de preparación del pedido</label>
                    <input type="number" name="DD_HANDLING_DAYS" value="{$DD_HANDLING_DAYS|escape:'html':'UTF-8'}" min="0" max="30">
                    <small style="color:#888;font-size:0.78rem">El resto de los días máx. del estado de stock se cuenta como tránsito</small>
                </div>
            </div>
            {if $dd_schema_other}
                <p class="dd-hint" id="zvddShippingOther">⚠️ El módulo «{$dd_schema_other|escape:'html':'UTF-8'}» ya añade datos estructurados y está activo: este módulo no añade los suyos para no duplicarlos.</p>
            {/if}
        </div>
    </div>

    {* ===== SECCIÓN 3: DISEÑO GENERAL ===== *}
    <div class="dd-section">
        <div class="dd-section__header">
            <span class="dd-section__icon">🎨</span>
            <h3>Diseño general del bloque</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-3">
                <div class="dd-field">
                    <label>📏 Tamaño de fuente (rem)</label>
                    <input type="text" name="DD_FONT_SIZE" value="{$DD_FONT_SIZE|escape:'html':'UTF-8'}" placeholder="0.92">
                </div>
                <div class="dd-field">
                    <label>🔲 Radio de bordes (px)</label>
                    <input type="number" name="DD_BORDER_RADIUS" value="{$DD_BORDER_RADIUS|escape:'html':'UTF-8'}" min="0" max="50">
                </div>
                <div class="dd-field">
                    <label>➖ Grosor del borde (px)</label>
                    <input type="number" name="DD_BORDER_WIDTH" value="{$DD_BORDER_WIDTH|escape:'html':'UTF-8'}" min="0" max="10">
                </div>
                <div class="dd-field">
                    <label>↕️ Padding vertical (px)</label>
                    <input type="number" name="DD_PADDING_V" value="{$DD_PADDING_V|escape:'html':'UTF-8'}" min="0" max="40">
                </div>
                <div class="dd-field">
                    <label>↔️ Padding horizontal (px)</label>
                    <input type="number" name="DD_PADDING_H" value="{$DD_PADDING_H|escape:'html':'UTF-8'}" min="0" max="60">
                </div>
            </div>
            <hr class="dd-sep">
            <div class="dd-grid-2">
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_SHOW_ICON" value="1" {if $DD_SHOW_ICON}checked{/if}>
                    <div>
                        <span>Mostrar icono/emoji</span>
                        <small>Muestra el icono antes del texto</small>
                    </div>
                </label>
                <label class="dd-toggle">
                    <input type="checkbox" name="DD_DATE_BOLD" value="1" {if $DD_DATE_BOLD}checked{/if}>
                    <div>
                        <span>Fecha en negrita</span>
                        <small>Resalta la fecha de entrega</small>
                    </div>
                </label>
            </div>
        </div>
    </div>

    {* ===== SECCIÓN 4: ESTADOS ===== *}
    <div class="dd-section">
        <div class="dd-section__header">
            <span class="dd-section__icon">📦</span>
            <h3>Configuración por estado de stock</h3>
        </div>
        <div class="dd-section__body">
            <div class="dd-grid-3">

                {* FAST *}
                <div class="dd-state-card dd-state-card--fast">
                    <div class="dd-state-card__header">🚀 Entrega rápida (en stock)</div>
                    <div class="dd-state-card__body">
                        <div class="dd-field">
                            <label>Icono/Emoji</label>
                            <input type="text" name="DD_ICON_FAST" value="{$DD_ICON_FAST|escape:'html':'UTF-8'}">
                        </div>
                        <div class="dd-field">
                            <label>Texto prefijo</label>
                            <input type="text" name="DD_LABEL_FAST" value="{$DD_LABEL_FAST|escape:'html':'UTF-8'}">
                        </div>
                        <div class="dd-grid-2">
                            <div class="dd-field">
                                <label>Días mín.</label>
                                <input type="number" name="DD_DAYS_FAST_MIN" value="{$DD_DAYS_FAST_MIN|escape:'html':'UTF-8'}" min="0" max="30">
                            </div>
                            <div class="dd-field">
                                <label>Días máx.</label>
                                <input type="number" name="DD_DAYS_FAST_MAX" value="{$DD_DAYS_FAST_MAX|escape:'html':'UTF-8'}" min="0" max="30">
                            </div>
                        </div>
                        <hr class="dd-sep">
                        <div class="dd-field">
                            <label>Color de fondo</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_fast_bg" value="{$DD_FAST_BG|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_FAST_BG').value=this.value">
                                <input type="text" id="DD_FAST_BG" name="DD_FAST_BG" value="{$DD_FAST_BG|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_fast_bg').value=this.value">
                            </div>
                        </div>
                        <div class="dd-field">
                            <label>Color de borde</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_fast_border" value="{$DD_FAST_BORDER|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_FAST_BORDER').value=this.value">
                                <input type="text" id="DD_FAST_BORDER" name="DD_FAST_BORDER" value="{$DD_FAST_BORDER|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_fast_border').value=this.value">
                            </div>
                        </div>
                        <div class="dd-field">
                            <label>Color de texto</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_fast_color" value="{$DD_FAST_COLOR|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_FAST_COLOR').value=this.value">
                                <input type="text" id="DD_FAST_COLOR" name="DD_FAST_COLOR" value="{$DD_FAST_COLOR|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_fast_color').value=this.value">
                            </div>
                        </div>
                        <label class="dd-toggle" style="margin-top:6px">
                            <input type="checkbox" name="DD_FAST_BOLD" value="1" {if $DD_FAST_BOLD}checked{/if}>
                            <span>Texto en negrita</span>
                        </label>
                    </div>
                </div>

                {* SLOW *}
                <div class="dd-state-card dd-state-card--slow">
                    <div class="dd-state-card__header">📦 Entrega normal (bajo stock)</div>
                    <div class="dd-state-card__body">
                        <div class="dd-field">
                            <label>Icono/Emoji</label>
                            <input type="text" name="DD_ICON_SLOW" value="{$DD_ICON_SLOW|escape:'html':'UTF-8'}">
                        </div>
                        <div class="dd-field">
                            <label>Texto prefijo</label>
                            <input type="text" name="DD_LABEL_SLOW" value="{$DD_LABEL_SLOW|escape:'html':'UTF-8'}">
                        </div>
                        <div class="dd-grid-2">
                            <div class="dd-field">
                                <label>Días mín.</label>
                                <input type="number" name="DD_DAYS_SLOW_MIN" value="{$DD_DAYS_SLOW_MIN|escape:'html':'UTF-8'}" min="0" max="60">
                            </div>
                            <div class="dd-field">
                                <label>Días máx.</label>
                                <input type="number" name="DD_DAYS_SLOW_MAX" value="{$DD_DAYS_SLOW_MAX|escape:'html':'UTF-8'}" min="0" max="60">
                            </div>
                        </div>
                        <hr class="dd-sep">
                        <div class="dd-field">
                            <label>Color de fondo</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_slow_bg" value="{$DD_SLOW_BG|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_SLOW_BG').value=this.value">
                                <input type="text" id="DD_SLOW_BG" name="DD_SLOW_BG" value="{$DD_SLOW_BG|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_slow_bg').value=this.value">
                            </div>
                        </div>
                        <div class="dd-field">
                            <label>Color de borde</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_slow_border" value="{$DD_SLOW_BORDER|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_SLOW_BORDER').value=this.value">
                                <input type="text" id="DD_SLOW_BORDER" name="DD_SLOW_BORDER" value="{$DD_SLOW_BORDER|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_slow_border').value=this.value">
                            </div>
                        </div>
                        <div class="dd-field">
                            <label>Color de texto</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_slow_color" value="{$DD_SLOW_COLOR|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_SLOW_COLOR').value=this.value">
                                <input type="text" id="DD_SLOW_COLOR" name="DD_SLOW_COLOR" value="{$DD_SLOW_COLOR|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_slow_color').value=this.value">
                            </div>
                        </div>
                        <label class="dd-toggle" style="margin-top:6px">
                            <input type="checkbox" name="DD_SLOW_BOLD" value="1" {if $DD_SLOW_BOLD}checked{/if}>
                            <span>Texto en negrita</span>
                        </label>
                    </div>
                </div>

                {* OUT *}
                <div class="dd-state-card dd-state-card--out">
                    <div class="dd-state-card__header">⊘ Agotado / Sin stock</div>
                    <div class="dd-state-card__body">
                        <div class="dd-field">
                            <label>Icono/Emoji</label>
                            <input type="text" name="DD_ICON_OUT" value="{$DD_ICON_OUT|escape:'html':'UTF-8'}">
                        </div>
                        <div class="dd-field">
                            <label>Texto (mensaje completo)</label>
                            <input type="text" name="DD_LABEL_OUT" value="{$DD_LABEL_OUT|escape:'html':'UTF-8'}">
                        </div>
                        <hr class="dd-sep">
                        <div class="dd-field">
                            <label>Color de fondo</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_out_bg" value="{$DD_OUT_BG|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_OUT_BG').value=this.value">
                                <input type="text" id="DD_OUT_BG" name="DD_OUT_BG" value="{$DD_OUT_BG|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_out_bg').value=this.value">
                            </div>
                        </div>
                        <div class="dd-field">
                            <label>Color de borde</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_out_border" value="{$DD_OUT_BORDER|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_OUT_BORDER').value=this.value">
                                <input type="text" id="DD_OUT_BORDER" name="DD_OUT_BORDER" value="{$DD_OUT_BORDER|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_out_border').value=this.value">
                            </div>
                        </div>
                        <div class="dd-field">
                            <label>Color de texto</label>
                            <div class="dd-color-row">
                                <input type="color" id="cp_out_color" value="{$DD_OUT_COLOR|escape:'html':'UTF-8'}" oninput="document.getElementById('DD_OUT_COLOR').value=this.value">
                                <input type="text" id="DD_OUT_COLOR" name="DD_OUT_COLOR" value="{$DD_OUT_COLOR|escape:'html':'UTF-8'}" oninput="document.getElementById('cp_out_color').value=this.value">
                            </div>
                        </div>
                        <label class="dd-toggle" style="margin-top:6px">
                            <input type="checkbox" name="DD_OUT_BOLD" value="1" {if $DD_OUT_BOLD}checked{/if}>
                            <span>Texto en negrita</span>
                        </label>
                    </div>
                </div>

            </div>{* /dd-grid-3 *}

            {* ===== PREVIEW EN VIVO ===== *}
            <hr class="dd-sep" style="margin-top:24px">
            <div class="dd-preview-box">
                <h4>👁 Vista previa (con la configuración guardada)</h4>
                <div id="dd-preview-fast" class="dd-preview-item"
                     style="background:{$DD_FAST_BG|escape:'html':'UTF-8'};border:{$DD_BORDER_WIDTH|escape:'html':'UTF-8'}px solid {$DD_FAST_BORDER|escape:'html':'UTF-8'};color:{$DD_FAST_COLOR|escape:'html':'UTF-8'};border-radius:{$DD_BORDER_RADIUS|escape:'html':'UTF-8'}px;padding:{$DD_PADDING_V|escape:'html':'UTF-8'}px {$DD_PADDING_H|escape:'html':'UTF-8'}px;font-size:{$DD_FONT_SIZE|escape:'html':'UTF-8'}rem;font-weight:{if $DD_FAST_BOLD}700{else}400{/if}">
                    {if $DD_SHOW_ICON}<span style="margin-right:6px">{$DD_ICON_FAST|escape:'html':'UTF-8'}</span>{/if}
                    <span>{$DD_LABEL_FAST|escape:'html':'UTF-8'}</span>
                    <{if $DD_DATE_BOLD}strong{else}span{/if} style="margin-left:4px">viernes 28 de febrero</{if $DD_DATE_BOLD}strong{else}span{/if}>
                </div>
                <div id="dd-preview-slow" class="dd-preview-item"
                     style="background:{$DD_SLOW_BG|escape:'html':'UTF-8'};border:{$DD_BORDER_WIDTH|escape:'html':'UTF-8'}px solid {$DD_SLOW_BORDER|escape:'html':'UTF-8'};color:{$DD_SLOW_COLOR|escape:'html':'UTF-8'};border-radius:{$DD_BORDER_RADIUS|escape:'html':'UTF-8'}px;padding:{$DD_PADDING_V|escape:'html':'UTF-8'}px {$DD_PADDING_H|escape:'html':'UTF-8'}px;font-size:{$DD_FONT_SIZE|escape:'html':'UTF-8'}rem;font-weight:{if $DD_SLOW_BOLD}700{else}400{/if}">
                    {if $DD_SHOW_ICON}<span style="margin-right:6px">{$DD_ICON_SLOW|escape:'html':'UTF-8'}</span>{/if}
                    <span>{$DD_LABEL_SLOW|escape:'html':'UTF-8'}</span>
                    <{if $DD_DATE_BOLD}strong{else}span{/if} style="margin-left:4px">lunes 3 – miércoles 5 de marzo</{if $DD_DATE_BOLD}strong{else}span{/if}>
                </div>
                <div id="dd-preview-out" class="dd-preview-item"
                     style="background:{$DD_OUT_BG|escape:'html':'UTF-8'};border:{$DD_BORDER_WIDTH|escape:'html':'UTF-8'}px solid {$DD_OUT_BORDER|escape:'html':'UTF-8'};color:{$DD_OUT_COLOR|escape:'html':'UTF-8'};border-radius:{$DD_BORDER_RADIUS|escape:'html':'UTF-8'}px;padding:{$DD_PADDING_V|escape:'html':'UTF-8'}px {$DD_PADDING_H|escape:'html':'UTF-8'}px;font-size:{$DD_FONT_SIZE|escape:'html':'UTF-8'}rem;font-weight:{if $DD_OUT_BOLD}700{else}400{/if}">
                    {if $DD_SHOW_ICON}<span style="margin-right:6px">{$DD_ICON_OUT|escape:'html':'UTF-8'}</span>{/if}
                    <span style="text-transform:uppercase;letter-spacing:0.04em;font-size:0.88em">{$DD_LABEL_OUT|escape:'html':'UTF-8'}</span>
                </div>
            </div>

        </div>
    </div>

    {* ===== GUARDAR ===== *}
    <div class="dd-save-bar">
        <span class="dd-hint">💡 Los cambios de color se verán en el frontend tras guardar</span>
        <button type="submit" name="submit_deliverydate" class="btn btn-primary">
            💾 Guardar configuración
        </button>
    </div>

</form>
</div>
