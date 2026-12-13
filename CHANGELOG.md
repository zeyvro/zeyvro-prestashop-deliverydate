# Changelog

## 2.1.0 - 2026-12-12

### Corregido (ES)
- Publicidad dinamica de Zeyvro en la pantalla del modulo (modulo gratis): panel con feed remoto de zeyvro.com y banner generico de reserva.
- `upgrade/upgrade-2.1.0.php` invalida en OPcache solo los .php del módulo; no migra nada.

### Fixed (EN)
- Zeyvro dynamic advertising on the module screen (free module): panel with the zeyvro.com remote feed and a generic fallback banner.
- `upgrade/upgrade-2.1.0.php` invalidates in OPcache only the module's .php files; it migrates nothing.

## 2.0.30 — 2026-12-12

### Cambiado (ES)
- **Aviso de instalación con el dominio.** Al instalar o actualizar, el módulo avisa a zeyvro.com con el dominio de la tienda, la versión del módulo y las de PrestaShop y PHP. Sin correo ni nombre de tienda. El texto de la configuración lo explica. La casilla de novedades por correo (con doble opt-in) sigue igual.
- Compatibilidad PS 9: deja de usar Module::isEnabled() (obsoleto, salía en azul en el Validator); misma comprobación con una consulta.
- `upgrade/upgrade-2.0.30.php` solo manda el aviso; no migra nada.

### Changed (EN)
- **Install notice with the domain.** On install or update, the module tells zeyvro.com the shop domain, the module version and the PrestaShop and PHP versions. No email or shop name. The settings text explains it. The email news checkbox (double opt-in) is unchanged.
- PS 9 compatibility: no longer uses Module::isEnabled() (deprecated, blue in the Validator); same check with a query.
- `upgrade/upgrade-2.0.30.php` only sends the notice; it migrates nothing.

## 2.0.29 — 2026-12-11

### Cambiado (ES)
- **Compatible con PrestaShop 9.2.1.** `ps_versions_compliancy` sube su máximo de 9.2.0 a 9.2.1 (en el PHP del módulo y en `config.xml`), para que PrestaShop 9.2.1 lo acepte. Probado en PrestaShop 9.2.1 con PHP 8.4.
- La función del módulo no cambia. `upgrade/upgrade-2.0.29.php` no migra nada.

### Changed (EN)
- **Compatible with PrestaShop 9.2.1.** `ps_versions_compliancy` raises its maximum from 9.2.0 to 9.2.1 (in the module PHP and in `config.xml`), so PrestaShop 9.2.1 accepts it. Tested on PrestaShop 9.2.1 with PHP 8.4.
- The module's behaviour does not change. `upgrade/upgrade-2.0.29.php` migrates nothing.

## 2.0.28 — 2026-12-11

### Cambiado (ES)
- **Aviso de instalación sin clave y con doble opt-in.** El aviso ya no firma con clave HMAC, así que funciona igual en el ZIP de GitHub y en el de zeyvro.com. Al marcar la casilla y guardar, zeyvro.com envía un correo para confirmar la suscripción y solo la guarda cuando se pulsa el enlace. Mensaje nuevo tras guardar: «Te hemos enviado un correo para confirmar la suscripción.»
- La función del módulo no cambia. `upgrade/upgrade-2.0.28.php` no migra nada.

### Changed (EN)
- **Install notice without key, with double opt-in.** The notice no longer signs with an HMAC key, so it works the same in the GitHub ZIP and the zeyvro.com ZIP. When the box is ticked and saved, zeyvro.com sends an email to confirm the subscription and only stores it once the link is clicked. New message after saving: "We have sent you an email to confirm the subscription."
- The module's behaviour does not change. `upgrade/upgrade-2.0.28.php` migrates nothing.

## 2.0.27 — 2026-12-11

### Añadido (ES)
- **Aviso de instalación con consentimiento (opt-in RGPD).** Bloque nuevo en la configuración del módulo: casilla «Avísame de nuevas versiones y novedades por correo» (sin marcar por defecto), campo de correo y enlace a la política de privacidad. Solo al marcarla y guardar, el módulo envía a zeyvro.com (POST firmado con HMAC-SHA256) el dominio, el nombre de la tienda, el correo, la versión del módulo y las versiones de PrestaShop y PHP. Recuerda que ya envió y no repite. Desmarcar y guardar retira el consentimiento y borra el registro en zeyvro.com. Sin la casilla marcada no se envía nada.
- La función del módulo no cambia. `upgrade/upgrade-2.0.27.php` no migra nada (ni BD, ni hooks, ni configuración).

### Added (EN)
- **Install notice with consent (GDPR opt-in).** New block in the module configuration: checkbox "Notify me by email about new versions and news" (unticked by default), email field and link to the privacy policy. Only when ticked and saved, the module sends to zeyvro.com (HMAC-SHA256 signed POST) the shop domain, shop name, email, module version and PrestaShop and PHP versions. It remembers it already sent and does not repeat. Unticking and saving withdraws consent and deletes the record on zeyvro.com. Nothing is sent while the box is unticked.
- The module's behaviour does not change. `upgrade/upgrade-2.0.27.php` migrates nothing (no DB, hooks or configuration).

