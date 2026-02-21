# Signature-Cuisine

A Web Application built using **PHP** and **MySQL** that allows users to browse food categories, search dishes, and place food orders online.

---

## About the Project

This is a web development project that demonstrates:

- Database design using MySQL
- CRUD operations using PHP (mysqli)
- Dynamic content rendering
- Search functionality using SQL
- Order management system
- Admin authentication
- Deploying using XAMPP

The system allows:

- Browsing food categories
- Viewing food items
- Searching dishes
- Placing orders

---

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- XAMPP
- phpMyAdmin

---

## Project Structure

    ├── admin/
    ├── config/
    ├── css/
    ├── images/
    ├── partials-front/
    ├── categories.php
    ├── category-foods.php
    ├── foods.php
    ├── food-search.php
    ├── index.php
    ├── order.php
    ├── tbl_admin.sql
    ├── tbl_category.sql
    ├── tbl_food.sql
    ├── tbl_order.sql
    ├── README.md

---

## Installation & Setup

### 1. Clone the repository

    git clone https://github.com/Ravin141/Signature-Cuisine-Web-Development.git
    cd Signature-Cuisine-Web-Development

### 2. Install XAMPP

Download and install XAMPP.

Start:

    Apache
    MySQL

### 3. Create Database

Open:

    http://localhost/phpmyadmin

Create a database named:

    signature-cuisine

### 4. Import Database Files

Import:

    tbl_admin.sql
    tbl_category.sql
    tbl_food.sql
    tbl_order.sql

### 5. Run the Application

Move the project folder to:

    C:\xampp\htdocs\

Open in browser:

    http://localhost/signature-cuisine/

Admin Panel:

    http://localhost/signature-cuisine/admin/login.php
    Use the admin credentials inserted in the database during setup.

---

## Features

User can:

- Browse food categories
- Search food items
- Place food orders

Admin can:

- Login
- Manage categories
- Manage food items
- View and update orders

Click **Order Now** to place a food order.

---

## Future Improvements

- Implement password hashing
- Use prepared statements
- Add payment integration
- Improve UI design
- Deploy online

---

## Author

Ravin Perera  
Undergraduate – BSc (Hons) Software Engineering
