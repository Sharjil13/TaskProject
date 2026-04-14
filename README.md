# TaskProject (Laravel) — Tasks 1–4

This project contains 4 tasks implemented as Laravel API endpoints (see `routes/api.php`).

## Requirements

- PHP + Composer
- A database (MySQL recommended) configured in `.env`

## Project setup (start instructions)

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Default base URL:
- `http://127.0.0.1:8000`

All routes below are prefixed with `/api` (because they are in `routes/api.php`).

## API endpoints (Tasks 1–4)

### Task 1 — Products REST API

Routes:
- **GET** `/api/products` — list products (**paginated**, 10 per page)
- **POST** `/api/products` — create product
- **DELETE** `/api/products/{id}` — delete product

Important note:
- Current implementation uses **`title`** and **`description`** fields (migration/model). The original requirement mentions `name/price/description`, but `name` and `price` are **not** in the current schema.

Create product:

```bash
curl -X POST "http://127.0.0.1:8000/api/products" ^
  -H "Content-Type: application/json" ^
  -d "{\"title\":\"Sample product\",\"description\":\"Sample description\"}"
```

List products:

```bash
curl "http://127.0.0.1:8000/api/products"
```

Delete product:

```bash
curl -X DELETE "http://127.0.0.1:8000/api/products/1"
```

### Task 2 — Consume external API (JSONPlaceholder posts)

Route:
- **GET** `/api/task2`

Behavior:
- Fetches **first 10 posts** from JSONPlaceholder and returns only **`id`, `title`, `body`**

Bonus: search by title:
- Query param: **`search`** (case-insensitive)
- Example: `/api/task2?search=qui`

```bash
curl "http://127.0.0.1:8000/api/task2"
curl "http://127.0.0.1:8000/api/task2?search=qui"
```

### Task 3 — Web scraping (quotes.toscrape.com)

Route:
- **GET** `/api/task3`

Behavior:
- Scrapes `http://quotes.toscrape.com/`
- Returns an array of `{ "text": "...", "author": "..." }`

Bonus: scrape multiple pages:
- Query param: **`search`** = number of pages (integer)
- Example: `/api/task3?search=3` scrapes pages 1..3

```bash
curl "http://127.0.0.1:8000/api/task3"
curl "http://127.0.0.1:8000/api/task3?search=3"
```

### Task 4 — HTTP request with custom headers (+ retry)

Route:
- **GET** `/api/task4`

Behavior:
- Sends request with custom headers (`User-Agent`, `Accept`)
- Includes retry logic (3 retries with 1000ms delay)
- Returns:
  - `status` (HTTP status code)
  - `data` (API response JSON)

```bash
curl "http://127.0.0.1:8000/api/task4"
```

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
