# SocialNet Project

This project implements the SocialNet web application using PHP, MariaDB/MySQL, Nginx, and Linux.

## Required URLs

- Admin Page: `/admin/newuser.php`
- SignIn Page: `/socialnet/signin.php`
- Home Page: `/socialnet/index.php`
- Setting Page: `/socialnet/setting.php`
- Profile Page: `/socialnet/profile.php`
- Profile Page for another owner: `/socialnet/profile.php?owner=some_user`
- About Page: `/socialnet/about.php`
- SignOut Page: `/socialnet/signout.php`

## Database

Database name: `socialnet`

Single table: `account`

Columns:

- `id`
- `username`
- `fullname`
- `password`
- `description`

The `password` column stores a secure password hash created by PHP `password_hash()`.

## Setup on Kali Linux with MariaDB and Nginx

### 1. Copy project files

Copy the project directories into your Nginx web root, for example:

```bash
sudo cp -r admin socialnet includes assets db.sql README.md /var/www/hoa_site/
```

### 2. Create database and table

```bash
sudo mariadb < /var/www/hoa_site/db.sql
```

### 3. Create database user

Open MariaDB:

```bash
sudo mariadb
```

Run:

```sql
CREATE USER IF NOT EXISTS 'hoa_user'@'localhost' IDENTIFIED BY '123456';
GRANT ALL PRIVILEGES ON socialnet.* TO 'hoa_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

The connection settings are in:

```text
includes/db.php
```

Default settings:

```php
$host = 'localhost';
$dbname = 'socialnet';
$db_user = 'hoa_user';
$db_pass = '123456';
```

### 4. Nginx root example

Your Nginx server block root should point to the parent directory that contains `admin`, `socialnet`, `includes`, and `assets`.

Example:

```nginx
root /var/www/hoa_site;
index index.php index.html;

location / {
    try_files $uri $uri/ =404;
}

location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
}
```

Restart services:

```bash
sudo nginx -t
sudo systemctl restart nginx
sudo systemctl restart php8.4-fpm
sudo systemctl restart mariadb
```

### 5. Test flow

1. Open `/admin/newuser.php` and create a user.
2. Open `/socialnet/signin.php` and sign in with that user.
3. Successful sign in redirects to `/socialnet/index.php`.
4. `/socialnet/index.php` redirects to `/socialnet/signin.php` if no session exists.
5. Use Setting to edit profile content.
6. Use Profile to view your content.
7. Use Home to view other users and open their profile pages.
8. Use SignOut to destroy the session.

## Important note

Replace `YOUR_STUDENT_NUMBER` in `socialnet/about.php` with your real student number before submission.
