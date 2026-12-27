---
name: peladonpe-laravel-views-mock
description: >-
    Implementa y culmina las vistas Blade mock de Laravel (index, show, edit y
    vistas directas con Route::view) componiendo <x-layout>, parciales y
    componentes reutilizables con Tailwind CSS, accesibilidad y textos en
    lang/<idioma>/messages.php mediante __(), siguiendo un flujo en dos fases
    con confirmación previa y comprobación de archivos huérfanos. Usar tras
    generar los datos y controladores mock del proyecto.
---

# Skill: peladonpe-laravel-views-mock

## Propósito y alcance

Esta skill culmina la capa de presentación mock del proyecto implementando las vistas Blade asociadas a:

- Los métodos de visualización de los controladores mock (`index`, `show` y, cuando las especificaciones no incluyan `show`, `edit`), respetando subcarpetas/namespaces (p. ej. `admin.*`).
- Las vistas directas registradas sin controlador mediante `Route::view(...)` en `routes/web.php` (p. ej. `/privacidad` → `resources/views/privacidad.blade.php`).
- El layout base (`<x-layout>`), los parciales (`resources/views/partials/*`), los componentes reutilizables (`app/View/Components/*` + `resources/views/components/*`), los ajustes puntuales de `resources/css/app.css` (solo si son necesarios) y los textos en `lang/<idioma>/messages.php`.

Si `peladonpe-laravel-controllers-mock` ya creó archivos `.blade.php` vacíos, esta skill los **rellena/culmina** (sin sobrescribir vistas que ya tengan contenido salvo confirmación explícita del usuario).

## Input esperado

Rutas o vistas a implementar (normalmente ya definidas en `routes/web.php` y llamadas desde los controladores mock previamente implementados) y, opcionalmente, indicaciones visuales o funcionales concretas. Si no existen rutas ni controladores mock que las llamen, el agente deberá indicarlo al usuario y esperar instrucciones.

## Flujo de trabajo obligatorio en 2 fases

### Fase 1: Análisis, propuesta y confirmación previa (SIN crear ni modificar archivos)

Antes de escribir, editar o borrar **ningún** archivo:

1. **Inspección del proyecto:** analiza `routes/web.php`, los controladores mock (`app/Http/Controllers/**`), `resources/views/**`, `resources/css/app.css`, `app/View/Components/**`, `lang/*/messages.php` y las especificaciones del proyecto.
2. **Requisitos concretos de cada vista:** extrae de las especificaciones las características funcionales propias de cada pantalla (p. ej. en `/` un calendario semanal con selector de servicios debajo). Anota cualquier duda o ambigüedad.
3. **Detección previa de posibles archivos/métodos huérfanos (sin borrar aún):**
   - Métodos `index`, `show` o `edit` en los controladores mock que no estén asociados a ninguna ruta en `routes/web.php`.
   - Controladores mock completos que no se usen en `routes/web.php` ni en ninguna otra parte del proyecto.
   - Vistas Blade que no sean referenciadas directa ni indirectamente (ni por un controlador mock, ni por `Route::view(...)`, ni mediante `<x-...>` o `@include`).
   - Verifica las referencias en el proyecto antes de señalarlos y prepara la propuesta de eliminación para que el usuario decida.
