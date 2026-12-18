# CitaYa — Guía de Contexto Rápido

Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

> **Instrucción para el agente:** No escanees todo el repositorio para entender los requisitos o la arquitectura. Consulta directamente los archivos listados a continuación según la información que necesites.

---

## 1. Fuente de la verdad

Documentos base redactados como referencia principal del proyecto:

- **Descripción y reglas del proyecto:**
  - `especificaciones-usuario/01-descripcion-proyecto/descripcion-proyecto.md`
- **Modelo Entidad-Relación (ER) y esquema de datos:** `especificaciones-usuario/02-entidad-relacion/`
  - `especificaciones-usuario/02-entidad-relacion/citaya_er.md`
  - `especificaciones-usuario/02-entidad-relacion/citaya_er.mermaid`
  - `especificaciones-usuario/02-entidad-relacion/citaya_er_logico.md`
- **Endpoints y contratos de vistas/rutas:** `especificaciones-usuario/03-endponts/`
  - `especificaciones-usuario/03-endponts/rutas_publicas.md`
  - `especificaciones-usuario/03-endponts/rutas_privadas.md`

---

## 2. Especificaciones (Spec-Kit)

Para la obtención de las especificaciones se utilizó **Spec-Kit** a partir de la fuente de la verdad (archivos del punto anterior), generando los archivos de constitución y de especificaciones:

- **Constitución del proyecto:**
  - `.specify/memory/constitution.md`
- **Especificación funcional generada:**
  - `specs/001-mvp-citaya/spec.md`

---

## 3. Priorización MoSCoW y requisitos no funcionales

Partiendo de las especificaciones del punto anterior, los requisitos se han ordenado y priorizado en el documento de priorización MoSCoW (ubicado en `especificaciones-usuario/`), en el que además se han incluido los requisitos no funcionales:

- **Priorización MoSCoW, requisitos no funcionales y coherencia curricular:**
  - `especificaciones-usuario/04-priorizacion-moscow/moscow.md`

---

## 4. Planificación por sprints

La implementación del proyecto se aborda de forma **estrictamente secuencial por sprints** —no se inicia un sprint hasta que el anterior está implementado, probado y fusionado en `main` (en su propia rama mediante `git merge --no-ff`)—, organizados por **URLs navegables** según dependencias funcionales y prioridad MoSCoW (`M` → `S` → `C`, comenzando por la parte administrativa en cada bloque). Por ello, al trabajar en cualquier sprint, el agente debe **inspeccionar el código ya consolidado** de sprints previos para reutilizarlo y evitar duplicar lógica o alterar la funcionalidad ya implementada. Durante los sprints funcionales (`02`–`21`) se aplica un diseño *responsive Mobile-First* con tonos neutros, reservando el acabado visual definitivo para el sprint final (`22-diseno-visual`):

- **Planificación secuencial, mapa maestro y alcance de cada sprint:**
  - `especificaciones-usuario/05-sprints/sprints.md`
