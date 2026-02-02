# Library Management System (PHP + MySQL)

A secure, role-based library book management web application built using PHP, MySQL, HTML, CSS, and JavaScript.  
This project includes **admin** and **user** roles, login/signup system with CSRF protection, input validation, and secure coding practices.

**Academic Year:** 2026  
**Purpose:** Academic submission 
**Server:** XAMPP (Localhost)  
**Author:** Dilasha  
**Location:** Kathmandu, Nepal

---

## Project Objective

The main goals of this project are to:

- Allow users to browse and search books
- Provide admin users with full CRUD access to books, authors, and categories
- Implement a secure authentication system (login + signup)
- Protect against common web vulnerabilities (SQL injection, CSRF, session hijacking)
- Demonstrate role-based access control (admin vs regular user)

---

## High-Level System Flow

1. User opens the website (`index.php` or `login.php`)
2. Unauthenticated users can only view books and search
3. Users register via `signup.php` (with regex password validation + CSRF)
4. Users log in via `login.php` (with CSRF protection)
5. Logged-in admins can:
   - Add/edit/delete books, authors, categories
   - See username and Logout link in header
6. Regular users see read-only views
7. All admin actions are protected with `requireAdmin()`
8. Logout clears session and redirects to login

---

## Project Folder Structure
library/
│
├── config/
│   └── db.php
│
├── includes/
│   ├── init.php
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── public/
│   ├── index.php
│   ├── search.php
│   ├── add.php
│   ├── edit.php
│   ├── delete.php
│   ├── authors.php
│   ├── categories.php
│   ├── login.php
│   ├── signup.php
│   ├── logout.php
│   └── autocomplete.php
│
├── assets/
│   └── css/
│       └── style.css
│
├── database.sql
└── README.md

---

## Features Implemented

- Role-based access control (admin vs user)
- Secure login & signup with password hashing (`password_hash` + `password_verify`)
- CSRF protection on all forms (login, signup, add/edit)
- Strong password validation on signup using regex  
  (min 8 chars, at least 1 uppercase, 1 lowercase, 1 digit)
- Username validation (alphanumeric + underscore, 3–50 chars)
- Prepared statements everywhere (prevents SQL injection)
- Session regeneration after login
- Generic error messages on failed login
- AJAX autocomplete for book search
- Responsive design using CSS (tables, buttons, forms)

---

## Installation & Setup (XAMPP)

### 1. Move Project
Copy the entire `library` folder into your XAMPP `htdocs` directory:

### 2. Create Database
1. Open phpMyAdmin[](http://localhost/phpmyadmin)
2. Create new database named `library_db`
3. Go to SQL tab → paste and execute the content of `database.sql`

### 3. Start Servers
Start **Apache** and **MySQL** in XAMPP Control Panel

### 4. Access the Website
Open browser and go to:

- Home: http://localhost/library/public/index.php  
- Login: http://localhost/library/public/login.php  
- Signup: http://localhost/library/public/signup.php

---

## Default Test Credentials

(If you inserted the sample users in database.sql)

| Role   | Username | Password    |
|--------|----------|-------------|
| Admin  | admin    | password  |
| User   | user1    | password  |

**Note:** Passwords are hashed in the database. Never use these in production.

---

## Security Features Implemented

- Passwords hashed with bcrypt (`password_hash`)
- CSRF tokens on all POST forms
- Prepared statements / parameterized queries
- Input validation & sanitization (trim, htmlspecialchars)
- Session regeneration after login
- Role-based page protection (`requireAdmin()`, `requireLogin()`)
- Generic login error messages (no user enumeration)

---

## Known Limitations

- No password recovery / email verification
- No rate limiting on login attempts
- No HTTPS enforcement (localhost only)
- Basic UI (focused on functionality & security)
- No order history or user profile page
- Designed for academic evaluation & viva demonstration

---

**© 2026 – Library Management System**  
Dilasha  
Kathmandu, Nepal