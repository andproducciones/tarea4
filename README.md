# Explicación del Demo

En este demo muestro cómo aplicar **Model-Driven Web Engineering (MDWE)** junto con **ORM (Mapeo Objeto–Relacional)** usando **PHP en WAMP**.  
La idea es tener algo práctico, fácil de correr en local, y que al mismo tiempo cumpla con la parte teórica que pide la materia.

## 1. Qué hace la aplicación
Armé un **mini sistema de hotel** con tres entidades principales:
- **Clientes**
- **Habitaciones**
- **Reservas**

Con esto se puede:
- Hacer operaciones **CRUD** (crear, listar, editar, eliminar).
- Calcular automáticamente el **total de una reserva** según noches × precio.
- Usar una interfaz sencilla en el navegador (`public/index.php`).

Básicamente, es un ejemplo de cómo un **modelo de datos** se convierte en una app real.

---

## 2. Parte MDWE
Preparé ejemplos en las carpetas `examples/` y `docs/` donde se ve el modelado con:
- **WebML** → modelos de contenido, navegación y presentación.
- **UWE** → casos de uso, clases UML y navegación.
- **IFML (OMG)** → interacción y flujos de la interfaz.
- Además, hice un **comparativo** (`docs/Comparativo_WebML_UWE_IFML.md`) explicando ventajas y diferencias.

---

## 3. Parte ORM
En `src/Core/Model.php` programé un **mini ORM casero** que permite:
- Usar métodos como `find()`, `all()`, `create()`, `update()`, `delete()`.
- Manejar relaciones (por ejemplo, una reserva pertenece a un cliente y a una habitación).

Los modelos son:
- `Customer.php` → tabla `customers`
- `Room.php` → tabla `rooms`
- `Reservation.php` → tabla `reservations`

De esta forma, trabajo con **objetos PHP** en vez de estar escribiendo SQL directamente.

---

## 4. Evidencias
Para la entrega voy a incluir:
1. **Capturas de pantalla** con clientes, habitaciones y reservas funcionando.
2. **Ejemplos y comparativo MDWE** que ya están en `examples/` y `docs/`.
3. **Un video corto** (2–4 min) mostrando cómo instalo la base de datos, creo registros y explico el ORM (usando el guion en `docs/VideoDemoScript.md`).

---

✅ En resumen: con este demo logré juntar la parte **teórica de MDWE** con una **implementación práctica en PHP** usando ORM.  
Así queda claro cómo los modelos conceptuales pueden transformarse en un sistema web real.