## 2.0.26 — 2026-10-13

### Cambiado (ES)
- **Arreglo de P13 (intento 1), sin función nueva.** El release-module 2.0.25 salió rojo en ps92-php84 (actualización desde 2.0.7): la instalación por CLI del origen dio `BD=None` con solo el aviso `Constant _PS_MODE_DEV_ already defined in defines_custom.inc.php`, que es del harness y no del módulo (el módulo no define esa constante). Se publica ZIP nuevo (una versión = un SHA).
- `upgrade/upgrade-2.0.26.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Fix for P13 (attempt 1), no new feature.** The 2.0.25 release-module run was red on ps92-php84 (upgrade from 2.0.7): the origin's CLI install returned `BD=None` with only the warning `Constant _PS_MODE_DEV_ already defined in defines_custom.inc.php`, which comes from the harness, not the module (the module does not define that constant). A new ZIP is published (one version = one SHA).
- `upgrade/upgrade-2.0.26.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.25 — 2026-10-12

### Cambiado (ES)
- **Arreglo de PSBC, sin función nueva.** `config_es.xml` llevaba la versión 2.0.7 y no coincidía con `config.xml` ni con `$this->version`; ahora lleva la misma versión (2.0.25) que las demás fuentes. Los ZIPs de la 2.0.24 no se reutilizan (una versión = un SHA).
- `upgrade/upgrade-2.0.25.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Fix for PSBC, no new feature.** `config_es.xml` carried version 2.0.7 and did not match `config.xml` or `$this->version`; it now carries the same version (2.0.25) as the other sources. The 2.0.24 ZIPs are not reused (one version = one SHA).
- `upgrade/upgrade-2.0.25.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.24 — 2026-10-11

### Cambiado (ES)
- **Arreglo del Validator de la 2.0.23, sin función nueva.** Un comentario de `zeyvro_deliverydate.php` nombraba la etiqueta `script` escrita como HTML y el Validator lo contaba como HTML dentro del PHP (Optimizations). El comentario nombra ahora la etiqueta con palabras; el HTML servido no cambia.
- `upgrade/upgrade-2.0.24.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Validator fix for 2.0.23, no new feature.** A comment in `zeyvro_deliverydate.php` named the `script` tag written as HTML and the Validator counted it as HTML inside PHP (Optimizations). The comment now names the tag in words; the served HTML does not change.
- `upgrade/upgrade-2.0.24.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.23 — 2026-10-11

### Cambiado (ES)
- **Arreglo de la pasada F99, sin función nueva.** Versión nueva porque los ZIPs de la 2.0.22 se construyeron antes de su commit y no se reutilizan (una versión = un SHA). Los dos ZIPs (venta y `-nolic`) se prueban con los ficheros de pruebas al día: ganchos actuales, panel con sus campos y paneles reales y sellos de la versión actual.
- `upgrade/upgrade-2.0.23.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Fix for the F99 pass, no new feature.** New version because the 2.0.22 ZIPs were built before its commit and are not reused (one version = one SHA). Both ZIPs (sale and `-nolic`) are tested with up-to-date test fixtures: current hooks, the panel with its real fields and panels, and the current version stamps.
- `upgrade/upgrade-2.0.23.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.22 — 2026-10-11

### Cambiado (ES)
- **Pasada completa, sin función nueva.** Versión de cierre tras probar los dos ZIPs (venta y `-nolic`) en las 8 combinaciones del harness (PrestaShop 8.0.5, 8.1.7, 8.2.6 con PHP 8.1/8.2/8.3, 9.0.0, 9.1.3 y 9.2.0), con instalación limpia y actualización desde la 2.0.7, sobre el código de la 2.0.21.
- `upgrade/upgrade-2.0.22.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Full pass, no new feature.** Closing version after testing both ZIPs (sale and `-nolic`) on the 8 harness combinations (PrestaShop 8.0.5, 8.1.7, 8.2.6 with PHP 8.1/8.2/8.3, 9.0.0, 9.1.3 and 9.2.0), with clean install and update from 2.0.7, on the 2.0.21 code.
- `upgrade/upgrade-2.0.22.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.21 — 2026-10-11

### Cambiado (ES)
- **Arreglo del Validator, sin función nueva.** `views/js/deliverydate.js` lleva ahora la misma cabecera de licencia que el resto de ficheros del módulo. El HTML que antes se construía dentro de `zeyvro_deliverydate.php` (el bloque de fecha del correo de confirmación y el `<script type="application/ld+json">` de los datos estructurados de envío) pasa a plantillas Smarty (`views/templates/hook/email.tpl` y `views/templates/hook/schema.tpl`); el HTML servido es el mismo.
- `upgrade/upgrade-2.0.21.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Validator fix, no new feature.** `views/js/deliverydate.js` now carries the same license header as the rest of the module files. The HTML previously built inside `zeyvro_deliverydate.php` (the date block of the order confirmation email and the `<script type="application/ld+json">` shipping structured data) moves to Smarty templates (`views/templates/hook/email.tpl` and `views/templates/hook/schema.tpl`); the served HTML is the same.
- `upgrade/upgrade-2.0.21.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.20 — 2026-10-11