4. **Propuesta al programador:** muestra un resumen claro con:
   - Listado de vistas a implementar/culminar (indicando ruta, controlador/método o `Route::view(...)`, archivo `.blade.php` y si está vacío o ya tiene contenido).
   - Estructura propuesta de `<x-layout>`, parciales (`partials/*`) y componentes reutilizables (`app/View/Components/*` + `resources/views/components/*`).
   - **Estilo visual propuesto:** si el usuario no ha dado indicaciones previas, propón por defecto un boceto funcional **responsive** (adaptado incluso a pantallas muy pequeñas, p. ej. `350px`), **mobile-first** (siempre que no añada complejidad innecesaria con `min-width` o equivalentes), usando **Tailwind CSS**, estética **neutra** (texto negro sobre fondo blanco y sombreados/bordes en tonos grises) y **solo modo claro por defecto** (**no** propongas modo oscuro ni selector de tema oscuro aunque `./ejemplo-output/` lo incluya, salvo que el usuario lo pida expresamente), ya que el acabado visual final suele abordarse en una fase posterior. Indica si será necesario añadir variables o reglas en `resources/css/app.css`.
   - Idiomas detectados en `lang/` y grupos de claves nuevas que se añadirán en `lang/<idioma>/messages.php` (preservando las existentes).
   - Posibles métodos, controladores o vistas huérfanas detectadas (proponiendo su borrado, si procede).
   - Dudas funcionales o de diseño pendientes.
5. **PARADA OBLIGATORIA:** espera la confirmación explícita o las indicaciones del programador antes de pasar a la Fase 2.

### Fase 2: Implementación y comprobación final (solo tras confirmación)

1. **Layout, parciales y componentes:**
   - Implementa `<x-layout>` (sin escribir `<html>` ni `<head>` en las vistas) usando `./ejemplo-output/resources/views/components/layout.blade.php` y `./ejemplo-output/resources/views/partials/` como referencia.
   - Modulariza partes repetidas con componentes (`sail artisan make:component <NombreComponente>` o `php artisan make:component <NombreComponente>` si no se usa Sail). Completa la clase PHP con **type hints** completos y PHPDoc de array shape compatible con PHPStan nivel 5.
2. **Estilos en `resources/css/app.css`:**
   - Añade tokens o reglas personalizadas en `resources/css/app.css` **solo en caso necesario** (por ejemplo, estilos base de formulario o variables de color/modo oscuro **únicamente si el usuario lo solicitó**), tomando como referencia `./ejemplo-output/resources/css/app.css`.
3. **Vistas Blade (`index`, `show`, `edit` y vistas `Route::view`):**
   - Rellena las vistas confirmadas adaptando la estructura a las especificaciones del proyecto y **nunca** copiando rutas ni enlaces del ejemplo que no existan en `routes/web.php`.
   - Recorre colecciones con `@foreach` o `@forelse` (preferiblemente `@forelse` en listados para cubrir el estado vacío); cero lógica de negocio en la vista.
   - Aplica accesibilidad mínima: `alt` descriptivo en imágenes, jerarquía lógica de encabezados sin saltos (`h1` → `h2` → `h3`), `label`/`for` en formularios, `type="button"` y `aria-label` (y `aria-expanded` / `aria-controls` cuando proceda) en botones de icono o menú, `aria-current="page"` en enlaces activos y `aria-hidden="true"` en emojis/SVG puramente decorativos.
4. **Traducciones en `lang/<idioma>/messages.php`:**
   - Todo texto visible en las plantillas Blade debe usar `__('messages.clave')`, nunca texto literal.
   - Si `lang/es/messages.php` (u otro idioma existente, p. ej. `lang/en/messages.php`) ya existe, **añade únicamente las claves nuevas sin borrar ni alterar las existentes**.
   - Si no existe ningún archivo de traducción en el proyecto, crea como mínimo `lang/es/messages.php` siguiendo `./ejemplo-output/lang/es/messages.php`.
   - Si existen varios idiomas, añade el texto correspondiente en todos ellos.
5. **Limpieza de huérfanos (solo si el usuario lo autorizó):**
   - Elimina únicamente los métodos sin ruta, controladores sin uso o vistas Blade huérfanas que el usuario haya confirmado expresamente borrar tras la Fase 1.
