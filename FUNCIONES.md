# FUNCIONES — zeyvro_deliverydate 2.0.7

- Fecha: 2026-09-28 (Code, sesión de la 2.0.7)
- Medido en: el código de la rama `feature/v2.0.7` de este repo, el mismo que empaqueta `build-module-zip.py` en `C:\Dev\releases\zeyvro_deliverydate\2.0.7\`.
- Líneas: `fichero:inicio-fin` (inicio = firma de la función; fin = su llave de cierre). Sin fichero = `zeyvro_deliverydate.php`.
- Índice: paso 4 de la vuelta funcional sobre la 2.0.6 (13 funciones). En la 2.0.7 desaparece la F7 de entonces (listados y búsqueda) y entra el upgrade 2.0.7.

| ID | Función | Dónde | Qué hace |
|---|---|---|---|
| F1 | Instalación | `install` :55-67 · `installConfig` :74-110 | Registra `displayProductAdditionalInfo`, `displayProductButtons` y `header`, y guarda las 32 claves `DD_*` por defecto. |
| F2 | Desinstalación conservadora | `uninstall` :69-72 | Solo `parent::uninstall()`: no hay tablas y la configuración `DD_*` se conserva. |
| F3 | Panel del BO | `getContent` :116-166 · `getConfigValues` :168-189 · `views/templates/admin/config.tpl:214-493` (vista previa :461-480) | Guarda las 32 claves al enviar `submit_deliverydate` (enteros con `(int)`, casillas 0/1), muestra la confirmación y pinta el panel con los valores guardados y una vista previa de los 3 estados. |
| F4 | CSS del front | `hookHeader` :195-198 | Carga `views/css/deliverydate.css` en todas las páginas. |
| F5 | Bloque en la ficha de producto | `hookDisplayProductAdditionalInfo` :203-210 | Pinta el bloque si `DD_SHOW_PRODUCT` = 1; si no, nada. |
| F6 | `displayProductButtons` vacío | `hookDisplayProductButtons` :216-219 | Devuelve `''` a propósito, para no pintar el bloque dos veces. |
| F7 | Estado fast / slow / out | `getDeliveryState` :286-313 (disponibilidad sin stock :297) | `out` si no está disponible para pedido; `fast` si hay stock; `slow` si no hay stock y admite pedidos (`allow_oosp` en array; `Product::isAvailableWhenOutOfStock()` en objeto, desde la 2.0.7); si no, `out`. |
| F8 | Fecha de entrega | `getDeliveryDate` :315-329 · `nextWorkday` :331-346 · `isNonWorkday` :348-355 · `getHolidaysList` :357-372 | A partir de `DD_CUTOFF_HOUR` empieza al día siguiente; cuenta días laborables saltando sábados, domingos y los festivos `DD_HOLIDAYS` (`AAAA-MM-DD`, por líneas o comas). |
| F9 | Formato de la fecha y rango | `formatDateSpanish` :374-381 · rango :250 | «lunes 24 de febrero», siempre en español; una fecha si mín = máx, si no «mín – máx». |
| F10 | Render con estilos por estado | `renderDeliveryInfo` :225-253 · `renderBlock` :255-284 · `views/templates/hook/deliverydate.tpl:19-42` | Texto, icono, días y colores del estado; estilo en línea; todo escapado en la plantilla. |
| F11 | Auto-upgrade | `runAutoUpgrade` :385-458 · `isModuleManagerRequest` :465-470 · sellos :446 y :447-450 | En el BO ejecuta los `upgrade/*.php` pendientes, salvo en `/improve/modules/`; sella `ZEYVRODELIVERYDATE_VERSION` y `module.version`. |
| F12 | Upgrade 2.0.7 | `upgrade/upgrade-2.0.7.php:26-62` | Desregistra `displayProductPriceBlock`, conserva `DD_SHOW_LISTING` y `DD_SHOW_SEARCH`, invalida en OPcache solo los `.php` del módulo y limpia la caché del módulo. |
| F13 | Upgrades 2.0.2-2.0.6 | `upgrade/upgrade-2.0.2.php:12-17` … `upgrade-2.0.5.php:18-23` · `upgrade/upgrade-2.0.6.php:22-52` · `clearAllCaches` en `classes/ZeyvroModuleTrait.php:241-249` | 2.0.2-2.0.5 limpian la caché del módulo; 2.0.6 además invalida en OPcache sus `.php`. |
