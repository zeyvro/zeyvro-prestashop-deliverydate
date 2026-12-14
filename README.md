# Zeyvro Delivery Date - Free Estimated Delivery Date for PrestaShop 8 & 9
**«Recíbelo el día»** – fecha estimada de entrega en la ficha de producto

Versión: 2.0.7 · Compatible: PrestaShop 8.0.0 – 9.1.3 · Licencia: MIT (gratis) · Autor: Zeyvro

---

## ¿Qué hace?

En la ficha de producto, en el hook `displayProductAdditionalInfo` (junto al botón «Añadir al carrito» en los temas
del núcleo), muestra un bloque del tipo:

> 🚚 **Recíbelo el** lunes 24 – miércoles 26 de febrero

El bloque cambia según la disponibilidad del producto:

| Estado | Cuándo | Qué muestra (valores por defecto) |
|---|---|---|
| `fast` | hay stock (`quantity > 0`) | 🚚 «Recíbelo el» + fecha, a 1-2 días laborables |
| `slow` | sin stock, pero el producto admite pedidos sin stock | 📦 «Recíbelo entre el» + fecha, a 3-5 días laborables |
| `out` | sin stock y sin pedidos, o producto no disponible para pedido | ⊘ «Agotado - Consultar disponibilidad» |

Si la fecha mínima y la máxima coinciden, se muestra una sola fecha; si no, el rango «mín – máx».
No se cuentan sábados ni domingos, y se saltan los festivos que configures.

«Admite pedidos sin stock» es la disponibilidad real de PrestaShop: `Product::isAvailableWhenOutOfStock()`, que
aplica la opción de la tienda cuando el producto tiene «Por defecto» en «Cuando no hay stock» (desde la 2.0.7).

El módulo **solo se muestra en la ficha de producto** (qué cambió en la 2.0.7: `CHANGELOG.md`).

---

## Instalación

1. En el back-office: **Módulos → Gestor de módulos → Subir un módulo** y sube `zeyvro_deliverydate-2.0.7.zip`.
2. Instala «Zeyvro Delivery Date» y pulsa **Configurar**.
3. Al instalar, el módulo registra los hooks `header`, `displayProductAdditionalInfo` y `displayProductButtons`
   y guarda los valores por defecto de su configuración.

Para actualizar desde una versión anterior, sube el ZIP nuevo sin desinstalar: se conservan todos los ajustes.

---

## Configuración (Módulos → Zeyvro Delivery Date → Configurar)

El panel (`views/templates/admin/config.tpl`) tiene cuatro secciones y una vista previa de los tres estados:

1. **Dónde mostrar el bloque**: ficha de producto sí / no.
2. **Comportamiento**: hora límite de pedido (formato 24 h; a partir de esa hora el cálculo empieza al día
   siguiente) y festivos (`AAAA-MM-DD`, uno por línea o separados por comas).
3. **Diseño general**: tamaño de letra, radio y grosor del borde, relleno, mostrar icono, fecha en negrita.
4. **Estados** (`fast`, `slow`, `out`): texto, icono, días mínimo y máximo, colores de fondo, borde y texto, y negrita.

Los textos del panel y la fecha están en español.

---

## Ficha técnica — medida del código 2.0.7

Fichero principal: `zeyvro_deliverydate.php`. Las líneas son de la versión 2.0.7.

### Hooks

| Hook registrado (`install()`, :55-67) | Método | Qué hace |
|---|---|---|
| `header` | `hookHeader()` :195-198 | carga `views/css/deliverydate.css` |
| `displayProductAdditionalInfo` | `hookDisplayProductAdditionalInfo()` :203-210 | pinta el bloque si `DD_SHOW_PRODUCT` está activo |
| `displayProductButtons` | `hookDisplayProductButtons()` :216-219 | devuelve vacío a propósito, para no pintar el bloque dos veces |

### Métodos

| Método | Líneas | Qué hace |
|---|---|---|
| `getContent()` | :116-166 | guarda el formulario (`submit_deliverydate`) y pinta el panel |
| `getConfigValues()` | :168-189 | lee las claves del panel |
| `renderDeliveryInfo($params, $context)` | :225-253 | calcula estado, textos y fechas del producto de `$params['product']` |
| `renderBlock(...)` | :255-284 | monta el estilo en línea y pinta `views/templates/hook/deliverydate.tpl` |
| `getDeliveryState($product)` | :286-313 | devuelve `fast`, `slow` o `out` |
| `getDeliveryDate($daysOffset)` | :315-329 | aplica la hora de corte y cuenta días laborables |
| `nextWorkday()` / `isNonWorkday()` | :331-346 / :348-355 | saltan fines de semana y festivos |
| `getHolidaysList()` | :357-372 | lee `DD_HOLIDAYS` y se queda con las fechas `AAAA-MM-DD` válidas |
| `formatDateSpanish()` | :374-381 | «lunes 24 de febrero» |
| `runAutoUpgrade()` | :385-458 | ejecuta los `upgrade/*.php` pendientes en el back-office, salvo en la gestión de módulos |

