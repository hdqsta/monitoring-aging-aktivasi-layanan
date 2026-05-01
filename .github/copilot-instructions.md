# Copilot instructions for this repository

This file helps future Copilot/assistant sessions understand how to build, test, and navigate this Laravel 12 project.

## Quick commands
- Setup (first time):
  - composer install
  - copy .env.example to .env and adjust DB settings
  - php artisan key:generate
  - php artisan migrate
  - php artisan db:seed
  - npm install
  - npm run build
- Development (local):
  - php artisan serve
  - npm run dev
  - Or use: composer run-script dev (runs concurrently: serve, queue, logs, vite)
- Build assets: npm run build

### Tests
- Run full test suite: php artisan test
- PHPUnit directly: ./vendor/bin/phpunit
- Run a single test class: php artisan test --filter "Tests\\Feature\\MyFeatureTest" 
- Run a single test method: php artisan test --filter "MyFeatureTest::test_example"
- Or with phpunit: ./vendor/bin/phpunit --filter "MyFeatureTest::test_example" tests/Feature/MyFeatureTest.php

### Lint / Formatting
- PHP code style: ./vendor/bin/pint
  - (laravel/pint is provided in require-dev)
- Frontend build: Vite (npm run dev / npm run build)

## High-level architecture (big picture)
- Backend: Laravel 12 (MVC) with Breeze for auth; controllers in app/Http/Controllers, models in app/Models.
- Frontend: Blade templates + Tailwind CSS + Alpine.js. Assets built via Vite.
- Data import: Excel files parsed via maatwebsite/excel (app/Imports/).
- Aging logic: computed on the model/request (TODAY - CREATEDON); not stored as a static DB column.
- RBAC: RoleMiddleware + ProyekPolicy for geographic isolation (KPNODE). FormRequest classes implement Workflow Lock (e.g., UpdateProgressRequest).
- Persistence: MySQL in production; tests run using sqlite in-memory (see phpunit.xml).

## Key repo-specific conventions and patterns
- Excel import mapping: core columns map to explicit DB fields; all extra/unknown columns are stored in Project.details (JSON). Use $project->details (casted array) — do NOT json_decode manually.
- Aging is calculated at read time (Project model logic). Treat aging as derived data.
- Kendala PA (project constraint) is semantically required: the UI and backend enforce a Workflow Lock—NULL is blocked. Use enumerated values; "Tidak Ada Kendala" is different from NULL.
- Route Model Binding is used widely. Controller FormRequest classes assume bound model instances (e.g., $this->route('proyek')).
- Authorization vs validation separation:
  - ProyekPolicy: who can access which project (KPNODE isolation) → returns 403 when unauthorized.
  - FormRequest: whether submitted data is valid for the operation (Workflow Lock) → returns 422 when invalid.
- Tests: phpunit.xml config points DB_CONNECTION to sqlite and DB_DATABASE to :memory: so running tests does not require a local MySQL setup.
- Local dev environment frequently uses Laragon; check .env for local settings.

## Important files to consult (high value)
- README.md — general setup and commands
- CLAUDE.md / SYSTEM_PROMPT_MONITORING_AGING_v2.md — architecture, workflows, and domain rules (Kendala PA, Workflow Lock, mapping)
- composer.json & package.json — scripts and build tasks
- phpunit.xml — test runtime configuration (sqlite in-memory)
- app/Imports/ProjectsImport.php — Excel mapping logic
- app/Models/Project.php — aging and details handling
- app/Policies/ProyekPolicy.php and app/Http/Requests/UpdateProgressRequest.php — RBAC and workflow lock examples

## AI assistant notes
- CLAUDE.md contains project-specific rules and must be consulted (enumerations, workflow lock semantics, and domain constraints). Incorporate those rules when suggesting code or tests.


---

If you'd like, add MCP server configuration (e.g., Playwright for end-to-end UI tests). Would you like me to add an example MCP server config for this web project?