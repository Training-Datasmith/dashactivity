# Architecture: dashactivity

## Purpose

A PrestaShop native module providing the "Activity" dashboard widget — a summary panel showing recent store activity metrics (new orders, registrations, visits, etc.) in the Back Office dashboard.

## Directory Structure

```
dashactivity.php                 — Module entry point: hook registration, data retrieval, widget rendering
views/
  templates/hook/                — Smarty templates for the dashboard widget
  js/                            — Frontend JavaScript for chart rendering
translations/                    — Module translation strings
upgrade/
  upgrade-2.1.0.php              — Configuration migration for version 2.1.0
tests/phpstan/                   — PHPStan static analysis configuration
```

## Key Design Decisions

- **Dashboard widget** — hooks into `displayAdminHomeStatistics` and related Back Office hooks to inject the activity chart.
- **Chart colours** — configurable via `$colors` property (default: blue/orange/green) for rendering the activity visualisation.
- **PrestaShop stats API** — queries PrestaShop's built-in statistics tables; no custom data storage.

## Extension Points

- Override chart colours via the module's configuration page.
- Extend the displayed metrics by overriding hook methods in a custom module.
