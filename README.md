# CitaYa

Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

> **Guía de consulta rápida:** Consulta directamente los archivos enlazados a continuación según la información que necesites.

---

## 1. Fuente de la verdad

Documentos base redactados como referencia principal del proyecto:

- **Descripción y reglas del proyecto:**
  - [`especificaciones-usuario/01-descripcion-proyecto/descripcion-proyecto.md`](especificaciones-usuario/01-descripcion-proyecto/descripcion-proyecto.md)
- **Modelo Entidad-Relación (ER) y esquema de datos:** [`especificaciones-usuario/02-entidad-relacion/`](especificaciones-usuario/02-entidad-relacion/)
  - [`especificaciones-usuario/02-entidad-relacion/citaya_er.md`](especificaciones-usuario/02-entidad-relacion/citaya_er.md)
  - [`especificaciones-usuario/02-entidad-relacion/citaya_er.mermaid`](especificaciones-usuario/02-entidad-relacion/citaya_er.mermaid)
  - [`especificaciones-usuario/02-entidad-relacion/citaya_er_logico.md`](especificaciones-usuario/02-entidad-relacion/citaya_er_logico.md)
- **Endpoints y contratos de vistas/rutas:** [`especificaciones-usuario/03-endponts/`](especificaciones-usuario/03-endponts/)
  - [`especificaciones-usuario/03-endponts/rutas_publicas.md`](especificaciones-usuario/03-endponts/rutas_publicas.md)
  - [`especificaciones-usuario/03-endponts/rutas_privadas.md`](especificaciones-usuario/03-endponts/rutas_privadas.md)

---

## 2. Especificaciones (Spec-Kit)

Para la obtención de las especificaciones nos hemos apoyado en **Spec-Kit** ([https://github.com/github/spec-kit](https://github.com/github/spec-kit)) a partir de la fuente de la verdad (archivos del punto anterior), generando los archivos de constitución y de especificaciones:

- **Constitución del proyecto:**
  - [`.specify/memory/constitution.md`](.specify/memory/constitution.md)
- **Especificación funcional generada:**
  - [`specs/001-mvp-citaya/spec.md`](specs/001-mvp-citaya/spec.md)

---

## 3. Priorización MoSCoW y requisitos no funcionales

Partiendo de las especificaciones del punto anterior, los requisitos se han ordenado y priorizado en el documento de priorización MoSCoW, en el que además se han incluido los requisitos no funcionales:

- **Priorización MoSCoW, requisitos no funcionales y coherencia curricular:**
  - [`especificaciones-usuario/04-priorizacion-moscow/moscow.md`](especificaciones-usuario/04-priorizacion-moscow/moscow.md)

---

## 4. Planificación por sprints y estrategia de implementación

A partir de la especificación general ([`specs/001-mvp-citaya/spec.md`](specs/001-mvp-citaya/spec.md)) y siguiendo el orden de prioridad definido en el análisis MoSCoW ([`especificaciones-usuario/04-priorizacion-moscow/moscow.md`](especificaciones-usuario/04-priorizacion-moscow/moscow.md)), la implementación se aborda de forma **estrictamente secuencial por sprints** —no se inicia un sprint hasta que el anterior está implementado, probado y fusionado en `main`—:

- **Organización por URLs y prioridad MoSCoW:** cada sprint delimita un subconjunto abarcable organizado por **URLs navegables** según sus dependencias funcionales y el orden **MoSCoW** (`M` → `S` → `C`, comenzando por la parte administrativa en cada bloque), referenciando directamente los requisitos e historias de usuario de `spec.md`, `moscow.md` y los contratos de rutas para evitar duplicidades y mantener una única fuente de la verdad.
- **Diseño visual progresivo:** durante los sprints funcionales (`02`–`21`) se aplica un diseño _responsive Mobile-First_ con tonos neutros, reservando la maquetación visual definitiva (en herramienta tipo Figma o equivalente) para el sprint final (`22-diseno-visual`).
- **Metodología de desarrollo:** enfoque híbrido que combina **desarrollo manual asistido por IA** (para la arquitectura base, la lógica principal y los patrones de referencia) con **SDD (Spec-Driven Development) supervisado** en módulos repetitivos que sigan patrones ya consolidados, guiando y revisando siempre las decisiones de la IA sin delegar el control del proyecto.
- **Gestión de ramas y seguimiento en Git:** cada sprint se desarrolla en una rama independiente que se fusiona directamente en `main` mediante `git merge --no-ff` para conservar la trazabilidad de cada entrega (sin flujo de _Pull Requests_ al tratarse de un proyecto individual). La rama `main` refleja en todo momento el estado consolidado del último sprint implementado y probado; las ramas del repositorio **no se borran**, permitiendo observar la evolución secuencial del proyecto y acceder en cualquier momento a una rama en proceso que aún no haya sido fusionada en `main`.
- **Planificación secuencial, mapa maestro y alcance de cada sprint:**
  - [`especificaciones-usuario/05-sprints/sprints.md`](especificaciones-usuario/05-sprints/sprints.md)
