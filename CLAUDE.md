# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# Install dependencies (also clears cache, installs assets, importmap)
composer install

# Start dev server
symfony server:start -d

# Run all tests
./bin/phpunit

# Run a single test file or filter by method name
./bin/phpunit tests/path/to/SomeTest.php
./bin/phpunit --filter testMethodName

# Database setup
./bin/console doctrine:database:create
./bin/console doctrine:migrations:migrate

# Generate a new migration after changing entities
./bin/console make:migration

# Create a user (email, password, optional roles)
./bin/console app:add-user user@example.com password --role ROLE_ADMIN

# Clear cache
./bin/console cache:clear
```

## Docker

Docker is not used in this project. The application is designed to run locally with a MariaDB database. Use the above commands to set up and run the app on your machine.

## Architecture

**Symfony 7.4 LTS** template focused on user authentication. No build step — frontend uses Symfony Asset Mapper (no Node.js required). UI is in French (`lang="fr"`), targeted at BTS SIO coursework.

### Authentication

Form-based login configured in `config/packages/security.yaml`. The firewall uses `form_login` with CSRF protection. Routes: `POST /login` → `app_login`, `GET /logout` → `app_logout` (firewall-handled). `SecurityController` handles the login form render and error retrieval.

Access control: `/login` is public, `/` requires `ROLE_USER`.

### Controllers

- `SecurityController` — login form render + logout stub
- `HomeController` — `GET /` (dashboard, requires auth); shows authenticated user's email and roles
- `DemoController` — `GET /demo` (educational page demonstrating Asset Mapper and Stimulus)

Routes are defined via PHP 8 `#[Route(...)]` attributes; `config/routes.yaml` auto-discovers all controllers in `src/Controller/`.

### User entity (`src/Entity/User.php`)

Implements `UserInterface` and `PasswordAuthenticatedUserInterface`. Identified by `email` (unique). `roles` is a JSON array defaulting to `[ROLE_USER]`. Password serialization uses CRC32C hashing (Symfony 7.3+ requirement).

`UserRepository` implements `PasswordUpgraderInterface` for automatic password rehashing on login.

### AddUserCommand (`src/Command/AddUserCommand.php`)

CLI command `app:add-user` — validates email format and minimum password length (6 chars), supports multiple `--role` flags. This is the only way to create users (no registration form).

### Frontend (Asset Mapper + Stimulus)

Assets live in `assets/`. Entry point is `assets/app.js`, which imports `bootstrap.js` (Stimulus initializer) and CSS. Templates call `{{ importmap('app') }}` to inject the ES module import map — no build step, no npm.

Stimulus controllers are placed in `assets/controllers/*_controller.js` and auto-discovered by name (e.g., `counter_controller.js` → `data-controller="counter"`). Bootstrap 5, Stimulus, and Turbo are loaded via importmap.

### Database

PostgreSQL via Doctrine ORM. Migrations live in `migrations/`. The single migration (`Version20250908125237`) creates the `user` table and `messenger_messages` table (for Symfony Messenger).

Messenger is configured with a Doctrine transport for async message handling.

In the test environment, Doctrine automatically appends `_test` to the database name (configured in `config/packages/doctrine.yaml`).

### Environment files

- `.env` — base (APP_SECRET empty, DATABASE_URL to PostgreSQL)
- `.env.dev` — dev overrides (APP_SECRET set)
- `.env.test` — test overrides (forces `APP_ENV=test`, reduces bcrypt cost for speed)
