<laravel-boost-guidelines>
=== .ai/citaya rules ===

# CitaYa: contexto del proyecto

## Stack tecnológico

- **Framework**: Laravel 13 (PHP 8.5)
- **Frontend**: Tailwind CSS
- **Base de datos**: mysql:8.4 (via Laravel Sail)
- **Cache, sesiones y colas**: mysql:8.4 (via Laravel Sail, driver `database`)
- **Tests**: Pest + PHPUnit
- **Herramientas de calidad**: Pint (`preset: laravel` en `pint.json`), PHPStan nivel 5 (`phpstan.neon`), PHP_CodeSniffer PSR-12 (`.phpcs.xml`)

## Entorno de desarrollo

- Todos los comandos CLI se ejecutan con el prefijo `sail`:

```bash
sail up -d                              # Levantar contenedores
sail artisan <comando>                  # Comandos Artisan
sail composer require <paquete>         # Instalar paquetes PHP
sail npm run dev                        # Compilar assets (modo desarrollo)
sail php vendor/bin/pint                # Formatear código
sail php vendor/bin/phpstan analyse     # Análisis estático
```

- La aplicación está disponible en `http://localhost:8001`
- El panel de depuración está en `http://localhost:8001/telescope`
- Mailpit (correo local) está disponible en `http://localhost:8025`
- MySQL desde el host (TablePlus/DBeaver): `127.0.0.1:3307` (usuario `sail`, BD `citaya`; dentro de Docker es `mysql:3306`)

## Convenciones del código

- Rutas definidas en `routes/web.php` (con `Route::resource` / `Route::get`)
- Controladores en `app/Http/Controllers/`, modelos en `app/Models/`
- Vistas Blade en `resources/views/`, envueltas en el componente de layout `<x-layout>` (`resources/views/components/layout.blade.php`)
- Todo texto visible de la interfaz se pide con `__('messages.clave')`, nunca escrito a mano
- Mensajes de error de validación en español, en `lang/es/validation.php`
- Type hints obligatorios en todos los métodos públicos
- Formatear con `sail php vendor/bin/pint` antes de cada commit

## Patrones del proyecto

- Los controladores siguen el patrón resource (index, show, create, store, edit, update, destroy)
- Los componentes Blade están en `resources/views/components/`
- No usar `return true` en `authorize()` sin comentar por qué

## Sobre la aplicación

- Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

## Sobre las especificaciones

### Fuente de la verdad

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

### Especificaciones (Spec-Kit)

Para la obtención de las especificaciones se utilizó **Spec-Kit** a partir de la fuente de la verdad (archivos del punto anterior), generando los archivos de constitución y de especificaciones:

- **Constitución del proyecto:**
    - `.specify/memory/constitution.md`
- **Especificación funcional generada:**
    - `specs/001-mvp-citaya/spec.md`

### Priorización MoSCoW y requisitos no funcionales

Partiendo de las especificaciones del punto anterior, los requisitos se han ordenado y priorizado en el documento de priorización MoSCoW (ubicado en `especificaciones/`), en el que además se han incluido los requisitos no funcionales:

- **Priorización MoSCoW, requisitos no funcionales y coherencia curricular:**
    - `especificaciones/04-priorizacion-moscow/moscow-v2.md`
- **Requisitos funcionales del MVP (solo bloque `M`):**
    - `especificaciones/04-priorizacion-moscow/FR-moscow-v2.md` — Para consultar de forma directa qué se implementa en el MVP sin tener que leer los 39 requisitos generales de `spec.md`.

### Planificación por sprints

La implementación del proyecto se aborda de forma **estrictamente secuencial por sprints** —no se inicia un sprint hasta que el anterior está implementado, probado y fusionado en `main` (en su propia rama mediante `git merge --no-ff`)—, organizados por **URLs navegables** según dependencias funcionales y prioridad MoSCoW (`M` obligatorio en el MVP: sprints `04`–`09` → `S` opcional según tiempo: sprints `10`–`13`, comenzando por la parte administrativa en cada bloque; `C` queda especificado sin sprints asignados). Por ello, al trabajar en cualquier sprint, el agente debe **inspeccionar el código ya consolidado** de sprints previos para reutilizarlo y evitar duplicar lógica o alterar la funcionalidad ya implementada. Durante los sprints funcionales se aplica un diseño _responsive Mobile-First_ con tonos neutros, reservando el acabado visual definitivo para el sprint final (`14-diseno-visual` o correlativo tras el último sprint implementado):

- **Planificación secuencial, mapa maestro y alcance de cada sprint:**
    - `especificaciones/05-sprints/sprints-v2.md`

=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== laravel/v13 rules ===

# Laravel 13

- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
