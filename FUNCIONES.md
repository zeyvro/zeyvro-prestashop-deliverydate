# FUNCIONES — zeyvro_deliverydate 2.0.9

- Fecha: 2026-10-11 (obrera F01, cadena automática)
- Medido en: el código de la rama `feature/v2.0.7` de este repo (con los cambios de la 2.0.9), el mismo que empaqueta `build-module-zip.py` en `C:\Dev\releases\zeyvro_deliverydate\2.0.9\`.
- Líneas: `fichero:inicio-fin` (inicio = firma de la función; fin = su llave de cierre). Sin fichero = `zeyvro_deliverydate.php`.
- Índice: F01 de la cadena (base). Sobre la 2.0.7 (13 funciones): se quitan `header` y `displayProductButtons` (F6 desaparece), entran el guard de OPcache (F14) y el upgrade 2.0.9 (F15); compatibilidad anunciada hasta 9.2.0 y trait sincronizado con `_shared`. La 2.0.8 está descartada: no existe.

| ID | Función | Dónde | Qué hace |
|---|---|---|---|
| F1 | Instalación | `install` :61-72 · `installConfig` :79-115 · `ZV_HOOKS` :31 | Registra `displayProductAdditionalInfo` y `displayHeader`, y guarda las 32 claves `DD_*` por defecto. `ZV_HOOKS` declara los dos hooks propios para la auto-reparación del trait. |
| F2 | Desinstalación conservadora | `uninstall` :74-77 | Solo `parent::uninstall()`: no hay tablas y la configuración `DD_*` se conserva. |
| F3 | Panel del BO | `getContent` :121-171 · `getConfigValues` :173-194 · `views/templates/admin/config.tpl:214-493` (vista previa :461-480) | Guarda las 32 claves al enviar `submit_deliverydate` (enteros con `(int)`, casillas 0/1), muestra la confirmación y pinta el panel con los valores guardados y una vista previa de los 3 estados. |
| F4 | CSS del front | `hookDisplayHeader` :200-203 | Carga `views/css/deliverydate.css` en todas las páginas (hook `displayHeader`, antes el alias `header`). |
| F5 | Bloque en la ficha de producto | `hookDisplayProductAdditionalInfo` :208-215 | Pinta el bloque si `DD_SHOW_PRODUCT` = 1; si no, nada. |
| F7 | Estado fast / slow / out | `getDeliveryState` :282-309 (disponibilidad sin stock :293) | `out` si no está disponible para pedido; `fast` si hay stock; `slow` si no hay stock y admite pedidos (`allow_oosp` en array; `Product::isAvailableWhenOutOfStock()` en objeto, desde la 2.0.7); si no, `out`. |
| F8 | Fecha de entrega | `getDeliveryDate` :311-325 · `nextWorkday` :327-342 · `isNonWorkday` :344-351 · `getHolidaysList` :353-368 | A partir de `DD_CUTOFF_HOUR` empieza al día siguiente; cuenta días laborables saltando sábados, domingos y los festivos `DD_HOLIDAYS` (`AAAA-MM-DD`, por líneas o comas). |
| F9 | Formato de la fecha y rango | `formatDateSpanish` :370-377 · rango :246 | «lunes 24 de febrero», siempre en español; una fecha si mín = máx, si no «mín – máx». |
| F10 | Render con estilos por estado | `renderDeliveryInfo` :221-249 · `renderBlock` :251-280 · `views/templates/hook/deliverydate.tpl:19-42` | Texto, icono, días y colores del estado; estilo en línea; todo escapado en la plantilla. |
| F11 | Auto-upgrade | `runAutoUpgrade` :381-454 · `isModuleManagerRequest` :461-466 · sellos :442 y :443-446 | En el BO ejecuta los `upgrade/*.php` pendientes, salvo en `/improve/modules/`; sella `ZEYVRODELIVERYDATE_VERSION` y `module.version`. |
| F12 | Upgrade 2.0.7 | `upgrade/upgrade-2.0.7.php:26-62` | Desregistra `displayProductPriceBlock`, conserva `DD_SHOW_LISTING` y `DD_SHOW_SEARCH`, invalida en OPcache solo los `.php` del módulo y limpia la caché del módulo. |
| F13 | Upgrades 2.0.2-2.0.6 | `upgrade/upgrade-2.0.2.php:12-17` … `upgrade-2.0.5.php:18-23` · `upgrade/upgrade-2.0.6.php:22-52` · `clearAllCaches` en `classes/ZeyvroModuleTrait.php:411-419` | 2.0.2-2.0.5 limpian la caché del módulo; 2.0.6 además invalida en OPcache sus `.php`. |
| F14 | Guard de OPcache | `classes/ZeyvroDeliverydateOpcacheGuard.php:32-59` (`ensure`) · `:61-75` (`invalidateAll`) · llamada en `zeyvro_deliverydate.php:15-16` | Antes de cargar ninguna otra clase del módulo, compara el `filemtime` de `zeyvro_deliverydate.php` con el guardado en `ZEYVRODELIVERYDATE_OPCACHE_MTIME`; si no coinciden, invalida en OPcache todos los `.php` del módulo y guarda la marca nueva. Sin OPcache o en CLI no hace nada. |
| F15 | Upgrade 2.0.9 | `upgrade/upgrade-2.0.9.php:29-133` (`upgrade_module_2_0_9`) · `:139-150` (`zeyvro_deliverydate_upgrade_2_0_9_hook_ok`) | Desregistra `header` y `displayProductButtons`; registra `displayHeader` con `registerHook()` en try/catch y, si no queda, con inserción idempotente en `hook_module`; devuelve false si `displayHeader` queda sin registrar; invalida en OPcache los `.php` del módulo y limpia la caché. |
