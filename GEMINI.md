# CitaYa — Guía de Contexto Rápido

Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

> **Instrucción para el agente:** No escanees todo el repositorio para entender los requisitos o la arquitectura. Consulta directamente los archivos listados a continuación según la información que necesites.

---

## 1. Fuente de la verdad (`.specify-usuario/`)

Documentos base redactados como referencia principal del proyecto:

- **Descripción y reglas del proyecto:**
  - `.specify-usuario/02-descripcion-proyecto/descripcion-proyecto.md`
- **Modelo Entidad-Relación (ER) y esquema de datos:** `.specify-usuario/03-entidad-relacion/`
  - `.specify-usuario/03-entidad-relacion/citaya_er.md`
  - `.specify-usuario/03-entidad-relacion/citaya_er.mermaid`
  - `.specify-usuario/03-entidad-relacion/citaya_er_logico.md`
- **Endpoints y contratos de vistas/rutas:** `.specify-usuario/04-endponts/`
  - `.specify-usuario/04-endponts/rutas_publicas.md`
  - `.specify-usuario/04-endponts/rutas_privadas.md`
- **Requisitos no funcionales, priorización MoSCoW y coherencia curricular:**
  - `.specify-usuario/05-priorizacion-moscow/moscow.md`

---

## 2. Flujo de trabajo con Spec-Kit

El proyecto se gestiona mediante **Spec-Kit** (ya inicializado en `.specify/`).

- **Guía de uso y flujo de trabajo de Spec-Kit:**
  - `.agents/skills/peladonpe-speckit/SKILL.md`
  - Orden de skills: `constitution` → `specify` → `clarify` → `plan` → `checklist` → `tasks` → `analyze` → `implement`
- **Constitución del proyecto:**
  - `.specify/memory/constitution.md`
- **Especificación funcional generada (MVP `001-mvp-citaya`):**
  - `specs/001-mvp-citaya/spec.md`