### Clases CSS del bloque (`views/templates/hook/deliverydate.tpl`, estilos en `views/css/deliverydate.css`)

`.dd-wrapper` (contenedor) con `.dd--fast`, `.dd--slow` o `.dd--out` según el estado y `.dd--ctx-product`;
dentro, `.dd-icon`, `.dd-text` (`.dd-text--out` en agotado), `.dd-label` y `.dd-date`.

### Claves de configuración

| Clave `Configuration::` | Para qué |
|---|---|
| `DD_SHOW_PRODUCT` | mostrar el bloque en la ficha de producto |
| `DD_CUTOFF_HOUR` | hora de corte (0-23) |
| `DD_HOLIDAYS` | festivos `AAAA-MM-DD` |
| `DD_DAYS_FAST_MIN / DD_DAYS_FAST_MAX` | días laborables del estado `fast` |
| `DD_DAYS_SLOW_MIN / DD_DAYS_SLOW_MAX` | días laborables del estado `slow` |
| `DD_LABEL_FAST / DD_LABEL_SLOW / DD_LABEL_OUT` | texto de cada estado |
| `DD_ICON_FAST / DD_ICON_SLOW / DD_ICON_OUT` | icono de cada estado |
| `DD_FAST_BG / DD_SLOW_BG / DD_OUT_BG` | color de fondo por estado |
| `DD_FAST_BORDER / DD_SLOW_BORDER / DD_OUT_BORDER` | color de borde por estado |
| `DD_FAST_COLOR / DD_SLOW_COLOR / DD_OUT_COLOR` | color de texto por estado |
| `DD_FAST_BOLD / DD_SLOW_BOLD / DD_OUT_BOLD` | negrita por estado |
| `DD_SHOW_ICON` / `DD_DATE_BOLD` | mostrar icono / fecha en negrita |
| `DD_FONT_SIZE` | tamaño de letra en `rem` |
| `DD_BORDER_RADIUS / DD_BORDER_WIDTH` | radio y grosor del borde en px |
| `DD_PADDING_V / DD_PADDING_H` | relleno vertical y horizontal en px |
| `ZEYVRODELIVERYDATE_VERSION` | versión instalada, para `runAutoUpgrade()` |

32 claves `DD_*` más la de versión. Quien actualice desde la 2.0.6 o anterior conserva además las 2 claves de la
opción retirada en la 2.0.7, que el módulo ya no lee (`CHANGELOG.md`).

### Datos y desinstalación

- No crea tablas propias.
- `uninstall()` (:69-72) solo llama al del núcleo: la configuración `DD_*` se conserva para una reinstalación.

### Compatibilidad y licencia

| Dato | Valor |
|---|---|
| `ps_versions_compliancy` | `'min' => '8.0.0', 'max' => '9.1.3'` (:34-37) |
| Licencia | MIT, fichero `LICENSE` |
| `ZV_LICENSE_TYPE` | `'free'` (:25), sin motor de licencia |
| Pestaña en el menú Zeyvro | no (`ZV_TAB_CLASS` vacía, :19); la configuración está en «Configurar» del módulo |

### Actualizaciones (`upgrade/`)

- `upgrade-2.0.2.php` a `upgrade-2.0.5.php`: limpian la caché del módulo.
- `upgrade-2.0.6.php`: invalida en OPcache solo los `.php` del módulo.
- `upgrade-2.0.7.php`: desregistra el hook de la opción retirada, conserva sus 2 claves e invalida en OPcache los
  `.php` del módulo.

### Lo que el código NO hace

- No distingue transportista ni zona: los días `DD_DAYS_*` son globales.
- No es multidioma: un texto por estado para todos los idiomas y la fecha siempre en español.
- No se muestra en listados, categorías ni búsqueda.

<!-- zeyvro-links-2026-12 -->
## Made by Zeyvro

- Module page, screenshots and documentation: [https://zeyvro.com/en/modules/deliverydate/](https://zeyvro.com/en/modules/deliverydate/) · Español: [https://zeyvro.com/modulos/deliverydate/](https://zeyvro.com/modulos/deliverydate/)
- PrestaShop fixes, audits and paid modules (SEO Redirect 301, Merchandiser, Smart Search): [zeyvro.com](https://zeyvro.com/)
- Who builds and supports this module: [Alex, Zeyvro](https://zeyvro.com/en/about-alex/) · Support: hola@zeyvro.com