### Cambiado (ES)
- **Pasada completa, sin función nueva.** Versión de cierre tras probar los dos ZIPs (venta y `-nolic`) en las 8 combinaciones del harness (PrestaShop 8.0.5, 8.1.7, 8.2.6 con PHP 8.1/8.2/8.3, 9.0.0, 9.1.3 y 9.2.0), con instalación limpia y actualización desde la 2.0.7.
- `upgrade/upgrade-2.0.20.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Changed (EN)
- **Full pass, no new feature.** Closing version after testing both ZIPs (sale and `-nolic`) on the 8 harness combinations (PrestaShop 8.0.5, 8.1.7, 8.2.6 with PHP 8.1/8.2/8.3, 9.0.0, 9.1.3 and 9.2.0), with clean install and update from 2.0.7.
- `upgrade/upgrade-2.0.20.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.19 — 2026-10-11

### Añadido (ES)
- **Licencia y build `-nolic`.** El módulo declara `ZV_LICENSE_TYPE = 'paid'` y `LICENSE_ENABLED = false`, de modo que `build-module-zip.py` saca dos ZIPs: el de venta y el `-nolic` (el que se usa en la tienda interna de SensaBien). Los dos llevan la licencia apagada y **sin motor de licencia** (el precio queda por debajo del umbral de 100-120 €): todo lo Pro (datos estructurados de envío, transportista, carrito/checkout/correo, cuenta atrás y plazos reales) está activo en ambos. El Core sigue siendo gratis y no consulta nada de esto.
- `canUsePro()` es la única puerta de las funciones Pro (hoy siempre `true`) y `licenseEnabled()` lee la bandera; si algún día se activa el motor, la comprobación de la clave va ahí.
- `upgrade/upgrade-2.0.19.php`: sin claves ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Added (EN)
- **License and `-nolic` build.** The module declares `ZV_LICENSE_TYPE = 'paid'` and `LICENSE_ENABLED = false`, so `build-module-zip.py` outputs two ZIPs: the sale one and the `-nolic` one (used in SensaBien's own shop). Both ship with the license switched off and **no license engine** (the price stays below the 100-120 EUR threshold): every Pro feature (shipping structured data, per-carrier settings, cart/checkout/email, countdown and real lead times) is active in both. The Core stays free and never checks any of this.
- `canUsePro()` is the single gate for Pro features (always `true` today) and `licenseEnabled()` reads the flag; if the engine is ever turned on, the key check goes there.
- `upgrade/upgrade-2.0.19.php`: no new keys or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.18 — 2026-10-11

### Añadido (ES)
- **Plazos calculados con los pedidos reales.** Con la opción activada, en el estado «con stock» los días mínimo y máximo de entrega salen del historial de estados de tus pedidos: se toman los pedidos válidos de los últimos días (90 por defecto, máx. 500) que pasaron por un estado marcado «enviado» y por uno marcado «entregado», y se miden en días laborables (festivos incluidos) la preparación (pedido → enviado) y el tránsito (enviado → entregado). Mínimo = mediana del plazo total; máximo = percentil 80. Con menos pedidos que el mínimo configurado (10 por defecto) se siguen usando los plazos a mano. La regla de un transportista tiene preferencia. El estado «sin stock» sigue con los plazos a mano.
- Los datos estructurados de envío para Google usan la preparación medida (percentil 80) como `handlingTime` cuando los plazos reales están activos y el transportista no fija sus propios días.
- Panel: sección «Plazos calculados con los pedidos reales» (`id="zvddAuto"`) con la casilla `DD_AUTO_TIMING` (apagada por defecto, para no cambiar las fechas de quien actualiza), `DD_AUTO_DAYS` y `DD_AUTO_MIN_ORDERS`, y un resumen de lo medido. La estadística se guarda en `DD_AUTO_STATS`, se recalcula al guardar el panel y como mucho una vez al día, y no se consulta en el front mientras la opción esté apagada.
- `upgrade/upgrade-2.0.18.php`: crea las tres claves solo si no existen; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Added (EN)
- **Lead times computed from real orders.** When enabled, in the "in stock" state the minimum and maximum delivery days come from your orders' status history: valid orders from the last days (90 by default, up to 500) that went through a status flagged "shipped" and one flagged "delivered" are taken, and preparation (order → shipped) and transit (shipped → delivered) are measured in business days (holidays included). Minimum = median of the total time; maximum = 80th percentile. With fewer orders than the configured minimum (10 by default) the manual values are still used. A carrier's rule takes precedence. The "out of stock" state keeps using the manual values.
- The shipping structured data for Google uses the measured preparation time (80th percentile) as `handlingTime` when real lead times are on and the carrier does not set its own days.
- Panel: "Plazos calculados con los pedidos reales" (lead times from real orders) section (`id="zvddAuto"`) with the `DD_AUTO_TIMING` checkbox (off by default, so shops that update keep their dates), `DD_AUTO_DAYS` and `DD_AUTO_MIN_ORDERS`, and a summary of what was measured. The statistics are stored in `DD_AUTO_STATS`, recalculated when the panel is saved and at most once a day, and not queried on the front while the option is off.
- `upgrade/upgrade-2.0.18.php`: creates the three keys only if missing; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.17 — 2026-10-11

### Añadido (ES)
- **Cuenta atrás hasta la hora de corte.** Dentro del bloque de la ficha de producto, del carrito y del checkout sale «Pídelo en las próximas 02:15:09», con el contador en marcha cada segundo, mientras falte tiempo para la hora límite de pedido de hoy (la del transportista si tiene regla, si no la general). No sale si la hora ya pasó, si hoy es sábado, domingo o festivo, ni en el estado «Agotado». Al llegar a cero desaparece. Los segundos restantes los calcula el servidor (no depende del reloj del visitante).
- Panel: sección «Cuenta atrás hasta la hora de corte» (`id="zvddCountdown"`) con la casilla `DD_SHOW_COUNTDOWN` (activada por defecto) y el texto previo `DD_LABEL_COUNTDOWN` (por defecto «Pídelo en las próximas»).
- `views/js/deliverydate.js` (cargado desde `displayHeader`, ya registrado: sin ganchos nuevos) y estilos en `deliverydate.css`.
- `upgrade/upgrade-2.0.17.php`: crea las dos claves solo si no existen; invalida en OPcache solo los `.php` del módulo y limpia la caché. No registra ganchos.

### Added (EN)
- **Countdown to the order cut-off.** Inside the block on the product page, the cart and the checkout it shows "Pídelo en las próximas 02:15:09" (the label is editable), ticking every second, while there is time left before today's order cut-off (the carrier's if it has a rule, otherwise the general one). It does not show once the hour has passed, on Saturdays, Sundays or holidays, or in the "out of stock" state. It disappears at zero. The remaining seconds are computed by the server (it does not depend on the visitor's clock).
- Panel: "Cuenta atrás hasta la hora de corte" (countdown) section (`id="zvddCountdown"`) with the `DD_SHOW_COUNTDOWN` checkbox (on by default) and the `DD_LABEL_COUNTDOWN` text before the timer (default "Pídelo en las próximas").
- `views/js/deliverydate.js` (loaded from `displayHeader`, already registered: no new hooks) and styles in `deliverydate.css`.
- `upgrade/upgrade-2.0.17.php`: creates the two keys only if missing; invalidates only the module's own `.php` files in OPcache and clears the module cache. Registers no hooks.

## 2.0.16 — 2026-10-11

### Cambiado (ES)
- `upgrade/upgrade-2.0.16.php`: sin cambios de datos; sube la versión tras la 2.0.15.

### Changed (EN)
- `upgrade/upgrade-2.0.16.php`: no data changes; bumps the version after 2.0.15.

## 2.0.15 — 2026-10-11

### Cambiado (ES)
- `upgrade/upgrade-2.0.15.php`: sin cambios de datos. Versión de arreglo del registro de ganchos de la 2.0.14 (la actualización desde 2.0.7 no sellaba la versión).

### Changed (EN)
- `upgrade/upgrade-2.0.15.php`: no data changes. Fix release for the 2.0.14 hook registration (the update from 2.0.7 did not seal the version).

## 2.0.14 — 2026-10-11

### Añadido (ES)
- **Fecha estimada en el carrito, en el checkout y en el correo de confirmación del pedido.** En el carrito (gancho `displayShoppingCartFooter`) y en el paso de envío del checkout, tras la lista de transportistas (`displayAfterCarrier`), sale el mismo bloque que en la ficha con la fecha de todo el pedido: «entrega rápida» si todos los productos tienen stock suficiente y «entrega normal» si alguno se pide sin stock. Usa los plazos y la hora de corte del transportista del carrito (configuración por transportista) y, sin reglas, los generales. En el correo de confirmación (`order_conf`, gancho `actionEmailAddAfterContent`) se añade la fecha estimada al pie, en HTML y en texto plano, en el idioma del correo.
- Panel: sección «Carrito, checkout y correos del pedido» con tres casillas (`DD_SHOW_CART`, `DD_SHOW_CHECKOUT`, `DD_SHOW_EMAIL`), activadas por defecto.
- `upgrade/upgrade-2.0.14.php`: crea las tres claves solo si no existen y registra los tres ganchos nuevos (idempotente; si `registerHook()` falla, inserta en `hook_module`). Invalida en OPcache solo los `.php` del módulo y limpia la caché.

### Added (EN)
- **Estimated delivery date in the cart, the checkout and the order confirmation email.** In the cart (`displayShoppingCartFooter` hook) and in the checkout shipping step, after the carrier list (`displayAfterCarrier`), the same block as on the product page shows the date for the whole order: "fast delivery" if every product has enough stock and "normal delivery" if any is ordered out of stock. It uses the days and cut-off hour of the cart's carrier (per-carrier settings) and, with no rules, the general ones. The confirmation email (`order_conf`, `actionEmailAddAfterContent` hook) gets the estimated date at the bottom, in HTML and plain text, in the email's language.
- Panel: "Carrito, checkout y correos del pedido" (cart, checkout and emails) section with three checkboxes (`DD_SHOW_CART`, `DD_SHOW_CHECKOUT`, `DD_SHOW_EMAIL`), on by default.
- `upgrade/upgrade-2.0.14.php`: creates the three keys only if missing and registers the three new hooks (idempotent; if `registerHook()` fails it inserts into `hook_module`). Invalidates only the module's own `.php` files in OPcache and clears the module cache.

## 2.0.13 — 2026-10-11

### Añadido (ES)
- **Configuración por transportista**: en el panel, sección «Configuración por transportista» con una fila por transportista activo (activar, entrega rápida mín./máx., entrega normal mín./máx. y hora límite). Un campo vacío usa el valor general del panel. En la ficha de producto se usa el transportista del carrito si tiene regla activa; si no, el transportista activo con regla y menos días máx. Los mismos plazos y la misma hora de corte alimentan la fecha del bloque y los datos estructurados de envío. Sin ninguna regla activa el comportamiento es el de siempre.
- `upgrade/upgrade-2.0.13.php`: crea la clave nueva `DD_CARRIER_RULES` solo si no existe, sin tablas ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. Idempotente.

### Added (EN)
- **Per-carrier settings**: a "Configuración por transportista" (per-carrier settings) section in the panel with one row per active carrier (enable, fast delivery min/max, normal delivery min/max and cut-off hour). An empty field uses the general panel value. On the product page the cart's carrier is used if it has an active rule; otherwise the active carrier with a rule and the fewest max days. The same days and cut-off hour feed both the block's date and the structured shipping data. With no active rule, behaviour is unchanged.
- `upgrade/upgrade-2.0.13.php`: creates the new `DD_CARRIER_RULES` key only if missing, no new tables or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Idempotent.

## 2.0.12 — 2026-10-11

### Añadido (ES)
- **Datos estructurados de envío para Google** en la ficha de producto: JSON-LD `Product` → `Offer` → `OfferShippingDetails` con `deliveryTime` (`handlingTime`, `transitTime`, `cutoffTime` con la hora de corte y `businessDays` de lunes a viernes). Los plazos salen de los días de la entrega rápida o normal del panel: la preparación va de 0 a «días máx. de preparación» (por defecto 1) y el resto de los días máx. es tránsito. No se añade si el producto sale «Agotado» ni si otro módulo de datos estructurados está activo (hoy: `adpmicrodatos`), para no duplicarlos. Se imprime una sola vez por página.
- Panel: sección «Datos estructurados de envío para Google» (casilla `DD_SCHEMA_SHIPPING`, activada por defecto, y `DD_HANDLING_DAYS`), con aviso si hay otro módulo de datos estructurados activo.
- `upgrade/upgrade-2.0.12.php`: crea las dos claves nuevas solo si no existen, sin tablas ni ganchos nuevos; invalida en OPcache solo los `.php` del módulo y limpia la caché. Idempotente.

### Added (EN)
- **Structured shipping data for Google** on the product page: JSON-LD `Product` → `Offer` → `OfferShippingDetails` with `deliveryTime` (`handlingTime`, `transitTime`, `cutoffTime` from the cut-off hour, and `businessDays` Monday to Friday). Times come from the fast or normal delivery days in the panel: handling runs from 0 to "max handling days" (default 1) and the rest of the max days is transit. It is not added when the product shows "Sold out" or when another structured-data module is active (today: `adpmicrodatos`), to avoid duplicates. Printed once per page.
- Panel: "Structured shipping data for Google" section (`DD_SCHEMA_SHIPPING` checkbox, on by default, and `DD_HANDLING_DAYS`), with a notice when another structured-data module is active.
- `upgrade/upgrade-2.0.12.php`: creates the two new keys only if missing, no new tables or hooks; invalidates only the module's own `.php` files in OPcache and clears the module cache. Idempotent.

## 2.0.11 — 2026-10-11

### Corregido (ES)
- **Guard de OPcache** (`classes/ZeyvroDeliverydateOpcacheGuard.php`): al invalidar los `.php` del módulo también invalidaba el fichero principal que se estaba ejecutando, que quedaba fuera de OPcache (la prueba de actualización del smoke fallaba con «zeyvro_deliverydate.php no quedó en OPcache»). Ahora, tras invalidar, recompila el fichero principal desde el disco (`opcache_compile_file`) para que quede cacheado con el código nuevo.
- **La 2.0.10 no se publicó.** Su contenido (la fecha de entrega en el idioma de la tienda, ver abajo) sale por primera vez en esta versión; quien actualice desde la 2.0.9 recibe ambos cambios.
- `upgrade/upgrade-2.0.11.php`: sin cambios de esquema, claves ni ganchos. Invalida en OPcache solo los `.php` del módulo y limpia la caché del módulo. Idempotente.

### Fixed (EN)
- **OPcache guard** (`classes/ZeyvroDeliverydateOpcacheGuard.php`): when invalidating the module's `.php` files it also invalidated the main file being executed, which was left out of OPcache (the smoke upgrade test failed with "zeyvro_deliverydate.php was not in OPcache"). After invalidating, it now recompiles the main file from disk (`opcache_compile_file`) so it stays cached with the new code.
- **2.0.10 was never published.** Its content (the delivery date in the shop language, see below) ships for the first time in this version; anyone upgrading from 2.0.9 gets both changes.
- `upgrade/upgrade-2.0.11.php`: no schema, key or hook changes. It invalidates only the module's own `.php` files in OPcache and clears the module cache. Idempotent.

## 2.0.10 — 2026-10-11 (no publicada / not published)

### Cambiado (ES)
- **La fecha de entrega sale en el idioma de la tienda** (antes salía siempre en español). Se usa el idioma de la petición (`$context->language`): español («lunes 24 de febrero»), inglés («Monday 24 February»), francés, alemán, italiano, portugués y neerlandés tienen nombres de día y mes propios; cualquier otro idioma sale en inglés. Una tienda en español se ve igual que antes. Las etiquetas («Recíbelo el…») y los iconos siguen siendo los que el comerciante escribe en el panel.
- `upgrade/upgrade-2.0.10.php`: sin cambios de esquema, claves ni ganchos. Invalida en OPcache solo los `.php` del módulo y limpia la caché del módulo. Idempotente.

### Changed (EN)
- **The delivery date is shown in the shop language** (it was always in Spanish). It uses the request language (`$context->language`): Spanish ("lunes 24 de febrero"), English ("Monday 24 February"), French, German, Italian, Portuguese and Dutch have their own day and month names; any other language is shown in English. A Spanish shop looks the same as before. The labels ("Recíbelo el…") and icons remain whatever the merchant types in the panel.
- `upgrade/upgrade-2.0.10.php`: no schema, key or hook changes. It invalidates only the module's own `.php` files in OPcache and clears the module cache. Idempotent.

## 2.0.9 — 2026-10-11

### Cambiado (ES)
- **Compatibilidad anunciada: PrestaShop 8.0.0 a 9.2.0** (antes, hasta 9.1.3, que no instalaba en 9.2.0).
- **Hooks actuales.** La hoja de estilos se engancha a `displayHeader` (antes el alias `header`) y se quita `displayProductButtons`, que devolvía vacío a propósito. El módulo registra ahora `displayProductAdditionalInfo` y `displayHeader`. La constante `ZV_HOOKS` los declara para la auto-reparación.
- `upgrade/upgrade-2.0.9.php`: desregistra `header` y `displayProductButtons`, registra `displayHeader` (si `registerHook()` falla, lo inserta en `hook_module`, una fila por tienda) y devuelve error si `displayHeader` queda sin registrar. Invalida en OPcache solo los `.php` del módulo. Sin cambios de esquema. Idempotente. Las claves `DD_*` no se tocan.
- **Guard de OPcache** (`classes/ZeyvroDeliverydateOpcacheGuard.php`): antes de cargar ninguna otra clase del módulo, si el fichero principal cambió en disco respecto a la última marca guardada, invalida en OPcache los `.php` del módulo. Evita que, con `opcache.validate_timestamps=0`, el servidor siga sirviendo el código viejo tras subir el ZIP. Sin OPcache no hace nada.
- `classes/ZeyvroModuleTrait.php`: sincronizado con la fuente común `_shared` (sha256 `68dcfe7bb3181b81921c482f1aab8e33d1bea893d65b1c91cdf72da6831d1f21`), con `zvEnsureHooks`, `zvLog` y `zvInvalidateOwnOpcache`.
- Sin cambios de comportamiento visibles en la ficha de producto.

### Changed (EN)
- **Declared compatibility: PrestaShop 8.0.0 to 9.2.0** (it was up to 9.1.3, which did not install on 9.2.0).
- **Current hooks.** The stylesheet hooks into `displayHeader` (it used the `header` alias) and `displayProductButtons`, which returned an empty string on purpose, is removed. The module now registers `displayProductAdditionalInfo` and `displayHeader`. The `ZV_HOOKS` constant declares them for the self-repair.
- `upgrade/upgrade-2.0.9.php`: unregisters `header` and `displayProductButtons`, registers `displayHeader` (if `registerHook()` fails it inserts it into `hook_module`, one row per shop) and returns an error if `displayHeader` stays unregistered. Invalidates only the module's own `.php` files in OPcache. No schema change. Idempotent. The `DD_*` keys are untouched.
- **OPcache guard** (`classes/ZeyvroDeliverydateOpcacheGuard.php`): before loading any other module class, if the main file changed on disk since the last stored stamp, it invalidates the module's `.php` files in OPcache. This prevents the server from serving the old code after a ZIP upload when `opcache.validate_timestamps=0`. Without OPcache it does nothing.
- `classes/ZeyvroModuleTrait.php`: synced with the shared source `_shared` (sha256 `68dcfe7bb3181b81921c482f1aab8e33d1bea893d65b1c91cdf72da6831d1f21`), with `zvEnsureHooks`, `zvLog` and `zvInvalidateOwnOpcache`.
- No visible behaviour change on the product page.

## 2.0.7 — 2026-09-28

### Corregido (ES)
- **Producto agotado que no admite pedidos mostrado con fecha de entrega.** Con el valor de producto «por defecto» en «Cuando no hay stock» (el de todo producto nuevo) y la tienda configurada para denegar pedidos sin stock, la ficha mostraba «Recíbelo entre el…» en lugar de «Agotado». Causa: el estado se calculaba con el valor crudo del producto (`out_of_stock` = 2), que se leía como «admite pedidos». Ahora se usa la disponibilidad real de PrestaShop (`Product::isAvailableWhenOutOfStock()`, que aplica la configuración de la tienda).
- **Se quita la opción «Listados y categorías» / «Resultados de búsqueda» del panel.** Los temas del núcleo (classic y hummingbird, PrestaShop 8.0-9.1) solo llaman al hook `displayProductPriceBlock` (tipo `after_price`) en la ficha de producto, así que en listados y búsqueda el bloque no aparecía nunca. Se quitan las dos casillas, el código que las pintaba y el hook `displayProductPriceBlock`.
- `upgrade/upgrade-2.0.7.php`: desregistra `displayProductPriceBlock`. Las claves `DD_SHOW_LISTING` y `DD_SHOW_SEARCH` se conservan (el módulo ya no las lee). Invalida en OPcache solo los `.php` del módulo. Sin cambios de esquema. Idempotente.
- Compatibilidad anunciada: hasta PrestaShop 9.1.3, la versión más alta probada (antes anunciaba cualquier versión futura).
- README reescrito para describir el código real.
- Registro de PrestaShop (`PrestaShopLogger::addLog`): `object_type` pasa de `zeyvro_deliverydate` a `ZeyvroDeliverydate` (sin guion bajo; PrestaShop 8.0.x lo valida con `isName`).

### Fixed (EN)
- **Out-of-stock product that denies orders shown with a delivery date.** With the product's "Default" value for "When out of stock" (the one every new product gets) and the shop set to deny orders when out of stock, the product page showed "Recíbelo entre el…" instead of "Agotado". Cause: the state was computed from the product's raw value (`out_of_stock` = 2), read as "allows orders". It now uses PrestaShop's actual availability (`Product::isAvailableWhenOutOfStock()`, which applies the shop setting).
- **The "Listings and categories" / "Search results" option is removed from the panel.** Core themes (classic and hummingbird, PrestaShop 8.0-9.1) only call the `displayProductPriceBlock` hook (type `after_price`) on the product page, so the block never appeared in listings or search. The two checkboxes, the code that rendered them and the `displayProductPriceBlock` hook are removed.
- `upgrade/upgrade-2.0.7.php`: unregisters `displayProductPriceBlock`. The `DD_SHOW_LISTING` and `DD_SHOW_SEARCH` keys are kept (the module no longer reads them). Invalidates only the module's own `.php` files in OPcache. No schema change. Idempotent.
- Declared compatibility: up to PrestaShop 9.1.3, the highest tested version (it used to declare any future version).
- README rewritten to describe the actual code.
- PrestaShop log (`PrestaShopLogger::addLog`): `object_type` changes from `zeyvro_deliverydate` to `ZeyvroDeliverydate` (no underscore; PrestaShop 8.0.x validates it with `isName`).

## 2.0.6 — 2026-09-12

### Corregido (ES)
- **Aviso falso al actualizar desde el BO en PrestaShop 9.1.** Al subir el ZIP de una versión nueva, PS 9.1 puede responder «No se han hecho actualizaciones… El módulo zeyvro_deliverydate no se puede actualizar ahora mismo» aunque la actualización sí se haya hecho (base de datos y código en la versión nueva). Causa: el auto-upgrade del módulo (`runAutoUpgrade()`, en el constructor) ejecutaba los `upgrade/*.php` dentro de la misma petición en la que PS 9.1 los vuelve a ejecutar; el core los ve ya cargados, los marca como duplicados (`classes/module/Module.php`, `runUpgradeModule()`) y devuelve error.
- `runAutoUpgrade()` ya no hace nada en las peticiones de gestión de módulos del BO (rutas `/improve/modules/…`: subir el ZIP, «Actualizar»), donde PrestaShop ejecuta él mismo los scripts. En el resto de páginas del BO sigue funcionando igual: PS 9.0.0 no aplica los scripts al subir el ZIP y es el auto-upgrade el que lo cubre.
- `upgrade/upgrade-2.0.6.php`: sin cambios de esquema. Invalida en OPcache solo los ficheros `.php` del módulo (nunca la caché de toda la tienda) y limpia la caché del módulo. Idempotente.
- **Al actualizar a esta versión desde una anterior**, PrestaShop 9.1 todavía puede mostrar ese aviso: en esa subida el servidor ejecuta aún el código de la versión que tenías instalada. **La actualización se ha realizado.** Desde la 2.0.6, las siguientes actualizaciones ya no lo muestran.

### Fixed (EN)
- **False warning when upgrading from the Back Office on PrestaShop 9.1.** When uploading the ZIP of a new version, PS 9.1 may answer "No update has been applied… Module zeyvro_deliverydate cannot be updated this time" even though the upgrade has been applied (database and code on the new version). Cause: the module's auto-upgrade (`runAutoUpgrade()`, in the constructor) ran the `upgrade/*.php` scripts inside the same request in which PS 9.1 runs them again; the core finds them already loaded, flags them as duplicates (`classes/module/Module.php`, `runUpgradeModule()`) and returns an error.
- `runAutoUpgrade()` now does nothing on Back Office module-management requests (`/improve/modules/…` routes: ZIP upload, "Upgrade"), where PrestaShop runs the scripts itself. It keeps working on every other Back Office page: PS 9.0.0 does not apply the scripts when the ZIP is uploaded and the auto-upgrade covers that.
- `upgrade/upgrade-2.0.6.php`: no schema change. It invalidates only the module's own `.php` files in OPcache (never the whole shop's cache) and clears the module cache. Idempotent.
- **When upgrading to this version from an older one**, PrestaShop 9.1 may still show that warning: during that upload the server still runs the code of the version you had installed. **The upgrade has been applied.** From 2.0.6 on, later upgrades no longer show it.

