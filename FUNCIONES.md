# FUNCIONES — zeyvro_deliverydate 2.0.8

- Fecha: 2026-09-30 (Code, sesión de la 2.0.8)
- Medido en: el código de la rama `feature/v2.0.8` de este repo, el mismo que empaqueta `build-module-zip.py` en `C:\Dev\releases\zeyvro_deliverydate\2.0.8\`.
- Líneas: `fichero:inicio-fin` (inicio = firma de la función; fin = su llave de cierre). Sin fichero = `zeyvro_deliverydate.php`.
- Índice: paso 4 de la vuelta funcional sobre la 2.0.6 (13 funciones). En la 2.0.7 desaparece la F7 de entonces (listados y búsqueda) y entra el upgrade 2.0.7. En la 2.0.8 cambian F1, F4 y F6 (hooks con su nombre nuevo) y entra F14 (upgrade 2.0.8).

| ID | Función | Dónde | Qué hace |
|---|---|---|---|
| F1 | Instalación | `install` :55-66 · `installConfig` :73-109 | Registra `displayProductAdditionalInfo` y `displayHeader` (desde la 2.0.8; antes `header` y `displayProductButtons`), y guarda las 32 claves `DD_*` por defecto. |
| F2 | Desinstalación conservadora | `uninstall` :68-71 | Solo `parent::uninstall()`: no hay tablas y la configuración `DD_*` se conserva. |
| F3 | Panel del BO | `getContent` :115-165 · `getConfigValues` :167-188 · `views/templates/admin/config.tpl:214-493` (vista previa :461-480) | Guarda las 32 claves al enviar `submit_deliverydate` (enteros con `(int)`, casillas 0/1), muestra la confirmación y pinta el panel con los valores guardados y una vista previa de los 3 estados. |
| F4 | CSS del front | `hookDisplayHeader` :194-197 · alias `hookHeader` :203-206 | Carga `views/css/deliverydate.css` en todas las páginas. Desde la 2.0.8 el hook registrado es `displayHeader`; `hookHeader` solo llama a `hookDisplayHeader`, para las instalaciones anteriores hasta que corre el upgrade 2.0.8. |
| F5 | Bloque en la ficha de producto | `hookDisplayProductAdditionalInfo` :211-218 | Pinta el bloque si `DD_SHOW_PRODUCT` = 1; si no, nada. |
| F6 | `displayProductButtons` vacío, ya sin registrar | `hookDisplayProductButtons` :224-227 | Devuelve `''`. Desde la 2.0.8 `install` no registra el hook y el upgrade 2.0.8 lo desengancha; el método se queda para las instalaciones anteriores hasta que corre el upgrade. |
| F7 | Estado fast / slow / out | `getDeliveryState` :294-321 (disponibilidad sin stock :305) | `out` si no está disponible para pedido; `fast` si hay stock; `slow` si no hay stock y admite pedidos (`allow_oosp` en array; `Product::isAvailableWhenOutOfStock()` en objeto, desde la 2.0.7); si no, `out`. |
| F8 | Fecha de entrega | `getDeliveryDate` :323-337 · `nextWorkday` :339-354 · `isNonWorkday` :356-363 · `getHolidaysList` :365-380 | A partir de `DD_CUTOFF_HOUR` empieza al día siguiente; cuenta días laborables saltando sábados, domingos y los festivos `DD_HOLIDAYS` (`AAAA-MM-DD`, por líneas o comas). |
| F9 | Formato de la fecha y rango | `formatDateSpanish` :382-389 · rango :258 | «lunes 24 de febrero», siempre en español; una fecha si mín = máx, si no «mín – máx». |
| F10 | Render con estilos por estado | `renderDeliveryInfo` :233-261 · `renderBlock` :263-292 · `views/templates/hook/deliverydate.tpl:19-42` | Texto, icono, días y colores del estado; estilo en línea; todo escapado en la plantilla. |
| F11 | Auto-upgrade | `runAutoUpgrade` :393-466 · `isModuleManagerRequest` :473-478 · sellos :454 y :455-458 | En el BO ejecuta los `upgrade/*.php` pendientes, salvo en `/improve/modules/`; sella `ZEYVRODELIVERYDATE_VERSION` y `module.version`. |
| F12 | Upgrade 2.0.7 | `upgrade/upgrade-2.0.7.php:26-62` | Desregistra `displayProductPriceBlock`, conserva `DD_SHOW_LISTING` y `DD_SHOW_SEARCH`, invalida en OPcache solo los `.php` del módulo y limpia la caché del módulo. |
| F13 | Upgrades 2.0.2-2.0.6 | `upgrade/upgrade-2.0.2.php:12-17` … `upgrade-2.0.5.php:18-23` · `upgrade/upgrade-2.0.6.php:22-52` · `clearAllCaches` en `classes/ZeyvroModuleTrait.php:241-249` | 2.0.2-2.0.5 limpian la caché del módulo; 2.0.6 además invalida en OPcache sus `.php`. |
| F14 | Upgrade 2.0.8 | `upgrade/upgrade-2.0.8.php:26-80` | Desengancha el módulo de `header` y `displayProductButtons` (solo donde son filas propias de la tabla de hooks), registra `displayHeader`, invalida en OPcache solo los `.php` del módulo y limpia la caché del módulo. Anota en el registro si el módulo sigue en un hook antiguo, si `displayHeader` no se registra (y entonces devuelve `false`) o si OPcache no se invalida. |
