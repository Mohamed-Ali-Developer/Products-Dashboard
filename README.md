# Products Dashboard

A native PHP admin dashboard for viewing product records stored in a MySQL database.

This project demonstrates core backend development concepts using native PHP, including session-based authentication, server-side input validation, database connectivity, and environment-based configuration.

## Features

### Admin Authentication
- Admin login interface.
- Session-based authentication.
- Protected dashboard access.
- Logout functionality.

### Product Dashboard
- Retrieve product records from MySQL.
- Display products in an HTML table.
- Show product details, including name, description, and price.
- Display the total number of products.

### Input Validation
- Reusable validation helper functions.
- Username validation.
- Email format validation.
- Phone number validation.
- Password length validation.

### Database Integration
- MySQL database integration using PHP MySQLi.
- Centralized database connection.
- Database credentials loaded from environment configuration.
- Relational tables for administrators and products.

## Technical Implementation

The project uses a simple PHP application structure with separate files responsible for different application concerns:

- **Authentication:** Processes admin login requests and manages authenticated sessions.
- **Validation:** Provides reusable functions for validating user input.
- **Database Connection:** Centralizes MySQL connection configuration.
- **Dashboard:** Retrieves and displays product records.
- **Session Management:** Protects dashboard access and handles logout.

## Database Design

The application uses MySQL with two main tables:

| Table | Description |
|---|---|
| `adminuser` | Stores administrator account information. |
| `products` | Stores product names, descriptions, and prices. |

The database schema is available in `DB.sql`.

## Project Structure

```text
Products-Dashboard/
│
├── DB.sql
├── connection.php
├── dashboard.php
├── dashboard.css
├── loginform.php
├── loginpage.php
├── logout.php
├── style.css
├── Validation.php
├── .gitignore
└── README.md
```

### Main Files

| File | Responsibility |
|---|---|
| `DB.sql` | Creates the database tables and inserts sample admin data. |
| `connection.php` | Loads database configuration and establishes the MySQL connection. |
| `loginform.php` | Displays the admin login form. |
| `loginpage.php` | Processes login requests and authentication. |
| `Validation.php` | Contains reusable input validation functions. |
| `dashboard.php` | Retrieves and displays product records. |
| `logout.php` | Clears the session and logs out the admin. |
| `dashboard.css` | Styles the dashboard interface. |
| `style.css` | Styles the login interface. |

## Technologies Used

- **Backend:** PHP (Native PHP)
- **Database:** MySQL
- **Database Connectivity:** MySQLi
- **Frontend:** HTML5, CSS3
- **Authentication:** PHP Sessions
- **Development Tools:** Git, GitHub

## Installation & Setup

### Prerequisites

- PHP
- MySQL
- Git
- A local development environment such as XAMPP, WAMP, or Laragon

### 1. Clone the Repository

```bash
git clone https://github.com/Mohamed-Ali-Developer/Products-Dashboard.git
cd Products-Dashboard
```

### 2. Create the Database

Import the `DB.sql` file into your MySQL server.

The SQL script uses the following database name:

```sql
Products_Native_PHP
```

### 3. Configure Environment Variables

Create a `.env` file in the project root:

```env
DB_HOST=localhost
DB_USER=your_username
DB_PASS=your_password
DB_NAME=Products_Native_PHP
```

Update the values according to your local MySQL configuration.

### 4. Start the Development Server

Run the following command from the project root:

```bash
php -S localhost:8000
```

### 5. Open the Application

Navigate to:

```text
http://localhost:8000/loginform.php
```

## Concepts Demonstrated

- Native PHP Development
- PHP Sessions and Authentication
- Server-Side Input Validation
- MySQL Database Integration
- PHP MySQLi
- Environment-Based Configuration
- Separation of Concerns
- Reusable PHP Functions
- Dynamic HTML Rendering
- Git & GitHub

## Future Improvements

- Use prepared statements to prevent SQL injection.
- Implement password hashing with `password_hash()` and `password_verify()`.
- Improve session security and session ID handling.
- Add CSRF protection.
- Add product creation, editing, and deletion.
- Improve error handling and database connection management.

## License

This project is developed for learning and demonstration purposes.
