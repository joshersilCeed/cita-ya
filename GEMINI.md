# CitaYa — Guía de Contexto Rápido

Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

> **Instrucción para el agente:** No escanees todo el repositorio para entender los requisitos o la arquitectura. Consulta directamente los archivos listados a continuación según la información que necesites.

---

## 1. Fuente de la verdad

Documentos base redactados como referencia principal del proyecto:

- **Descripción y reglas del proyecto:**
  - `especificaciones/01-descripcion-proyecto/descripcion-proyecto.md`
- **Modelo Entidad-Relación (ER) y esquema de datos:** `especificaciones/02-entidad-relacion/`
  - `especificaciones/02-entidad-relacion/citaya_er.md`
  - `especificaciones/02-entidad-relacion/citaya_er.mermaid`
  - `especificaciones/02-entidad-relacion/citaya_er_logico.md`
- **Endpoints y contratos de vistas/rutas:** `especificaciones/03-endponts/`
  - `especificaciones/03-endponts/rutas_publicas.md`
  - `especificaciones/03-endponts/rutas_privadas.md`

---

## 2. Especificaciones (Spec-Kit)

Para la obtención de las especificaciones se utilizó **Spec-Kit** a partir de la fuente de la verdad (archivos del punto anterior), generando los archivos de constitución y de especificaciones:

- **Constitución del proyecto:**
  - `.specify/memory/constitution.md`
- **Especificación funcional generada:**
  - `specs/001-mvp-citaya/spec.md`

---

## 3. Priorización MoSCoW y requisitos no funcionales

Partiendo de las especificaciones del punto anterior, los requisitos se han ordenado y priorizado en el documento de priorización MoSCoW (ubicado en `especificaciones/`), en el que además se han incluido los requisitos no funcionales:

- **Priorización MoSCoW, requisitos no funcionales y coherencia curricular:**
  - `especificaciones/04-priorizacion-moscow/moscow-v2.md`
- **Requisitos funcionales del MVP (solo bloque `M`):**
  - `especificaciones/04-priorizacion-moscow/FR-moscow-v2.md` — Para consultar de forma directa qué se implementa en el MVP sin tener que leer los 39 requisitos generales de `spec.md`.

---

## 4. Planificación por sprints

La implementación del proyecto se aborda de forma **estrictamente secuencial por sprints** —no se inicia un sprint hasta que el anterior está implementado, probado y fusionado en `main` (en su propia rama mediante `git merge --no-ff`)—, organizados por **URLs navegables** según dependencias funcionales y prioridad MoSCoW (`M` obligatorio en el MVP: sprints `04`–`09` → `S` opcional según tiempo: sprints `10`–`13`, comenzando por la parte administrativa en cada bloque; `C` queda especificado sin sprints asignados). Por ello, al trabajar en cualquier sprint, el agente debe **inspeccionar el código ya consolidado** de sprints previos para reutilizarlo y evitar duplicar lógica o alterar la funcionalidad ya implementada. Durante los sprints funcionales se aplica un diseño _responsive Mobile-First_ con tonos neutros, reservando el acabado visual definitivo para el sprint final (`14-diseno-visual` o correlativo tras el último sprint implementado):

- **Planificación secuencial, mapa maestro y alcance de cada sprint:**
  - `especificaciones/05-sprints/sprints-v2.md`
