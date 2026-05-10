SocialNet Project
PHP • MariaDB/MySQL • Nginx • Linux
Project Overview
This repository contains my implementation of the SocialNet web application project.
The application was developed using PHP, MariaDB/MySQL, Nginx, and Linux.
The project implements a simple social network system where an administrator can create user accounts, users can sign in, view the home page, edit their profile description, view profiles, access an about page, and sign out.
Technology Stack
•	PHP
•	MariaDB/MySQL
•	Nginx
•	Linux
Application Structure
.
├── admin/
│   └── newuser.php
├── socialnet/
│   ├── signin.php
│   ├── index.php
│   ├── setting.php
│   ├── profile.php
│   ├── about.php
│   └── signout.php
├── includes/
│   ├── db.php
│   ├── auth.php
│   └── menubar.php
├── assets/
│   └── style.css
├── db.sql
└── README.md

Required Pages
Admin Page
URL: /admin/newuser.php
This page provides a form for creating new user accounts in the system. The created account is stored in the account table.
SignIn Page
URL: /socialnet/signin.php
This page allows a user to sign in using an account created from the Admin Page. After a successful sign in, the user is redirected to the Home Page.
Home Page
URL: /socialnet/index.php
This is the main page of the application after login. It displays the signed-in user information and a list of other users in the system. If a user is not signed in, this page redirects the user to the SignIn Page.
Setting Page
URL: /socialnet/setting.php
This page allows the signed-in user to edit the content of their Profile Page. The profile content is stored in the description column of the account table.
Profile Page
URL: /socialnet/profile.php
The Profile Page displays the profile owner and the profile description. If the owner query string is not provided, the logged-in user is used as the profile owner.
Optional query string: /socialnet/profile.php?owner=some_user
About Page
URL: /socialnet/about.php
This page contains static developer information including student name and student number.
SignOut Page
URL: /socialnet/signout.php
This page clears the current session and redirects the user out of the signed-in state.
MenuBar
The MenuBar is included on the main pages of the application. It contains links to:
•	Home
•	Setting
•	Profile
•	About
•	SignOut
The MenuBar is implemented as a reusable PHP file:
includes/menubar.php

Database Design
Database name: socialnet
Table name: account
The application uses one table named account.
Table Columns
Column	Description
id	Unique account ID
username	Username used for signing in
fullname	Full name of the user
password	Hashed password
description	Profile page content
The password is stored as a secure hash using PHP password_hash().

Database Setup
The database creation script is included in:
db.sql

To create the database and table:
sudo mariadb < db.sql

The database connection settings are located in:
includes/db.php

Default database settings:
$host = 'localhost';
$dbname = 'socialnet';
$db_user = 'hoa_user';
$db_pass = '123456';

A database user can be created with:
CREATE USER IF NOT EXISTS 'hoa_user'@'localhost' IDENTIFIED BY '123456';
GRANT ALL PRIVILEGES ON socialnet.* TO 'hoa_user'@'localhost';
FLUSH PRIVILEGES;

Nginx Configuration
The Nginx document root should point to the directory containing the project folders:
admin/
socialnet/
includes/
assets/

Example root:
root /var/www/hoa_site;
index index.php index.html;

PHP files are handled through PHP-FPM.
Example PHP-FPM configuration:
location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
}

Testing Flow
1.	Open /admin/newuser.php.
2.	Create a new user account.
3.	Open /socialnet/signin.php.
4.	Sign in with the created user account.
5.	After signing in, the application redirects to /socialnet/index.php.
6.	Use the Setting Page to update the profile description.
7.	Use the Profile Page to view the saved description.
8.	Use the Home Page to open profile pages of other users.
9.	Use the About Page to view developer information.
10.	Use SignOut to clear the session.
Session Behavior
•	A user must sign in before accessing the Home Page.
•	If no session exists, /socialnet/index.php redirects to /socialnet/signin.php.
•	After a successful sign in, the user is redirected to /socialnet/index.php.
•	SignOut clears the session data.
Developer Information
Student name: Do Huu Hoa
Student number: 1694882
