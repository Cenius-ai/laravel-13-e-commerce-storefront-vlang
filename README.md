# Laravel 13 E-Commerce Storefront — production-ready V e-commerce storefront starter

If you want a self-hosted e-commerce storefront without the vendor lock-in, **Laravel 13 E-Commerce Storefront** is ready to run. Built with V and Apache-2.0-licensed, Laravel 13 E-Commerce Storefront ships complete — one clone, one install command. Build a production-quality e-commerce storefront using Laravel 13, Blade server-rendered views, PostgreSQL (with SQLite fallback). [Open Laravel 13 E-Commerce Storefront on cenius.ai](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang) to customise it without touching a line of Laravel 13 E-Commerce Storefront code.


[![License: Apache 2.0](https://img.shields.io/badge/License-Apache%202.0-blue.svg)](LICENSE) ![Stack](https://img.shields.io/badge/Stack-V-3b82f6) [![Built with cenius.ai](https://img.shields.io/badge/Built%20with-cenius.ai-8b5cf6)](https://cenius.ai)

[![Open in cenius.ai](https://img.shields.io/badge/▶%20Open%20%26%20edit%20in-cenius.ai-8b5cf6?style=for-the-badge)](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang)

> **▶ [Open & edit in cenius.ai](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang)** — one click to an editable workspace: describe changes in plain English, get an instant preview, one-click deploy and host. Modifications made on the platform come with full rebrand & relicense rights.

_Local clone? See [Quick start](#quick-start) below. cenius.ai is the zero-setup path._

## Demo

![Laravel 13 E-Commerce Storefront demo — e-commerce storefront built with V](.github/media/hero.gif)

📽 **[Watch the walkthrough](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang)** — plays on cenius.ai · [MP4 file](.github/media/demo.mp4)

## Screenshots

<img src=".github/media/shot-1.png" width="32%" alt="Laravel 13 E-Commerce Storefront e-commerce storefront screenshot 1"/> <img src=".github/media/shot-2.png" width="32%" alt="Laravel 13 E-Commerce Storefront e-commerce storefront screenshot 2"/> <img src=".github/media/shot-3.png" width="32%" alt="Laravel 13 E-Commerce Storefront e-commerce storefront screenshot 3"/>

## Quick start

See [`INSTALL.md`](INSTALL.md) for full setup and usage instructions.

## Architecture

V project, delivered as a complete runnable codebase (9,172 files). Top-level layout: `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`. Installation walkthrough: [`INSTALL.md`](INSTALL.md).

## Usage guide

After installation, start the application with `npm run dev` (or `php artisan serve`) and visit http://localhost:8000.

#### Storefront (Public)

- **Homepage** – `/` – Featured products and categories.
- **Product Listing** – `/products` – Browse all products; filter by category.
- **Product Detail** – `/products/{id}` – View product details, add to cart.
- **Search** – `/search?q=...` – Search products by name or description.
- **Cart** – `/cart` – View and update cart items.
- **Checkout** – `/checkout` – Enter shipping/billing info and place order. Requires authentication.
- **Orders** – `/orders` – View order history for authenticated users.

#### Admin Panel

Visit `/admin`. Login with the seeded credentials: `admin@example.com` / `password`. Admin pages include:

- **Dashboard** – `/admin`
- **Products Management** – `/admin/products` – Create, edit, delete products.
- **Categories Management** – `/admin/categories` – Manage product categories.
- **Orders Management** – `/admin/orders` – View and update order statuses.

#### Example cURL Requests

- Browse products:
  ```sh
  curl -s http://localhost:8000/products
  ```
- Search for "phone":
  ```sh
  curl -s "http://localhost:8000/search?q=phone"
  ```
- Access admin (after login):
  ```sh
  curl -s http://localhost:8000/admin
  ```

_Full guide: [`USAGE.md`](USAGE.md)_

## FAQ

### How do I get Laravel 13 E-Commerce Storefront running locally?

`git clone` + `./install.sh` gets you a running instance — the install script provisions dependencies and demo data. Full steps live in [`INSTALL.md`](INSTALL.md); nothing external is needed to try it.

### Is Laravel 13 E-Commerce Storefront editable without a developer?

[cenius.ai](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang) handles the implementation. Tell it what you want in everyday words, pick up the updated build. No coding needed.

### Can I rebrand or white-label Laravel 13 E-Commerce Storefront?

Yes. You can edit the source directly under the MIT license, or [remix it on cenius.ai](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang) — the platform route grants full rebrand and relicense rights over your derivative.

### What powers Laravel 13 E-Commerce Storefront under the hood?

Laravel 13 E-Commerce Storefront is a V application — and this repository holds the complete, runnable source, not a stripped-down sample.

### Does the Laravel 13 E-Commerce Storefront license allow commercial use?

The code is under the Apache-2.0 license, which allows commercial use without restriction. You can build, sell, and deploy it freely. Full text: [LICENSE](LICENSE).

## License & rebranding

Released under the [Apache License 2.0](LICENSE) (© 2026 Cenius AI) — free for personal and commercial use. The Cenius name/logo are trademarks (see NOTICE).

**Need a customized version?** [Remix this app on cenius.ai](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang) — modifications made on the platform come with **full rebrand & relicense rights** over your derivative.

## Built with cenius.ai

This entire application — code, design, seeded demo data — was generated on **[cenius.ai](https://cenius.ai)** from a plain-English description.

- 🚀 [Build your own app on cenius.ai](https://cenius.ai)
- 🎛️ [Remix Laravel 13 E-Commerce Storefront on the marketplace](https://cenius.ai/marketplace/p/laravel-13-e-commerce-storefront?ref=gh&utm_campaign=laravel-13-e-commerce-storefront-vlang) — open it in a workspace, prompt for changes, and ship your own version.

More open-source apps: [the Cenius-ai catalog](https://github.com/Cenius-ai) · [showcase index](https://github.com/Cenius-ai/showcase)
