# Changelog

## 2.0.8 — 2026-09-30

### Corregido (ES)
- **La hoja de estilos del bloque no cargaba en PrestaShop 9.1.3.** El módulo se registraba en los hooks con su nombre antiguo (`header` y `displayProductButtons`). PrestaShop 9.1.3 crea para esos nombres hooks nuevos en lugar de usar `displayHeader`, y al pintar la cabecera no ejecuta lo enganchado a `header`: `views/css/deliverydate.css` no salía ni en la ficha ni en la portada (el bloque sí salía, sin sus estilos de hoja). En PrestaShop 8.0-9.0 no pasaba.
- El módulo se registra ahora en `displayHeader` y `displayProductAdditionalInfo`. El hook `displayProductButtons` ya no se registra: su método devolvía vacío y no pintaba nada.
- `hookDisplayHeader()` carga la hoja de estilos. `hookHeader()` y `hookDisplayProductButtons()` se conservan para las instalaciones anteriores hasta que corre el upgrade.
- `upgrade/upgrade-2.0.8.php`: desengancha el módulo de `header` y `displayProductButtons` y lo registra en `displayHeader`. Invalida en OPcache solo los `.php` del módulo. Sin cambios de esquema ni de configuración. Idempotente.

### Fixed (EN)
- **The block's stylesheet did not load on PrestaShop 9.1.3.** The module registered its hooks under their legacy names (`header` and `displayProductButtons`). PrestaShop 9.1.3 creates new hooks for those names instead of using `displayHeader`, and when rendering the header it does not run what is attached to `header`: `views/css/deliverydate.css` was missing on both the product page and the home page (the block itself was rendered, without its stylesheet). PrestaShop 8.0-9.0 was not affected.
- The module now registers on `displayHeader` and `displayProductAdditionalInfo`. The `displayProductButtons` hook is no longer registered: its method returned an empty string and rendered nothing.
- `hookDisplayHeader()` loads the stylesheet. `hookHeader()` and `hookDisplayProductButtons()` are kept for older installations until the upgrade runs.
- `upgrade/upgrade-2.0.8.php`: unregisters the module from `header` and `displayProductButtons` and registers it on `displayHeader`. Invalidates only the module's own `.php` files in OPcache. No schema or configuration change. Idempotent.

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
