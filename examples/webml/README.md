# Ejemplo WebML (catálogo / reservas)

Este ejemplo representa cómo se modela una aplicación **data-intensive** usando **WebML**.

## Unidades (Contenido / Estructura)

- `Customer(id, name, email, phone)`
- `Room(id, name, type, price_per_night)`
- `Reservation(id, customer_id, room_id, check_in, check_out, total)`

---

## Páginas (Composición) y Enlaces (Navegación)

```mermaid
flowchart LR
  A[Home] --> B[Listar Clientes]
  A --> C[Listar Habitaciones]
  A --> D[Nueva Reserva]
  B --> E[Detalle Cliente]
  C --> F[Detalle Habitación]
  D --> G[Confirmación]
```