## 2.0.5 — 2026-07-06

### Cambiado
- `classes/ZeyvroModuleTrait.php`: canon reformateado al estándar oficial PS (llaves, `zvTabIdFromClassName`), sha256 `f51419f3441b7d17e233ba6d8873bfbb32f3a847909d3f748035586077be7d61` (antes `1c0a27c2...`, formato `if/endif`). Validado 9/9 VERDE en el Validator oficial para el módulo hermano `zeyvro_producttabs` (run 3744711).
- `.php-cs-fixer.dist.php`: config simplificada a la clase oficial `PrestaShop\CodingStandards\CsFixer\Config` con un único override (`blank_line_after_opening_tag => false`); ya no excluye el trait del Finder (el canon nuevo ya está en formato oficial, cs-fixer no lo re-modifica).
- Sin cambios de comportamiento ni de base de datos. Pendiente de que el Validator oficial confirme 9/9 antes de publicar esta versión.

## 2.0.4 — 2026-07-04

### Cambiado
- **Tanda Trait Fase B4 — canon FULL unificado:** `classes/ZeyvroModuleTrait.php` reemplazado por copia VERBATIM del canon `_shared/ZeyvroModuleTrait.php` (sha256 `1c0a27c234f7e82f012f83fc8a98d62f0189626e17df87c181ee35ba12a59119`). Gana `renderZeyvroAds()` con feed remoto + caché 12h + i18n (antes: banner estático sin i18n). `installBase()`/`uninstallBase()`/`ensureTabs()` sin cambio de comportamiento (módulo sin BO controller, `ZV_TAB_CLASS=''`). `clearAllCaches()` ya no llama a `opcache_reset()`/`generateIndex()` (delegado al patrón común).
- `translations/es.php` (vacío hasta ahora): catálogo completo de las 5 cadenas `l()` reales del módulo (3 propias + 2 del banner heredado del canon), claves por md5 del source en inglés/español según corresponda.

