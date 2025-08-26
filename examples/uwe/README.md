# Ejemplo UWE (perfil UML)

En este ejemplo se aplica **UWE (UML-based Web Engineering)** para modelar la aplicación web del sistema de reservas.

## Modelo de Requisitos (Casos de Uso)

- **UC1:** Gestionar Clientes (CRUD)
- **UC2:** Gestionar Habitaciones (CRUD)
- **UC3:** Crear Reserva
- **UC4:** Listar Reservas

---

## Modelo de Contenido (Clases UML)

```mermaid
classDiagram
  class Customer { +id: int; +name: string; +email: string; +phone: string }
  class Room { +id: int; +name: string; +type: string; +price_per_night: decimal }
  class Reservation { +id: int; +check_in: date; +check_out: date; +total: decimal }
  Customer "1" --> "0..*" Reservation : hace
  Room "1" --> "0..*" Reservation : asigna
```
