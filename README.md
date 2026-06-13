# Austro Carbon ERP

Austro Carbon ERP is a Laravel-based internal operations system for Austro Carbon Private Limited. This project models the coconut shell activated carbon workflow from raw material receipt through kiln processing, quality testing, grading, granulation, inventory, dispatch, reporting, and master-data administration.

The repository also includes a documentation generator script in `schema.json` that builds the ERP project documentation as a `.docx` file.

## Project Scope

This ERP is designed around the plant workflow described in the project documentation:

- GRN entry for raw shell receipt
- Kiln process logging
- QC and chemist test entry
- Destone grading and output tracking
- Granulation bag-wise production entry
- Inventory and traceability views
- Dispatch planning and CoA-oriented workflow
- Reports and dashboard KPIs
- Master configuration screens

## Current Modules

The application currently exposes these main modules through `routes/web.php`:

- `Login`
- `Dashboard`
- `Process Flow`
- `GRN Entry`
- `Kiln Log`
- `Lab Test`
- `Destone`
- `Granulation`
- `Inventory`
- `Dispatch & CoA`
- `Reports`
- `Master Menu`

## Role Views

The login screen and sidebar currently support role-based access previews for:

- Plant Manager
- Supervisor
- Chemist / QC
- Destone Operator

## Technology Stack

- Laravel
- Blade templates
- Custom CSS in `public/css/erp.css`
- Session-backed workflow data for several modules
- PHP controllers for each operational area

## Project Structure

Key files and directories:

- `routes/web.php`
  Defines login, role switching, and ERP module routes.
- `app/Http/Controllers`
  Contains controllers for auth, dashboard, workflow, GRN, kiln, QC, destone, granulation, inventory, dispatch, reports, and masters.
- `resources/views/auth/login.blade.php`
  Custom branded login page.
- `resources/views/layout/app.blade.php`
  Shared ERP layout and navigation shell.
- `public/css/erp.css`
  Main UI styling for login and module screens.
- `schema.json`
  Node-based script that generates the formal ERP project documentation docx.

## About `schema.json`

Despite the filename, `schema.json` is not plain JSON. It is a JavaScript document generator script using the `docx` package.

It includes:

- project overview
- production flow definition
- user roles
- module documentation
- master data definitions
- reports and KPI coverage
- implementation recommendations

It writes the generated documentation to:

`/mnt/user-data/outputs/Austro_Carbon_ERP_Documentation_v3.docx`

## Local Setup

1. Install PHP dependencies:

```bash
composer install
```

2. Install frontend dependencies:

```bash
npm install
```

3. Create environment file:

```bash
cp .env.example .env
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Start the Laravel server:

```bash
php artisan serve
```

6. If needed, run Vite during development:

```bash
npm run dev
```

## Documentation Generation

If you want to generate the ERP project documentation from `schema.json`, run it with Node:

```bash
node schema.json
```

Make sure the required package is available in your environment:

- `docx`

If the output path needs to be local to this repository, update the `fs.writeFileSync(...)` destination inside `schema.json`.

## Current Application Notes

- Several modules use session storage for in-progress demo data.
- The UI is customized for Austro branding and plant workflow terminology.
- The login page supports role-based background image switching.
- The documentation content in `schema.json` is broader than the currently implemented UI, so some future modules are documented before full implementation.

## Recommended Next Improvements

- Move `schema.json` to a clearer filename such as `generate-docs.js`
- Add database migrations for production data persistence
- Add seeders for roles, grades, kilns, and master records
- Add feature tests for login and module flows
- Add a dedicated `docs/` folder for generated and maintained project documentation

## Company Context

- Company: Austro Carbon Private Limited
- Domain: Coconut shell activated carbon manufacturing
- Focus: Production control, quality assurance, inventory traceability, and dispatch workflow digitization

