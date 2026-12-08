# Laravel Store API

A RESTful API built with **Laravel** for browsing and managing stores and products.

## Features

- **Authentication:** User registration, login, logout, and profile management using Laravel Sanctum.
- **Stores:** Browse, search, create, update, and delete stores.
- **Products:** Browse products by store, search, view details, and manage products.
- **Shopping Cart:** Add products, view cart items, and remove items.
- **Favorites:** Add, remove, and view favorite products.
- **Roles:** Supports admin and regular user functionality.

## Technologies

- PHP
- Laravel
- MySQL
- Laravel Sanctum

## Installation

1. Clone the repository.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Configure your database credentials.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate`.
7. Start the development server:

```bash
php artisan serve
```