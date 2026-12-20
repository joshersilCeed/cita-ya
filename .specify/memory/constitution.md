<!--
Sync Impact Report:
- Version change: 1.0.0 → 1.1.0 (MINOR)
- Modified principles:
  - II. Idioma y mercado: admite moneda configurable desde la configuración general del salón (con euro `EUR` / `€` por defecto) en lugar de fijar exclusivamente euros (€).
- Modified sections:
  - Alcance del Producto y Restricciones (alineado con moneda configurable, `EUR` por defecto)
- Added sections: Ninguna
- Removed sections: Ninguna
- Templates requiring updates:
  - .specify/templates/plan-template.md (✅ updated)
  - .specify/templates/spec-template.md (✅ updated)
  - .specify/templates/tasks-template.md (✅ updated)
- Follow-up TODOs: Ninguno
-->

# Constitución de CitaYa

CitaYa es una aplicación para agendar citas de forma online en un negocio unipersonal de
peluquería. Estos principios gobiernan todas las decisiones de diseño, especificación y desarrollo.

## Principios Fundamentales

### I. Simplicidad ante todo

Ante dos soluciones válidas, se DEBE elegir siempre la más simple. CitaYa es una versión 1: NO SE
DEBE introducir arquitectura, abstracciones ni funciones pensadas para necesidades futuras que no
existen hoy.

**Motivo**: Evitar sobrecoste y retrasos para entregar una primera versión útil y fácil de mantener.

### II. Idioma y mercado

Todo el producto (interfaz, mensajes, avisos y textos visibles) DEBE estar redactado en español de
España. Todos los importes DEBEN expresarse en la moneda configurada del salón (con el euro,
`EUR` / `€`, como valor por defecto) y todos los textos visibles DEBEN gestionarse mediante archivos
de traducciones, sin literales fijos dispersos por el código.

**Motivo**: Asegurar coherencia lingüística para el mercado objetivo y facilitar correcciones o
futuros idiomas sin tocar la lógica.

### III. Cero alcance fantasma

NO SE DEBE implementar ninguna funcionalidad que no esté escrita y aprobada en la especificación
(`spec.md`). Si durante el trabajo surge una idea nueva o una mejora fuera de alcance, se DEBE
proponer aparte y NO construirla sin aprobación previa.

**Motivo**: Proteger el foco de la versión 1 y evitar trabajo no solicitado que retrase o complique
el producto.

### IV. Verificable por una persona no técnica

Cada criterio de éxito y cada entrega DEBE poder comprobarse directamente usando la aplicación en un
flujo real, sin necesidad de leer código, revisar bases de datos ni interpretar registros técnicos.

**Motivo**: Garantizar que el valor entregado sea transparente y comprobable por quien gestiona la
peluquería y por cualquier persona usuaria.

### V. Datos del usuario con respeto

La aplicación DEBE pedir únicamente los datos estrictamente imprescindibles para agendar y gestionar
una cita. NO SE DEBEN introducir claves, contraseñas, tokens ni secretos en el código fuente ni en
el repositorio.

**Motivo**: Proteger la privacidad de la clientela y evitar fugas de seguridad desde el primer día.

## Alcance del Producto y Restricciones

- El foco exclusivo de esta versión 1 es la reserva de citas online para una peluquería unipersonal.
- Cualquier texto mostrado al usuario DEBE residir en archivos de traducciones en español de España
  y respetar el formato de la moneda configurada del salón (`EUR` / `€` por defecto).
- Toda configuración sensible (credenciales, claves de API o secretos) DEBE suministrarse fuera del
  código fuente.

## Flujo de Trabajo y Verificación

- Ninguna tarea de desarrollo DEBE iniciarse sin una especificación aprobada que defina su alcance.
- Antes de planificar e implementar, todo cambio DEBE superar una comprobación explícita frente a
  los cinco principios de esta constitución.
- Cada historia de usuario se considera terminada únicamente cuando una persona no técnica puede
  verificar sus criterios de éxito usando la aplicación.

## Gobernanza

Esta constitución prevalece sobre cualquier otra práctica, plantilla o decisión informal del
proyecto.

- **Enmiendas**: Cualquier cambio DEBE documentarse en este archivo, contar con aprobación
  explícita y propagarse a las plantillas afectadas en `.specify/templates/`.
- **Versionado**: Se sigue versionado semántico (`MAJOR.MINOR.PATCH`): `MAJOR` para eliminar o
  redefinir principios de forma incompatible, `MINOR` para añadir principios o reglas relevantes y
  `PATCH` para aclaraciones o correcciones de redacción.
- **Revisión de cumplimiento**: Toda especificación (`spec.md`), plan (`plan.md`), lista de tareas
  (`tasks.md`) y entrega DEBE revisarse frente a estos principios; cualquier desviación de
  simplicidad DEBE justificarse por escrito antes de aplicarse.

**Version**: 1.1.0 | **Ratified**: 2026-11-30 | **Last Amended**: 2026-12-20
