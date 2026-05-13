<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Blog API

This project is a **License Management API** built with Laravel 12. It provides RESTful endpoints for managing products and licenses using requests and resources to follow clean architecture principles.

## Features

* CRUD operations for:

  * Products
  * Licences

## Installation

1. **Clone the repository:**

```bash
git clone https://github.com/ibrahimsendev//license-management-api.git
cd license-management-api
```

2. **Install dependencies:**

```bash
composer install
```

3. **Set up environment file:**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure your database in the `.env` file and run migrations:**

```bash
php artisan migrate
```

5. **Run the application:**

```bash
php artisan serve
```

## API Endpoints

| Method | Endpoint                         | Description                |
| ------ | -------------------------------- | -------------------------- |
| GET   | `/api/users`                      | List all users        |
| GET   | `/api/users/{user}/licenses`      | List a user's all licenses    |
| GET   | `/api/products`                   | List all products  |
