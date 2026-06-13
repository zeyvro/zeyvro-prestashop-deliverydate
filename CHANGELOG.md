# Changelog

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