## 2.0.3 — 2026-06-15

### Añadido
- **Retrofit ZeyvroModuleTrait (Fase 2):** `use ZeyvroModuleTrait` con 6 constantes (`ZV_TAB_CLASS=''` — módulo sin BO controller, `ZV_ADS_VARIANT='free'`, `ZV_SCHEMA_KEY='ZEYVRODELIVERYDATE_TABV'`).
- `classes/ZeyvroModuleTrait.php`: base común verbatim de `_shared/`. Guard `trait_exists` para coexistir con otros módulos Zeyvro instalados simultáneamente.
- `upgrade-2.0.3.php`: limpia cachés. Idempotente.

### Cambiado
- `uninstall()` preservativo: solo `parent::uninstall()`. **Se elimina la llamada a `uninstallConfig()`** — la configuración DD_* sobrevive al uninstall (política Zeyvro: datos conservados).
- `clearAllCaches()` delegado al trait (eliminado del módulo).
- `runAutoUpgrade()` catch `\Exception` → `\Throwable` (compatibilidad PHP 8.0).
- `install()` y `uninstall()` con return type `: bool` explícito.

### Eliminado
- `uninstallConfig()` (dead code tras preservar config en uninstall).

## 2.0.2 — 2026-06-13

### Añadido
- §7.1 Auto-upgrade al subir ZIP por BO: `runAutoUpgrade()` en `__construct()` — detecta versión instalada vía `ZEYVRODELIVERYDATE_VERSION` / tabla `ps_module`, lee destino de `config.xml`, ejecuta upgrade scripts intermedios en orden semver, actualiza BD automáticamente.
- §2.1 `clearAllCaches()`: OPcache + Smarty + CCC + autoload. `try/catch \Throwable` (PHP 8.0 safe).
- Creados `config.xml` y `upgrade/` directory (antes inexistentes).
- `upgrade/upgrade-2.0.2.php`: idempotente.

## 2.0.1 — 2026-06-12
- fix: class naming PS8 coreLoadModule — el módulo no instalaba en PS8 (exit 255, `get_parent_class(): bool` en `ModuleRepository.php:252`). Clase principal renombrada `ZeyvroDeliverydate` → `Zeyvro_Deliverydate`: PS8 hace `class_exists()` con el nombre literal del módulo, y al llevar el name underscore la clase debe llevarlo también (patrón oficial `Ps_Emailsubscription`).

## 2.0.0 — (anterior)
- Versión previa al inicio de este changelog (fecha estimada de entrega en frontend, configurable desde BO).