6. **Comprobación final obligatoria:**
   - Ejecuta `sail artisan route:list` (o `php artisan route:list`) para verificar que todas las rutas apuntan a acciones o vistas existentes.
   - Revisa una vez más que no queden métodos `index`/`show`/`edit` sin ruta, controladores mock sin uso ni vistas Blade huérfanas (ni directas ni indirectas). Si aparece alguno nuevo, infórmalo y propón su borrado sin ejecutarlo hasta recibir confirmación.
   - Si se han creado o editado archivos PHP (p. ej. `app/View/Components/*` o `lang/*/messages.php`), ejecuta `sail php vendor/bin/pint --dirty --format agent` y `sail php vendor/bin/phpstan analyse`.
   - Verifica que las vistas Blade compilan sin errores (`sail artisan view:cache` seguido de `sail artisan view:clear` si no se desea dejar caché), que todas las claves `__('messages.*')` usadas en las vistas existen en los archivos de idioma y, si hay tests en el proyecto, ejecuta el subconjunto pertinente (`sail artisan test --compact`).
   - Si se ha modificado `resources/css/app.css` o `resources/js/app.js`, ejecuta `sail npm run build` (o indica al usuario ejecutar `sail npm run dev` / `build` para evitar el error de manifiesto de Vite).
   - Presenta un resumen breve de los archivos creados/modificados, el resultado de las verificaciones y cualquier elemento huérfano pendiente de decisión.

## Referencia

Sigue el patrón de `./ejemplo-output/` (ruta relativa). **Léelo antes de generar.**

- `./ejemplo-output/resources/views/products/index.blade.php` y `./ejemplo-output/resources/views/products/show.blade.php` — estructura de vistas con `<x-layout>`, `@forelse` y `__()`.
- `./ejemplo-output/resources/views/components/layout.blade.php` — layout base componiendo parciales.
- `./ejemplo-output/resources/views/partials/` — `head`, `header`, `navigation`, `footer` y `scripts`.
- `./ejemplo-output/app/View/Components/ProductCard.php` y `./ejemplo-output/resources/views/components/product-card.blade.php` — ejemplo de componente reutilizable con type hints y PHPDoc.
- `./ejemplo-output/resources/css/app.css` — referencia de variables, modo oscuro, `@theme` y estilos base de formulario para Tailwind v4.
- `./ejemplo-output/lang/es/messages.php` — estructura de claves de traducción en `lang/es/messages.php`.

> **Importante:** `ejemplo-output/` pertenece a una tienda de ejemplo (`welcome`, `products.*`, `categories.*`, `offers.*`, `favorites.index`, `contact`) e incluye un botón y estilos de modo oscuro a título ilustrativo. Adapta siempre rutas, componentes y textos al dominio real del proyecto, **no** llames a rutas inexistentes en `routes/web.php` y **no** añadas modo oscuro por defecto salvo que el usuario lo pida expresamente.

## Reglas

- Usa siempre `<x-layout>` en las vistas de página (no escribas `<html>` ni `<head>`).
- Modulariza partes repetidas con componentes (`sail artisan make:component <NombreComponente>`), con type hints completos, PHPDoc de array shape y verificación con Pint y PHPStan.
- Añade reglas o tokens en `resources/css/app.css` solo cuando sea necesario, pudiendo tomar `./ejemplo-output/resources/css/app.css` como referencia.
- Recorre los datos con `@foreach` o `@forelse`; cero lógica de negocio en las vistas.
- Cero texto visible literal en plantillas Blade: todo con `__('messages.clave')`, añadiendo claves nuevas sin borrar las existentes en todos los idiomas presentes (como mínimo `lang/es/messages.php`).
- Respeta siempre el estilo visual acordado con el usuario tras la Fase 1 (por defecto: boceto en **modo claro** —sin modo oscuro salvo petición expresa—, responsive hasta ~350px, mobile-first sin complejidad extra con `min-width`, Tailwind y estilo neutro).
- Cumple accesibilidad mínima (`alt`, jerarquía de encabezados, `label`/`for`, `aria-label`/`aria-expanded`/`aria-current`, `aria-hidden` en decoración) y nunca copies rutas inexistentes del ejemplo.
- Nunca borres métodos, controladores ni vistas huérfanas sin confirmación explícita previa del usuario.
