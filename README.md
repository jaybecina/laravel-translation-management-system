# Translation Management Service

A Laravel-based API for managing translations, user authentication, and related resources. This project uses the Service-Repository pattern for clean separation of business logic and data access, and provides API documentation via Swagger.

## Table of Contents

-   [Setup Instructions](#setup-instructions)
-   [Sail Commands](#sail-commands)
-   [Running Tests](#running-tests)
-   [API Documentation (Swagger)](#api-documentation-swagger)
-   [Design Choices](#design-choices)

---

## Setup Instructions

1. **Clone the repository:**
2. **(Optional) Add Sail alias for convenience:**
   Add this to your terminal (e.g., in `~/.zshrc` or `~/.bashrc`) to use `sail` instead of the full path:

```sh
# Add this to your terminal to just use to shorten the "vendor/bin/sail" into just "sail artisan <command>"
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
```

Then reload your shell or run `source ~/.zshrc` (or `source ~/.bashrc`).

```sh
git clone <your-repo-url>
cd translation-mgt-service
```

2. **Copy the example environment file and configure:**

    ```sh
    cp .env.example .env
    # Edit .env as needed (DB, etc.)
    ```

3. **Install dependencies:**

    ```sh
    composer install
    npm install
    ```

4. **Start Sail (if not already running):**

    ```sh
    ./vendor/bin/sail up -d
    # or use the alias if set up:
    sail up -d
    ```

5. **Generate application key:**

    ```sh
    sail artisan key:generate
    ```

6. **Run migrations and seeders:**

    ```sh
    sail artisan migrate --seed
    ```

7. **Build frontend assets (if needed):**
    ```sh
    sail npm run build
    ```

---

## Sail Commands

-   **Run the application:**
    ```sh
    sail up -d
    ```
-   **Run migrations:**
    ```sh
    sail artisan migrate
    ```
-   **Run tests with coverage (min 95%):**
    ```sh
    sail php artisan test --coverage --min=95
    ```
-   **Other artisan commands:**
    ```sh
    sail artisan <command>
    ```

---

## Running Tests

To run the test suite with code coverage (minimum 95% required):

```sh
sail php artisan test --coverage --min=95
```

---

## API Documentation (Swagger)

This project uses [Swagger](https://swagger.io/) (OpenAPI) for API documentation.

### Swagger UI

-   Visit [http://localhost:8081](http://localhost:8081) or [http://localhost:8082](http://localhost:8082) in your browser to view and test your API documentation using Swagger UI.
-   If you see the Petstore example, ensure your OpenAPI file is at `public/docs/openapi.json` and restart the swagger service.
-   To generate docs from code annotations (if using L5-Swagger):
    ```sh
    sail artisan l5-swagger:generate
    ```
-   For more info, see the [L5 Swagger package](https://github.com/DarkaOnLine/L5-Swagger).

### API Endpoints

-   All endpoints are documented in Swagger UI.
-   Example endpoints: - `POST /api/login` — User login - `POST /api/register` — User registration - `GET /api/translations` — List translations - `POST /api/translations` — Create translation - `GET /api/translations/{id}` — Get translation by ID - `PUT /api/translations/{id}` — Update translation - `DELETE /api/translations/{id}` — Delete translation

---

## Design Choices

### Service-Repository Pattern

-   **Repository Layer:** Handles all data access logic (e.g., database queries). This keeps controllers and services decoupled from the data source, making the codebase easier to maintain and test.
-   **Service Layer:** Contains business logic and orchestrates calls to repositories. This allows for reusability and separation of concerns.
-   **Benefits:**
    -   Easier unit testing (mock repositories/services)
    -   Cleaner, more maintainable code
    -   Flexibility to change data sources or business logic independently

---

## Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

---

## License

[MIT](LICENSE)<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

-   **[Vehikl](https://vehikl.com)**
-   **[Tighten Co.](https://tighten.co)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel)**
-   **[DevSquad](https://devsquad.com/hire-laravel-developers)**
-   **[Redberry](https://redberry.international/laravel-development)**
-   **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
