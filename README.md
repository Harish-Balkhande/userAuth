# 👤 User Management System (PHP + MySQL)

A lightweight and secure user management system built with pure PHP and MySQL. It supports basic user registration, login, CRUD operations, CSRF protection, and routing—all without any frameworks.


## 🚀 Features

- ✅ User Registration & Login
- ✅ Password hashing (bcrypt)
- ✅ Session management
- ✅ CSRF protection for forms
- ✅ Basic routing system
- ✅ CRUD (Create, Read, Update, Delete) for users
- ✅ MVC-inspired structure
- ✅ Simple, clean UI with reusable layouts

---
### Requirements
- PHP >= 8.0
- MySQL (or MariaDB)
- Apache/Nginx (XAMPP)
- CodeIgniter 4.x

--- 

## 🛠️ Setup Instructions

### 1. Clone the Repository
git clone https://github.com/Harish-Balkhande/userAuth.git
cd userAuth

### 2. Set Up the Database
CREATE DATABASE user_management;

USE user_management;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

### 3. Configure the App
- copy the env file to .env
- Open .env and update these lines:

database.default.hostname = localhost
database.default.database = user_management
database.default.username = root
database.default.password = your passwored here
database.default.DBDriver = MySQLi

### 4. Serve the App
 - Run Apache and MySQL server using XAMPP control panel.
 - http://localhost/userAuth/public/

