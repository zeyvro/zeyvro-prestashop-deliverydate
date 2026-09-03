# Módulo PrestaShop: deliverydate
**"Recíbelo el día"** – Fecha estimada de entrega en ficha de producto

Versión: 2.0.5 · Compatible: PrestaShop 8.0.0+ · Autor: Zeyvro  <!-- corregido 2026-09-03: decía 1.0.0 -->

---

## ¿Qué hace?

Muestra bajo el botón de "Añadir al carrito" un mensaje del tipo:

> 🚚 **Recíbelo el lunes 24 de febrero**

El mensaje varía según el estado de disponibilidad del producto:

| Estado | Mensaje | Días |
|--------|---------|------|
| En stock | 🚚 Recíbelo el [fecha] | 1-2 días laborables |
| Sin stock (permite compra) | 🚚 Recíbelo el [fecha min] – [fecha max] | 3-5 días laborables |
| Agotado | ⊘ Agotado | — |

No se cuentan **sábados ni domingos**. Los festivos son configurables desde el back-office.

---

## Instalación

1. Sube la carpeta `deliverydate/` a `/modules/` de tu PrestaShop.
2. Ve a **Módulos → Gestor de módulos**, busca "Recíbelo el día" e instala.
3. El módulo se enganchará automáticamente en:
   - `displayProductButtons` (justo debajo del carrito) ← **preferido**
   - `displayProductAdditionalInfo` (como fallback)

---

## Configuración (Back-office)

`Módulos → Configurar → Recíbelo el día`

| Campo | Descripción | Ejemplo |
|-------|-------------|---------|
| Hora límite de pedido | Pedidos antes de esta hora cuentan hoy | `16` (16:00) |
| Texto entrega rápida | Prefijo del mensaje rápido | `Recíbelo el` |
| Texto entrega normal | Prefijo del mensaje lento | `Recíbelo el` |
| Texto agotado | Texto cuando no hay stock | `Agotado` |
| Festivos | Fechas sin reparto (YYYY-MM-DD) | `2025-12-25, 2026-01-01` |

---

## Personalización del estado de disponibilidad

Por defecto el módulo usa el **stock nativo de PrestaShop**:

- `quantity > 0` → Estado 1 (1-2 días)
- `quantity <= 0` + `allow_oosp = true` → Estado 2 (3-5 días)
- Sin stock y sin compra disponible → Estado 3 (Agotado)

### Integrar con estados personalizados de Zeyvro

Si en Zeyvro tienes un campo personalizado (por ejemplo una **Feature** o atributo de producto con valores `1`, `2`, `3`), edita el método `getDeliveryState()` en `deliverydate.php`:

```php
private function getDeliveryState($id_product, $params)
{
    // Ejemplo: leer Feature con id_feature = 5
    $id_feature = 5;
    $values = ProductFeature::getFeatureValuesWithLang(
        $this->context->language->id,
        $id_product
    );
    foreach ($values as $v) {
        if ((int)$v['id_feature'] === $id_feature) {
            return (int)$v['value']; // Devuelve 1, 2 ó 3
        }
    }
    return 3; // Por defecto agotado si no hay valor
}
```

También puedes usar un campo del producto personalizado con el módulo **prestaedit** o directamente la columna `availability` si la tienes definida.

---

## Personalizar el CSS

El archivo `views/css/deliverydate.css` usa clases BEM sencillas:

```css
.delivery-date--fast   /* verde: 1-2 días */
.delivery-date--slow   /* amarillo: 3-5 días */
.delivery-date--out    /* rojo: agotado */
```

Puedes sobreescribir en tu tema hijo sin modificar el módulo.

---

## Estructura de archivos

```
deliverydate/
├── deliverydate.php                         ← Clase principal del módulo
├── logo.png                                 ← Icono (32×32 px)
├── README.md
├── views/
│   ├── css/
│   │   └── deliverydate.css                ← Estilos frontend
│   └── templates/
│       └── hook/
│           └── deliverydate.tpl            ← Template Smarty
```

---

## Notas técnicas

- **No depende de JavaScript** para el cálculo de fechas; todo se calcula en PHP en el servidor.
- Compatible con productos **con combinaciones** (el estado se hereda del producto padre).
- Usa la zona horaria del servidor PHP (`date_default_timezone_set` de tu PS).
- Si necesitas soporte para **festivos por región**, puedes extender `getHolidaysList()` filtrando por el país del cliente (`$this->context->country`).

---

<!-- ZV-FICHA-MEDIDA:INI -->
## Ficha técnica — ✅ MEDIDA DEL CÓDIGO 2026-09-03

> Todo lo de esta sección sale de leer el código de la versión **2.0.5** en disco.
> Fichero principal: `zeyvro_deliverydate.php`.

### Qué hace (respaldado por el código)

- Calcula y muestra una fecha estimada de entrega en la ficha de producto, listados y busqueda, segun los flags `DD_SHOW_*`.
- Clasifica cada producto en tres estados (`resolveState`, lineas 320-344): **`fast`** si `quantity > 0`; **`slow`** si no hay stock pero el producto admite pedido sin stock (`out_of_stock`); **`out`** en el resto.
- La fecha se calcula con `DD_CUTOFF_HOUR` (lineas 349-358): si la hora actual ya paso el corte, el conteo arranca al dia siguiente.
- Salta fines de semana y los festivos de `DD_HOLIDAYS` mediante `nextWorkday()` e `isNonWorkday()` (lineas 372-386).
- Los colores del bloque se leen con claves compuestas en runtime: `Configuration::get('DD_' . strtoupper($state) . '_BG')` y equivalentes `_BORDER`, `_COLOR`, `_BOLD` (lineas 292-295).

