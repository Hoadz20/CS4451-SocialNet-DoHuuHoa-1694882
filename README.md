# SocialNet Project

## Overview

This repository contains my implementation of the **SocialNet** web application project.

The application is built with:

- PHP
- MariaDB/MySQL
- Nginx
- Linux

The system allows an administrator to create user accounts. Users can sign in, view the home page, edit their profile description, view other users' profiles, access the about page, and sign out.

---

## Required URLs

| Page | URL | Description |
|---|---|---|
| Admin Page | `/admin/newuser.php` | Create a new user account |
| SignIn Page | `/socialnet/signin.php` | User login page |
| Home Page | `/socialnet/index.php` | Main page after login |
| Setting Page | `/socialnet/setting.php` | Edit profile page content |
| Profile Page | `/socialnet/profile.php` | View logged-in user's profile |
| Other User Profile | `/socialnet/profile.php?owner=some_user` | View another user's profile |
| About Page | `/socialnet/about.php` | Static developer information |
| SignOut Page | `/socialnet/signout.php` | Clear session and sign out |

---

## Project Structure

```text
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
Database

Database name:

socialnet

Table name:

account

The application uses one table only: account.

Column	Purpose
id	Unique account ID
username	Username used for signing in
fullname	Full name of the user
password	Hashed password
description	Profile page content

Passwords are stored securely using PHP password_hash().

Features
Admin Page

The Admin Page allows a new user account to be created.

URL:

/admin/newuser.php
SignIn Page

The SignIn Page allows users to log in using an account created by the Admin Page.

URL:

/socialnet/signin.php

After a successful login, the user is redirected to:

/socialnet/index.php
Home Page

The Home Page displays:

signed-in user's username
signed-in user's full name
a list of other users
links to other users' profile pages
MenuBar navigation

URL:

/socialnet/index.php

If no login session exists, this page redirects to:

/socialnet/signin.php
Setting Page

The Setting Page allows the logged-in user to edit their profile content.

URL:

/socialnet/setting.php

The saved content is stored in the description column of the account table.

Profile Page

The Profile Page displays the owner of the profile and the profile content.

URL:

/socialnet/profile.php

To view another user's profile:

/socialnet/profile.php?owner=some_user

If no owner query string is provided, the logged-in user is used as the profile owner.

About Page

The About Page contains static developer information.

URL:

/socialnet/about.php

Developer information:

Student name: Huu Hoa Do
Student number: 1694882
SignOut Page

The SignOut Page clears the current session and signs the user out.

URL:

/socialnet/signout.php
MenuBar

The MenuBar appears on the main pages of the application.

It contains links to:

Home
Setting
Profile
About
SignOut

The MenuBar is implemented as a reusable file:

includes/menubar.php
Setup Instructions
1. Copy project files

Copy the project files into the Nginx web root.

Example:

sudo cp -r admin socialnet includes assets db.sql README.md /var/www/hoa_site/
2. Create database and table

Run:

sudo mariadb < /var/www/hoa_site/db.sql
3. Create database user

Open MariaDB:

sudo mariadb

Run:

CREATE USER IF NOT EXISTS 'hoa_user'@'localhost' IDENTIFIED BY '123456';
GRANT ALL PRIVILEGES ON socialnet.* TO 'hoa_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
4. Database connection

The database connection file is:

includes/db.php

Default settings:

$host = 'localhost';
$dbname = 'socialnet';
$db_user = 'hoa_user';
$db_pass = '123456';
5. Nginx configuration

The Nginx root should point to the parent directory containing:

admin/
socialnet/
includes/
assets/

Example:

root /var/www/hoa_site;
index index.php index.html;

location / {
    try_files $uri $uri/ =404;
}

location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
}

Restart services:

sudo nginx -t
sudo systemctl restart nginx
sudo systemctl restart php8.4-fpm
sudo systemctl restart mariadb
Testing Flow
Open the Admin Page:
/admin/newuser.php
Create a user account.
Open the SignIn Page:
/socialnet/signin.php
Sign in using the created account.
After successful login, the application redirects to:
/socialnet/index.php
Use the Setting Page to update profile content.
Use the Profile Page to view the saved profile content.
Use the Home Page to view other users and open their profile pages.
Use the About Page to view developer information.
Use SignOut to clear the session.
Session Behavior

The application uses PHP sessions.

A user must sign in before accessing the Home Page.
If no session exists, /socialnet/index.php redirects to /socialnet/signin.php.
After successful sign in, the user is redirected to /socialnet/index.php.
SignOut clears the session data.
Developer Information
Student name: Huu Hoa Do
Student number: 1694882
