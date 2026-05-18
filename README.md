# Módulo PrestaShop: deliverydate
**"Recíbelo el día"** – Fecha estimada de entrega en ficha de producto

Versión: 1.0.0 · Compatible: PrestaShop 8.x · Autor: Zeyvro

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
