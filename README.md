# Products Dashboard

## Project Overview

Admin Dashboard is a PHP-based web application designed for managing products through a secure administrative interface.

The system provides a login and authentication workflow, session-based access control, input validation, and a dashboard for displaying product records retrieved from a MySQL database.

---

## Backend Architecture

### PHP Application Structure

* Organized using a simple PHP-based application structure.
* Separation between authentication, validation, database connection, and dashboard logic.
* Reusable validation helper functions.
* Maintainable and easy-to-understand project structure.

### Database Connection

* Centralized database connection handling.
* MySQL database integration.
* Database credentials loaded through environment variables.
* Flexible configuration for different environments.

---

## Authentication & Authorization

### Session Authentication

Used to protect the Admin Dashboard.

* Secure login system for administrators.
* Username, email, phone, and password validation.
* PHP session management.
* Protected dashboard access.
* Session-based logout functionality.

### Access Control

* Authentication checks before accessing the dashboard.
* Unauthorized users are prevented from accessing protected pages.
* Session is used to maintain authenticated user state.

---

## Input Validation

### Validation System

Dedicated validation helper functions are used to validate user input.

Validation includes:

* Username validation.
* Email validation.
* Phone number validation.
* Password validation.

Benefits:

* Cleaner authentication logic.
* Centralized validation rules.
* Improved input security.
* Better code organization.

---

## Database Design

### Relational Database

The application uses MySQL as its database system.

Main data includes:

* Admin Users
* Products

### Database Connection

Database configuration is loaded from environment variables.

Example configuration:

```env
DB_HOST=localhost
DB_USER=your_username
DB_PASS=your_password
DB_NAME=your_database
```

This keeps database configuration separate from the application source code.

---

## Product Management

### Product Dashboard

The administrative dashboard provides an interface for viewing product records.

Features include:

* Display product records.
* Retrieve product data from MySQL.
* Display records in an HTML table.
* Responsive dashboard layout.

---

## Session Management

PHP sessions are used to maintain authentication state.

Responsibilities:

* Store authenticated user session.
* Protect dashboard pages.
* Verify user authentication.
* Handle user logout.
* Prevent unauthorized dashboard access.

---

## File Structure

```text
Admin-Dashboard/
│
├── connection.php
├── dashboard.php
├── loginform.php
├── loginpage.php
├── Validation.php
├── .env
├── .gitignore
└── README.md
```

### Main Files

* `connection.php` — Handles the MySQL database connection.
* `dashboard.php` — Main administrative dashboard.
* `loginform.php` — Login page interface.
* `loginpage.php` — Processes login requests and authentication.
* `Validation.php` — Contains input validation helper functions.
* `.env` — Stores local database configuration.
* `.gitignore` — Prevents sensitive files from being committed.

---

## Security Practices

### Authentication Security

* Session-based authentication.
* Protected dashboard access.
* Secure logout handling.

### Input Validation

* Server-side input validation.
* Username validation.
* Email validation.
* Phone validation.
* Password validation.

### Environment Configuration

* Database credentials stored in `.env`.
* `.env` excluded from version control.
* Sensitive configuration kept outside the source code.

---

## Skills Demonstrated

* PHP Development
* MySQL Database Management
* Session-Based Authentication
* User Authentication
* Input Validation
* Database Connectivity
* Environment Configuration
* CRUD-Oriented Database Operations
* HTML Table Rendering
* Server-Side Validation
* Basic Web Application Security
* PHP Sessions
* Git & GitHub

---

## Installation Guide

### Prerequisites

* PHP 7.4 or later
* MySQL
* Git
* Local server environment such as XAMPP, WAMP, Laragon, or PHP Built-in Server

### Clone Repository

```bash
git clone https://github.com/Mohamed-Ali-Developer/Products-Dashboard.git
cd Admin-Dashboard
```

### Environment Configuration

Create a `.env` file in the project root.

Add your local database configuration:

```env
DB_HOST=localhost
DB_USER=your_username
DB_PASS=your_password
DB_NAME=your_database
```

Update the values according to your MySQL configuration.

### Configure Git Ignore

Create a `.gitignore` file if it does not already exist.

Add:

```gitignore
.env
```

This prevents your database credentials from being uploaded to GitHub.

### Create Database

Create the required MySQL database:

```sql
CREATE DATABASE admin_dashboard;
```

Then create the required tables for:

* Admin Users
* Products

Make sure the database name matches the `DB_NAME` value in your `.env` file.

### Start MySQL

Make sure the MySQL server is running.

If you are using XAMPP, WAMP, or Laragon, start the MySQL service from the control panel.

### Start Development Server

Run the PHP built-in development server from the project directory:

```bash
php -S localhost:8000
```

### Run the Application

Open your browser and navigate to:

```text
http://localhost:8000/loginform.php
```

The login page should now be available.

After successful authentication, you can access the Admin Dashboard.

---

## Software Engineering Practices

* Separation of Concerns
* Centralized Validation
* Session-Based Access Control
* Environment-Based Configuration
* Reusable Validation Functions
* Secure Configuration Management
* Organized File Structure
* Maintainable Code Organization

---

## Technologies Used

### Backend

* PHP 7.4+
* MySQL

### Authentication

* PHP Sessions
* Session-Based Authentication

### Database

* MySQL
* PHP Database Connectivity

### Frontend

* HTML5
* CSS3

### Development Concepts

* Authentication & Authorization
* Session Management
* Input Validation
* Database Integration
* Environment Variables
* Server-Side Validation
* Web Application Security
* Git & GitHub
