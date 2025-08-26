# Análisis comparativo: WebML, UWE, IFML (en el contexto MDWE)

## Resumen rápido

- **WebML** (Ceri, Fraternali, 2000): fuerte en **contenido + hipernavegación + presentación**; orientado a aplicaciones **data-intensive**, con foco en modelos de **estructura**, **composición**, **navegación** y **presentación**.
- **UWE** (Koch, Kraus, ~2001+): perfil **UML** que extiende con modelos de **requisitos, contenido, navegación, presentación y procesos**, con **metamodelo explícito** y transformaciones M2M/M2T.
- **IFML** (OMG, 2013): **estándar OMG** para modelar el **front-end** (UI, interacción y control) con **ViewContainers/Components**, **eventos** y **flows**; se integra con modelos de dominio y servicios.

---

## Tabla comparativa (alto nivel)

| Criterio             | WebML                                                       | UWE                                                                  | IFML                                                           |
| -------------------- | ----------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------- |
| **Enfoque**          | Lenguaje propio para aplicaciones web data-intensive        | Metodología y perfil UML para web                                    | Estándar OMG para **UI/front-end**                             |
| **Núcleo**           | Modelos de contenido, composición, navegación, presentación | Modelos de requisitos, contenido, navegación, presentación, procesos | View containers/components, events, actions, interaction flows |
| **Metamodelo**       | Sí (propio, base para WebRatio)                             | **Extiende UML** conservadoramente                                   | Metamodelo OMG, versión 1.0                                    |
| **Transformaciones** | Generación semiautomática (herramientas)                    | M2M/M2T con foco académico/industrial                                | M2T para front-ends, integración con UML/SysML/BPMN            |
| **Foco de calidad**  | Cohesión de navegación, páginas y operaciones               | Personalización, procesos, sistematicidad                            | UX, separación presentación/acciones, eventos                  |
| **Madurez**          | Clásico, muy citado en literatura                           | Muy documentado en academia, perfil UML                              | **Estándar** con soporte en herramientas                       |
| **Cuándo usar**      | CMS/data-centric, catálogos, CRUD web                       | Proyectos que piden UML en todo el ciclo                             | Apps con rica interacción de usuario / multi-canal             |

> 📌 Fuentes clave: ver `docs/Fuentes.md`.

---

## Conexión con el demo

- El **modelo de datos** (Clientes, Habitaciones, Reservas) refleja un dominio **data-intensive** típico de **WebML**.
- La **navegación y los casos de uso** se alinean con **UWE** (de requisitos → navegación → presentación).
- La **interfaz de usuario** (formularios, listas) y los **flujos** (crear → listar → reservar) se representan con **IFML** (view containers, eventos y flows).
