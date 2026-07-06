# Changelog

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
