# my-lara-turbo-stack

Production-style **Turborepo** starter: **Laravel 13** GraphQL API (**rebing/graphql-laravel**) + **Vue 3** SPA (**Vite**, **Vue Router** file-based routes, **Apollo Client**, **Vuetify**, **Tailwind CSS v4**), with **AI-assisted development** on the API via **[Laravel Boost](https://github.com/laravel/boost)** and **[Model Context Protocol](https://modelcontextprotocol.io/)** (see below).

Use it as a **GitHub template** (like `my-lara-stack`) to spin up new products: copy domain code from your app, add queries/mutations, and ship.

## What’s included

| Layer | Details |
|--------|---------|
| **Monorepo** | pnpm workspaces + Turborepo (`apps/api`, `apps/frontend`) |
| **API** | GraphQL at `/graphql`, Laravel Sanctum-ready, optional Reverb |
| **SPA** | `vue-router/auto-routes`, Apollo + `@vue/apollo-composable`, NProgress on requests |
| **Demos** | `/` → `/demo/a` (stack overview), `/demo/b` loads `demoPage` via GraphQL |
| **Tests** | PHPUnit feature test for `demoPage`, `.env.testing` for CI-friendly runs |
| **AI / editors** | Laravel Boost + Laravel MCP (dev), `apps/api/AGENTS.md`, `apps/api/.cursor` rules and MCP config |

## Prerequisites

- PHP **8.4+**, Composer, **Node 18+**, **pnpm 8+**
- [Laravel Herd](https://herd.laravel.com/) (recommended) or any PHP host for `apps/api`
- Optional: `mkcert` for local HTTPS on the Vite dev server (see `apps/frontend` scripts)

## Quick start

```bash
cd apps/api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed

cd ../frontend
cp .env.example .env
pnpm install
```

From the **repository root**:

```bash
pnpm install
pnpm dev
```

Link the API in Herd (example): `api.my-lara-turbo-stack.test` → `apps/api/public`, and align `APP_URL`, `FRONTEND_URL`, `CORS_ALLOWED_ORIGINS`, and `SANCTUM_STATEFUL_DOMAINS` in `apps/api/.env` with your SPA origin (`https://localhost:5173` with mkcert, or `http://localhost:5173` without HTTPS).

## GraphQL codegen (optional)

With the API running:

```bash
cd apps/frontend
pnpm graphql-codegen
```

Generates typed helpers into `src/generated/graphql.ts` from `src/features/**/graphql.ts` documents.

## AI-assisted development

The API app (`apps/api`) is set up so coding agents and editors can use Laravel-aware tooling:

- **[Laravel Boost](https://github.com/laravel/boost)** — Dev dependency: curated Laravel context, version-aware documentation search, and app-aware tooling. After changing PHP dependencies, run `php artisan boost:update` from `apps/api` to refresh Boost’s guidance data.
- **Laravel MCP** — Shipped with Boost; exposes MCP tools for compatible clients (e.g. Artisan-aware helpers). See [Model Context Protocol](https://modelcontextprotocol.io/) for background.
- **`apps/api/AGENTS.md`** — Boost-generated guidelines for assistants; keep expectations aligned when you upgrade major stack versions.
- **Cursor** — Optional: `apps/api/.cursor/rules` and `apps/api/.cursor/mcp.json` reference Boost’s MCP server (`boost:mcp`); adjust for your editor if needed.

## Scripts

| Location | Command | Purpose |
|----------|---------|---------|
| Root | `pnpm dev` | Turbo: run dev tasks (see `turbo.json`) |
| Root | `pnpm build` | Build all apps |
| `apps/api` | `php artisan test` | PHPUnit (uses `phpunit.xml` + `.env.testing`) |
| `apps/api` | `php artisan boost:update` | Refresh Laravel Boost after `composer update` in `apps/api` |
| `apps/frontend` | `pnpm type-check` | `vue-tsc` |

## Using as a GitHub template

1. Publish this repo and enable **Template repository** in GitHub settings.
2. **Use this template** → create a new repository (no fork history).
3. Rename `APP_NAME`, Herd site names, and `package.json` / `composer.json` names for your product.
4. Replace demo pages with your first vertical slice (schema + resolver + route + test).

## License

MIT (same as Laravel skeleton components). Adjust for your organization if needed.
