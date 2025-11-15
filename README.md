Seven 8 Six Associates

Real Estate Website (PHP + MySQL)
By Maryam Muneer
Department of Chemical Engineering

Overview

A simple real estate website for Seven 8 Six Associates with pages for Home, About, Contact, Login, Signup, and Dashboard.
It connects to a MySQL database using PHP and is fully responsive.

How It Works

1. Start from index.html (Home page).


2. Navigate using the navbar → About, Contact, Login, Signup.


3. Signup → creates account in DB.


4. Login → redirects to dashboard.php.


5. Contact form → saves message in DB.


Folder Structure

project/
│
├── index.html
├── about.html
├── contact.html
├── login.html
├── signup.html
├── dashboard.php
│
├── php/
│   ├── connect.php
│   ├── signup_submit.php
│   ├── login.php
│   ├── contact_submit.php
│   └── logout.php
│
├── css/style.css
├── js/script.js
└── seven8six_db.sql

Database

Name: seven8six_db
Tables:2

users → (id, username, email, password)

contacts → (id, name, email, message)

Run Locally

1. Copy folder to C:\xampp\htdocs\


2. Start Apache & MySQL in XAMPP


3. Import seven8six_db.sql in phpMyAdmin


4. Visit → http://localhost/seven8six/

Tools

HTML | CSS | JS | PHP | MySQL | XAMPP
