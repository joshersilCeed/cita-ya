# CitaYa

## Sobre la aplicación

Aplicación web para la gestión y reserva de citas online de una peluquería unipersonal (**CitaYa** / Peluquería Davinia).

---

## Stack tecnológico

- **Backend:** Laravel 13 (PHP 8.5)
- **Frontend:** Tailwind CSS 4 + Vite 8
- **Base de datos, caché, sesiones y colas:** MySQL 8.4 (vía Laravel Sail, driver `database`)
- **Correo en local:** Mailpit (SMTP + panel web)
- **Entorno local:** Docker + Laravel Sail
- **Depuración:** Laravel Telescope
- **Tests:** Pest + PHPUnit
- **Calidad de código:** Laravel Pint (`preset: laravel`), Larastan / PHPStan (nivel 5) y PHP_CodeSniffer (`PSR-12`)

---

## Requisitos previos

- **Git**
- **Docker** y **Docker Compose** (en macOS/Windows: [Docker Desktop](https://www.docker.com/products/docker-desktop/) en ejecución; en Windows, recomendado con **WSL2**)
- _(Opcional)_ Recomendado php ≥ `8.5` para coincidir con el contenedor de Sail)\* y Composer en local. No son obligatorios: puedes instalar las dependencias usando Docker (ver paso 3).

---

## Puesta en marcha (entorno local con Laravel Sail)

> El proyecto se ejecuta íntegramente con **Laravel Sail**. Todos los comandos (`artisan`, `composer`, `npm`, `pest`, `pint`, etc.) se lanzan dentro de los contenedores usando `./vendor/bin/sail`.
>
> _(Opcional)_ Si quieres escribir `sail` sin `./vendor/bin/`, añade este alias a tu terminal (`~/.zshrc` o `~/.bashrc`):
>
> ```sh
> alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
> ```

### 1. Clonar el repositorio

```sh
git clone https://github.com/joshersilCeed/cita-ya.git
cd cita-ya
```

### 2. Configurar el archivo `.env`

Copia el archivo de ejemplo:

```sh
cp .env.example .env
```

Asegúrate de revisar estas variables en `.env` (ya vienen preconfiguradas en `.env.example`, salvo `APP_KEY`, que se genera en el paso 5):

```env
APP_NAME=CitaYa
APP_URL=http://localhost:8001
APP_PORT=8001
VITE_PORT=5174
FORWARD_DB_PORT=3307

APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=citaya
DB_USERNAME=sail
DB_PASSWORD=password

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
```

> **Sobre los puertos:** antes de arrancar, comprueba que `8001` (app), `5174` (Vite), `3307` (MySQL), `1025` (Mailpit SMTP) y `8025` (Mailpit web) estén libres en tu equipo. Si alguno está ocupado, cambia `APP_PORT` (y `APP_URL`), `VITE_PORT`, `FORWARD_DB_PORT`, `FORWARD_MAILPIT_PORT` o `FORWARD_MAILPIT_DASHBOARD_PORT`. **No cambies `DB_PORT=3306` ni `MAIL_PORT=1025`**: son los puertos internos dentro de la red Docker.

### 3. Instalar dependencias PHP (`vendor/`)

Al clonar el repositorio, la carpeta `vendor/` no existe y es necesaria para disponer de `./vendor/bin/sail`:

- **Opción A — Solo con Docker (sin PHP ni Composer locales):**
    ```sh
    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -v "$(pwd):/var/www/html" \
        -w /var/www/html \
        laravelsail/php85-composer:latest \
        composer install --ignore-platform-reqs
    ```
    Usa un contenedor temporal oficial de Sail (`laravelsail/php85-composer:latest`, con PHP 8.5 y Composer) únicamente para generar `vendor/` y disponer de `./vendor/bin/sail`:
    - `--rm`: elimina el contenedor al terminar.
    - `-u "$(id -u):$(id -g)"`: crea `vendor/` con tu usuario local (no `root`), evitando problemas de permisos.
    - `-v "$(pwd):/var/www/html"` y `-w /var/www/html`: monta el proyecto actual y ejecuta Composer dentro de él.
    - `--ignore-platform-reqs`: evita errores si la imagen mínima no incluye alguna extensión que sí traerá después el contenedor `sail-8.5/app`.
- **Opción B — Si ya tienes PHP ≥ `8.5` y Composer en local:**
    ```sh
    composer install
    ```

### 4. Levantar los contenedores

```sh
./vendor/bin/sail up -d
```

La primera vez construirá la imagen `sail-8.5/app`, descargará `mysql:8.4` y `axllent/mailpit:latest`, y creará automáticamente en MySQL tanto la base de datos `citaya` como la base de datos `testing`.

Puedes comprobar que todos los servicios están activos y saludables con:

```sh
./vendor/bin/sail ps
```

### 5. Generar `APP_KEY` y ejecutar migraciones

```sh
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
```

### 6. Instalar dependencias frontend y arrancar Vite

```sh
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

_(Deja `sail npm run dev` corriendo en otra terminal para recarga en caliente con HMR en `VITE_PORT`. Si solo quieres compilar los assets una vez sin modo desarrollo, ejecuta `./vendor/bin/sail npm run build`.)_

---

## Servicios, URLs y puertos

| Servicio                | URL / Dirección                 | Puerto host | Puerto interno Docker | Variable `.env`                  |
| ----------------------- | ------------------------------- | ----------- | --------------------- | -------------------------------- |
| **Aplicación web**      | http://localhost:8001           | `8001`      | `80`                  | `APP_PORT` / `APP_URL`           |
| **Laravel Telescope**   | http://localhost:8001/telescope | `8001`      | `80`                  | `APP_PORT`                       |
| **Vite (HMR)**          | http://localhost:5174           | `5174`      | `5174`                | `VITE_PORT`                      |
| **Mailpit (panel web)** | http://localhost:8025           | `8025`      | `8025`                | `FORWARD_MAILPIT_DASHBOARD_PORT` |
| **Mailpit (SMTP)**      | `127.0.0.1:1025`                | `1025`      | `1025`                | `FORWARD_MAILPIT_PORT`           |
| **MySQL 8.4**           | `127.0.0.1:3307`                | `3307`      | `3306`                | `FORWARD_DB_PORT` / `DB_PORT`    |

_(Los puertos `8001`, `5174` y `3307` se eligen para evitar colisiones con los puertos por defecto `80`/`8000`, `5173` y `3306` de otros proyectos o instalaciones locales.)_

### Conexión a la BD con cliente externo (TablePlus, DBeaver, etc.)

- **Motor:** MySQL (`8.4`)
- **Host:** `127.0.0.1` _(no uses `mysql`: ese nombre solo resuelve dentro de Docker)_
- **Puerto:** `3307` _(o el valor de `FORWARD_DB_PORT` en tu `.env`)_
- **Usuario:** `sail`
- **Contraseña:** `password`
- **Base de datos:** `citaya` _(la base de datos `testing` también está disponible en el mismo servidor)_

---

## Comandos habituales

```sh
# Contenedores
./vendor/bin/sail up -d                                 # Arrancar en segundo plano
./vendor/bin/sail down                                  # Detener contenedores (conserva datos)
./vendor/bin/sail ps                                    # Estado de los servicios

# Tests (usan la BD 'testing' definida en phpunit.xml)
./vendor/bin/sail php vendor/bin/pest

# Calidad de código
./vendor/bin/sail php vendor/bin/phpstan analyse        # Larastan / PHPStan (nivel 5)
./vendor/bin/sail php vendor/bin/phpcs --standard=PSR12 app --report=summary
./vendor/bin/sail php vendor/bin/phpcbf --standard=PSR12 app
./vendor/bin/sail php vendor/bin/pint --test            # Comprobar formato con Pint
./vendor/bin/sail php vendor/bin/pint                   # Formatear con Pint

# Sincronizar guías y skills de IA con Laravel Boost
./vendor/bin/sail artisan boost:update --no-discover --ignore-skills  # Tras modificar .ai/guidelines/citaya.md
./vendor/bin/sail artisan boost:update --no-discover                  # Tras añadir o eliminar una skill en .ai/skills/ (editar una ya enlazada no lo requiere)
```

---

## Migraciones

Ejecutar las migraciones es un **requisito obligatorio** para que la aplicación funcione, ya que las **sesiones**, la **caché** y las **colas** usan el driver `database` en MySQL (sin ellas aparecerá el error `Table 'citaya.sessions' doesn't exist`):

```sh
./vendor/bin/sail artisan migrate         # Ejecuta las migraciones pendientes
./vendor/bin/sail artisan migrate:status  # Comprueba el estado de las migraciones
```

*(Si necesitas reiniciar la base de datos desde cero en desarrollo, puedes ejecutar `./vendor/bin/sail artisan migrate:fresh`.)*

---

## Solución de problemas frecuentes

- **`bind: address already in use` al ejecutar `sail up -d`:** otro servicio de tu equipo o de otro proyecto Docker está usando ese puerto (p. ej., un MySQL local en el `3306`). Cambia la variable `APP_PORT`, `VITE_PORT`, `FORWARD_DB_PORT`, `FORWARD_MAILPIT_PORT` o `FORWARD_MAILPIT_DASHBOARD_PORT` correspondiente en `.env` y vuelve a ejecutar `./vendor/bin/sail up -d`.
- **Cambios en `DB_DATABASE` sin efecto tras el primer arranque:** MySQL solo crea la BD inicial al inicializar el volumen por primera vez. Si necesitas recrear el volumen desde cero (borrando los datos locales), ejecuta `./vendor/bin/sail down -v && ./vendor/bin/sail up -d` y vuelve a migrar.
- **Error de `Vite manifest not found`:** asegúrate de tener `./vendor/bin/sail npm run dev` en marcha o ejecuta `./vendor/bin/sail npm run build`.
- **`Error: Port <VITE_PORT> is already in use` al ejecutar `sail npm run dev`:** suele ocurrir cuando una ejecución anterior de Vite se ha quedado abierta en segundo plano dentro del contenedor (al tener `strictPort: true`, Vite no cambia de puerto automáticamente). Reinicia los contenedores y vuelve a lanzarlo:
    ```sh
    ./vendor/bin/sail down
    ./vendor/bin/sail up -d
    ./vendor/bin/sail npm run dev
    ```
- **Los tests fallan al conectar a `mysql`:** ejecútalos siempre dentro de Sail (`./vendor/bin/sail php vendor/bin/pest`), ya que `DB_HOST=mysql` solo resuelve dentro de la red Docker.

---

## Especificaciones

> **Guía de consulta rápida:** Consulta directamente los archivos enlazados a continuación según la información que necesites.

### 1. Fuente de la verdad

Documentos base redactados como referencia principal del proyecto:

- **Descripción y reglas del proyecto:**
    - [`especificaciones/01-descripcion-proyecto/descripcion-proyecto.md`](especificaciones/01-descripcion-proyecto/descripcion-proyecto.md)
- **Modelo Entidad-Relación (ER) y esquema de datos:** [`especificaciones/02-entidad-relacion/`](especificaciones/02-entidad-relacion/)
    - [`especificaciones/02-entidad-relacion/citaya_er.md`](especificaciones/02-entidad-relacion/citaya_er.md)
    - [`especificaciones/02-entidad-relacion/citaya_er.mermaid`](especificaciones/02-entidad-relacion/citaya_er.mermaid)
    - [`especificaciones/02-entidad-relacion/citaya_er_logico.md`](especificaciones/02-entidad-relacion/citaya_er_logico.md)
- **Endpoints y contratos de vistas/rutas:** [`especificaciones/03-endponts/`](especificaciones/03-endponts/)
    - [`especificaciones/03-endponts/rutas_publicas.md`](especificaciones/03-endponts/rutas_publicas.md)
    - [`especificaciones/03-endponts/rutas_privadas.md`](especificaciones/03-endponts/rutas_privadas.md)

---

### 2. Especificaciones (Spec-Kit)

Para la obtención de las especificaciones nos hemos apoyado en **Spec-Kit** ([https://github.com/github/spec-kit](https://github.com/github/spec-kit)) a partir de la fuente de la verdad (archivos del punto anterior), generando los archivos de constitución y de especificaciones:

- **Constitución del proyecto:**
    - [`.specify/memory/constitution.md`](.specify/memory/constitution.md)
- **Especificación funcional generada:**
    - [`specs/001-mvp-citaya/spec.md`](specs/001-mvp-citaya/spec.md)

---

### 3. Priorización MoSCoW y requisitos no funcionales

Partiendo de las especificaciones del punto anterior, los requisitos se han ordenado y priorizado en el documento de priorización MoSCoW, en el que además se han incluido los requisitos no funcionales:

- **Priorización MoSCoW, requisitos no funcionales y coherencia curricular:**
    - [`especificaciones/04-priorizacion-moscow/moscow-v2.md`](especificaciones/04-priorizacion-moscow/moscow-v2.md)
- **Requisitos funcionales del MVP (solo bloque `M`):**
    - [`especificaciones/04-priorizacion-moscow/FR-moscow-v2.md`](especificaciones/04-priorizacion-moscow/FR-moscow-v2.md) — Recoge únicamente los **25 `FR`** incluidos en el bloque **`M` (_Must have_)** (describiendo solo la parte que entra en el MVP cuando un `FR` también tiene alcance en `S` o `C`), para hacerse una idea rápida y completa de lo que se va a implementar sin tener que leer los 39 requisitos generales.

---

### 4. Planificación por sprints y estrategia de implementación

A partir de la especificación general ([`specs/001-mvp-citaya/spec.md`](specs/001-mvp-citaya/spec.md)) y siguiendo el orden de prioridad definido en el análisis MoSCoW ([`especificaciones/04-priorizacion-moscow/moscow-v2.md`](especificaciones/04-priorizacion-moscow/moscow-v2.md)), la implementación se aborda de forma **estrictamente secuencial por sprints** —no se inicia un sprint hasta que el anterior está implementado, probado y fusionado en `main`—:

- **Organización por URLs y prioridad MoSCoW:** cada sprint delimita un subconjunto abarcable organizado por **URLs navegables** según sus dependencias funcionales y el orden **MoSCoW** (`M` obligatorio en el MVP → `S` opcional según tiempo, comenzando por la parte administrativa en cada bloque; `C` queda especificado sin sprints asignados como posible evolución post-MVP), referenciando directamente los requisitos e historias de usuario de `spec.md`, `moscow-v2.md` y los contratos de rutas para evitar duplicidades y mantener una única fuente de la verdad.
- **Diseño visual progresivo:** durante los sprints funcionales se aplica un diseño _responsive Mobile-First_ con tonos neutros, reservando la maquetación visual definitiva (en herramienta tipo Figma o equivalente) para el sprint final.
- **Metodología de desarrollo:** enfoque híbrido que combina **desarrollo manual asistido por IA** (para la arquitectura base, la lógica principal y los patrones de referencia) con **SDD (Spec-Driven Development) supervisado** en módulos repetitivos que sigan patrones ya consolidados, guiando y revisando siempre las decisiones de la IA sin delegar el control del proyecto.
- **Gestión de ramas y seguimiento en Git:** cada sprint se desarrolla en una rama independiente que se fusiona directamente en `main` mediante `git merge --no-ff` para conservar la trazabilidad de cada entrega (sin flujo de _Pull Requests_ al tratarse de un proyecto individual). La rama `main` refleja en todo momento el estado consolidado del último sprint implementado y probado; las ramas del repositorio **no se borran**, permitiendo observar la evolución secuencial del proyecto y acceder en cualquier momento a una rama en proceso que aún no haya sido fusionada en `main`.
- **Planificación secuencial, mapa maestro y alcance de cada sprint:**
    - [`especificaciones/05-sprints/sprints-v2.md`](especificaciones/05-sprints/sprints-v2.md)
