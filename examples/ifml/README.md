# Ejemplo IFML (front-end)

En este ejemplo se modela la interfaz y la interacción usando **IFML** (Interaction Flow Modeling Language).

## View Containers / Components

- `HomeVC` contiene:
  - `CustomersList`
  - `RoomsList`
  - `NewReservationForm`
  - `ReservationsList`

## Events → Navigation / Action Flows

- El evento **submit** en `NewReservationForm` dispara la acción `CreateReservation`.
- Al terminar, el flujo de navegación lleva a `ReservationsList`, mostrando la información actualizada.

```mermaid
flowchart LR
  subgraph HomeVC
    CL[CustomersList]:::cmp
    RL[RoomsList]:::cmp
    NF[NewReservationForm]:::cmp
    RS[ReservationsList]:::cmp
  end
  NF -- submit --> A[(CreateReservation)]
  A --> RS
  classDef cmp fill:#eef,stroke:#88a;
```
