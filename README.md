# Registration & User Management System

A PHP-based web application for user registration, login, and admin management built with XAMPP.

---

## Tech Stack

- **Backend:** PHP 8.2
- **Database:** MySQL (via PDO)
- **Server:** Apache (XAMPP)
- **Frontend:** HTML, CSS
- **Session Management:** PHP Sessions

---

## Project Structure

```
registration/
│   adminDash.php       # Admin dashboard — manage all users
│   login.php           # Login page
│   logout.php          # Destroys session and redirects to login
│   signup.php          # User registration page
│   userDash.php        # Regular user dashboard
│
├───CRUD/
│       deleteUser.php  # Deletes a user by ID (admin only)
│       UpdateUser.php  # Updates user details (admin only)
│
├───includes/
│       dbh.inc.php     # PDO database connection
│       login.inc.php   # Login form handler
│       signup.inc.php  # Signup form handler
│
└───OBJECTS/
        account_circle_50dp_E3E3E3.png
        download.jpg
        facebook.png
        google.png
```

---

## Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed with Apache and MySQL running

### Installation

1. Clone or download this project into your XAMPP `htdocs` folder:
   ```
   C:\xampp\htdocs\registration\
   ```

2. Open **phpMyAdmin** at `http://localhost/phpmyadmin` and create a database (e.g., `registration_db`)

3. Update your database credentials in `includes/dbh.inc.php`:
   ```php
   $host = "localhost";
   $dbname = "registration_db";
   $username = "root";
   $password = "";
   ```

4. Create the users table in your database:
   ```sql
   CREATE TABLE meta_users (
       Id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       role ENUM('user', 'admin') DEFAULT 'user'
   );
   ```

5. Start Apache and MySQL in the XAMPP Control Panel

6. Visit the app in your browser:
   ```
   http://localhost/registration/login.php
   ```
   > If you're using port 8000: `http://localhost:8000/registration/login.php`

---

## Pages & URLs

| Page | URL |
|------|-----|
| Login | `/registration/login.php` |
| Sign Up | `/registration/signup.php` |
| User Dashboard | `/registration/userDash.php` |
| Admin Dashboard | `/registration/adminDash.php` |
| Delete User | `/registration/CRUD/deleteUser.php?id={id}` |
| Update User | `/registration/CRUD/UpdateUser.php?id={id}` |

---

## Roles & Access

| Role | Access |
|------|--------|
| `user` | Can view their own dashboard |
| `admin` | Can view, update, and delete all users |

> Admins **cannot delete their own account** — this is protected in `deleteUser.php`.

---

## Security Notes

- Passwords should be hashed using `password_hash()` on signup and verified with `password_verify()` on login
- All database queries use **PDO prepared statements** to prevent SQL injection
- Role-based access is enforced via `$_SESSION["role"]` checks at the top of protected pages

---

## License

This project is for educational purposes.

﻿

