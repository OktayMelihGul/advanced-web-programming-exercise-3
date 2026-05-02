# Project Management System

This is a Laravel-based project management application developed for an academic assignment. It features a complete project and team management system, multi-language support (English, Turkish, Polish), and a modern Tailwind CSS user interface.

## Requirements
- **PHP** >= 8.1
- **Composer** (Dependency Manager for PHP)
- **Node.js & NPM** (For frontend assets)
- **MySQL** Server (e.g., Laragon, XAMPP, or MAMP)

## Setup Instructions

Follow these step-by-step instructions to get the project running locally.

### 1. Install Dependencies
Open your terminal/command prompt in the root of the project directory and run:
```bash
composer install
npm install
npm run build
```

### 2. Environment Configuration
Create the environment configuration file by copying the example file:
```bash
copy .env.example .env
```
*(On Mac/Linux, use `cp .env.example .env`)*

Generate the application key:
```bash
php artisan key:generate
```

### 3. Database Setup
This project requires a MySQL database. A pre-configured database dump (`projects_db.sql`) is provided in the root directory.

1. Open your database management tool (e.g., phpMyAdmin, HeidiSQL, DBeaver, or MySQL CLI).
2. Create a new empty database. Let's name it `projects_db`.
3. **Import** the `projects_db.sql` file into the newly created `projects_db` database. This file contains the necessary tables structure and sample data.
4. Open the `.env` file in the root of the project and update your database credentials to match your local setup:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projects_db
DB_USERNAME=root
DB_PASSWORD=
```
*(Change `DB_USERNAME` and `DB_PASSWORD` if your local MySQL requires a specific user/password).*

### 4. Running the Application
Start the Laravel development server by running:
```bash
php artisan serve
```
Once the server is running, open your web browser and navigate to:
**http://localhost:8000**

You can register a new account or log in with an existing one. Have fun exploring the project management system!

## Features

- **Project Management**: Create, edit, and manage multiple projects.
- **Team Assignment**: Assign team members to specific projects with different roles.
- **Multi-language Support**: Easily switch the interface between English, Turkish, and Polish.
- **Modern UI**: Clean and responsive design built with Tailwind CSS.
