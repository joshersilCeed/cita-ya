# CitaYa

Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

> **Guía de consulta rápida:** Consulta directamente los archivos enlazados a continuación según la información que necesites.

---

## 1. Fuente de la verdad

Documentos base redactados como referencia principal del proyecto:

- **Descripción y reglas del proyecto:**
  - [`.specify-usuario/01-descripcion-proyecto/descripcion-proyecto.md`](.specify-usuario/01-descripcion-proyecto/descripcion-proyecto.md)
- **Modelo Entidad-Relación (ER) y esquema de datos:** [`.specify-usuario/02-entidad-relacion/`](.specify-usuario/02-entidad-relacion/)
  - [`.specify-usuario/02-entidad-relacion/citaya_er.md`](.specify-usuario/02-entidad-relacion/citaya_er.md)
  - [`.specify-usuario/02-entidad-relacion/citaya_er.mermaid`](.specify-usuario/02-entidad-relacion/citaya_er.mermaid)
  - [`.specify-usuario/02-entidad-relacion/citaya_er_logico.md`](.specify-usuario/02-entidad-relacion/citaya_er_logico.md)
- **Endpoints y contratos de vistas/rutas:** [`.specify-usuario/03-endponts/`](.specify-usuario/03-endponts/)
  - [`.specify-usuario/03-endponts/rutas_publicas.md`](.specify-usuario/03-endponts/rutas_publicas.md)
  - [`.specify-usuario/03-endponts/rutas_privadas.md`](.specify-usuario/03-endponts/rutas_privadas.md)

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
  - [`.specify-usuario/04-priorizacion-moscow/moscow.md`](.specify-usuario/04-priorizacion-moscow/moscow.md)

---

## 4. Estrategia de implementación y flujo de trabajo

A partir de la especificación general ([`specs/001-mvp-citaya/spec.md`](specs/001-mvp-citaya/spec.md)) y siguiendo el orden de prioridad definido en el análisis MoSCoW ([`.specify-usuario/04-priorizacion-moscow/moscow.md`](.specify-usuario/04-priorizacion-moscow/moscow.md)), la implementación se abordará de forma progresiva mediante **sprints**:

- **Sprints como especificaciones parciales:** cada sprint delimitará un subconjunto abarcable en un plazo razonable —de mayor a menor prioridad, comenzando por la base técnica y funcional necesaria— referenciando directamente los requisitos e historias de usuario de `spec.md` y `moscow.md` para evitar duplicidades y mantener una única fuente de la verdad.
- **Metodología de desarrollo:** enfoque híbrido que combina **desarrollo manual asistido por IA** (para la arquitectura base, la lógica principal y los patrones de referencia) con **SDD (Spec-Driven Development) supervisado** en módulos repetitivos que sigan patrones ya consolidados, guiando y revisando siempre las decisiones de la IA sin delegar el control del proyecto.
- **Gestión de ramas en Git:** cada sprint se desarrollará en una rama independiente que se fusionará directamente en `main` (preferentemente mediante `git merge --no-ff` para conservar la trazabilidad de cada entrega). Al tratarse de un proyecto individual, no se utiliza el flujo de _Pull Requests_ para evitar trabajo innecesario.
- **Rama actual:** `01-especificaciones-generales` _(el desglose y seguimiento de sprints se incorporará en este documento una vez definidos)_.