### Hooks

| Hook registrado | Método que lo implementa |
|---|---|
| `header` | `hookHeader()` |
| `displayProductAdditionalInfo` | `hookDisplayProductAdditionalInfo()` |
| `displayProductButtons` | `hookDisplayProductButtons()` |
| `displayProductPriceBlock` | `hookDisplayProductPriceBlock()` |

### Ajustes de configuración (nombre exacto de la clave)

| Clave `Configuration::` | Para qué |
|---|---|
| `DD_SHOW_PRODUCT` | mostrar el bloque en la ficha de producto |
| `DD_SHOW_LISTING` | mostrarlo en listados |
| `DD_SHOW_SEARCH` | mostrarlo en resultados de busqueda |
| `DD_SHOW_ICON` | mostrar el icono |
| `DD_CUTOFF_HOUR` | hora de corte; a partir de ella el calculo empieza al dia siguiente |
| `DD_HOLIDAYS` | lista de festivos `Y-m-d` que se saltan al contar dias habiles |
| `DD_DAYS_FAST_MIN / DD_DAYS_FAST_MAX` | rango de dias para el estado `fast` (hay stock) |
| `DD_DAYS_SLOW_MIN / DD_DAYS_SLOW_MAX` | rango de dias para el estado `slow` (sin stock pero se permite pedido) |
| `DD_LABEL_FAST / DD_LABEL_SLOW / DD_LABEL_OUT` | texto de cada estado |
| `DD_ICON_FAST / DD_ICON_SLOW / DD_ICON_OUT` | icono de cada estado |
| `DD_FAST_BG / DD_SLOW_BG / DD_OUT_BG` | color de fondo por estado |
| `DD_FAST_COLOR / DD_SLOW_COLOR / DD_OUT_COLOR` | color de texto por estado |
| `DD_FAST_BORDER / DD_SLOW_BORDER / DD_OUT_BORDER` | color de borde por estado |
| `DD_FAST_BOLD / DD_SLOW_BOLD / DD_OUT_BOLD` | negrita por estado |
| `DD_DATE_BOLD` | poner la fecha en negrita |
| `DD_FONT_SIZE` | tamano de fuente |
| `DD_BORDER_RADIUS / DD_BORDER_WIDTH` | radio y grosor del borde |
| `DD_PADDING_V / DD_PADDING_H` | padding vertical y horizontal |
| `ZEYVRODELIVERYDATE_VERSION` | version instalada, para `upgrade/` |
| `ZEYVRO_PROMO_FEED_CACHE` | cache del feed de cards promocionales Zeyvro (la pone el trait compartido) |
| `ZEYVRO_PROMO_FEED_TS` | timestamp de ese cache (trait compartido) |

### Compatibilidad, licencia y motor de licencia

| Dato | Valor medido |
|---|---|
| `ps_versions_compliancy` | `'min' => '8.0.0', 'max' => _PS_VERSION_   <- **constante, no literal**: a diferencia de sus hermanos usa `_PS_VERSION_` como techo` |
| Licencia | MIT, fichero `LICENSE` presente |
| `ZV_LICENSE_TYPE` | `'free'` |
| `LICENSE_ENABLED` | no declarada |
| Motor de licencia LemonSqueezy | **No** |
| `ZeyvroModuleTrait` | `use ZeyvroModuleTrait` - aporta menu padre Zeyvro, tab hijo, auto-reparacion de tabs y cards promocionales |
| Tab en el menú Zeyvro | No crea tab propio (`ZV_TAB_CLASS` vacia); la configuracion se sirve desde `getContent()` |
| `ZV_ADS_VARIANT` | `free` |

### Estructura relevante

- `views/templates/hook/deliverydate.tpl` - bloque que se pinta en front
- `views/templates/admin/config.tpl` - pantalla de ajustes
- `upgrade/` - scripts 2.0.2 -> 2.0.5

### Afirmaciones que el código SÍ respalda

> Lista de contraste para auditar contenido de marketing. Si una afirmación no está aquí, el código no la respalda.

- Muestra fecha estimada de entrega en ficha de producto, listado y busqueda.
- Distingue 3 estados por stock: `fast`, `slow`, `out`.
- Respeta hora de corte configurable y salta fines de semana y festivos.
- Es **totalmente personalizable en apariencia**: 34 claves `DD_*` de color, texto, icono, borde, padding y tamano.
- No crea tablas **propias**. Buscado en las 4 rutas (`sql/`, fichero principal, `controllers/`, `classes/`): 0 tablas del modulo. Solo aparecen las del nucleo `access` y `authorization_role`, referenciadas por `classes/ZeyvroModuleTrait.php:208`.
- Sin motor de licencia (`ZV_LICENSE_TYPE='free'`).

### No deducible del código

- Los plazos por transportista o por zona: el modulo no lee `carrier` ni `zone`; los rangos `DD_DAYS_*` son globales.
- Cualquier cifra de conversion asociada al modulo: no hay tracking ni analitica en el codigo.
<!-- ZV-FICHA-MEDIDA:FIN -->
