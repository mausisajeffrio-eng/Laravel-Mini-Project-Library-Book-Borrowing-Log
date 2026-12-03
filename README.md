# LibraHub – Library Management System

A web-based Library Management System developed using **Laravel and PostgreSQL**. This system helps manage book collections, monitor borrowing transactions, and track returned and overdue books.

## Project Overview

LibraHub is designed to simplify library operations by providing a centralized platform for managing books and borrowing records.

The system allows administrators or library personnel to maintain book records, record book borrowing transactions, process book returns, and monitor the availability of book copies through a dashboard.

## Features

### 1. Dashboard
- View the total number of books.
- Monitor available book copies.
- View currently borrowed books.
- Track overdue books.
- View recent borrowing transactions.
- Quick access to common library operations.

### 2. Books Management
- Add new books.
- View all registered books.
- Edit existing book information.
- Delete book records.
- Manage book titles, authors, ISBNs, categories, and available copies.
- Prevent deletion of books with existing borrowing records.

### 3. Borrowing Management
- Record new book borrowing transactions.
- Select books with available copies.
- Enter borrower names and identification numbers.
- Set borrowing due dates.
- Automatically decrease available copies when a book is borrowed.
- Process book returns.
- Automatically increase available copies when a book is returned.

### 4. Borrowing Status Tracking
- **Borrowed** – The book is currently borrowed and has not passed its due date.
- **Overdue** – The book has not been returned and its due date has passed.
- **Returned** – The book has already been returned.

### 5. Validation and Business Rules
- Required field validation.
- Unique ISBN validation.
- Valid book selection.
- Prevent borrowing when no copies are available.
- Due dates must be later than the current date.
- Prevent returning an already-returned book.
- Maintain borrowing history after a book is returned.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 13 | PHP web application framework |
| PostgreSQL | Relational database management system |
| HTML5 | Web page structure |
| CSS3 | Styling and responsive layout |
| Blade | Laravel templating engine |
| Eloquent ORM | Database interaction and relationships |

## Installation and Setup

### Prerequisites

Make sure the following are installed:

- PHP 8.3 or compatible Laravel-supported version
- Composer
- PostgreSQL
- pgAdmin (optional, for database management)
- Git (optional, for cloning the repository)

### Step 1: Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Navigate to the project directory:

```bash
cd library-log
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure Environment

Copy the example environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 4: Create the Database

Open PostgreSQL or pgAdmin and create a database named:

```sql
CREATE DATABASE library_log;
```

### Step 5: Configure Database Connection

Open the `.env` file and configure your PostgreSQL connection:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_log
DB_USERNAME=postgres
DB_PASSWORD=your_postgresql_password
```

Replace `your_postgresql_password` with your own PostgreSQL password.

### Step 6: Run Database Migrations and Seeders

```bash
php artisan migrate --seed
```

This creates the required database tables and inserts sample book and borrowing records.

### Step 7: Start the Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Database Relationships

The system uses Laravel Eloquent relationships to connect books and borrowing records.

- One book can have multiple borrowing records.
- Each borrowing record belongs to one book.

**Relationship methods:**

```php
// Book.php
public function borrowings()
{
    return $this->hasMany(Borrowing::class);
}
```

```php
// Borrowing.php
public function book()
{
    return $this->belongsTo(Book::class);
}
```

## Project Structure

```text
library-log/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── BookController.php
│   │       └── BorrowingController.php
│   │
│   └── Models/
│       ├── Book.php
│       └── Borrowing.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── css/
│       └── style.css
│
├── resources/
│   └── views/
│       ├── books/
│       ├── borrowings/
│       ├── layouts/
│       └── dashboard.blade.php
│
├── routes/
│   └── web.php
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Developer

**Project Name:** LibraHub – Library Management System

**Project Type:** Web-Based Application

**Framework:** Laravel

**Database:** PostgreSQL

**Purpose:** Academic Project

---

*LibraHub – Making Library Management Easier and More Organized.*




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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
