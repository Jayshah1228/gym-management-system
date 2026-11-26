# Gym Management System

A PHP + MySQL gym management web app for member registration, membership plans, schedules, payments, and an admin dashboard.

## Summary

This project helps a gym manage day-to-day operations from one place:

- **Public website** – marketing pages, about, contact, packages, and payment flows
- **Member auth** – signup, login, profile view/edit/delete
- **Admin panel** – members, membership validity, plans, packages, trainers, schedules
- **Forms** – 3 / 6 / 12 month membership registration forms

Built as a classic PHP application with Bootstrap UI, MySQL/MariaDB storage, and AJAX-based auth actions.

## Features

| Area | What it does |
|------|----------------|
| Website | Landing page, trainers, gallery, contact/feedback |
| Auth | Secure signup/login with password hashing |
| Profile | View and update member profile details |
| Admin | Dashboard stats, CRUD for members/plans/packages/trainers |
| Membership | Plans, packages, registration info, payments |
| Schedule | Member schedule management |

## Tech stack

- **Backend:** PHP 8+
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, Bootstrap, jQuery
- **Server:** PHP built-in server or Apache (XAMPP)

## Project structure

```
├── index.php / login.php / signup.php   # Auth entry points
├── admin/                               # Admin panel
├── pages/                               # Public website pages
├── form/                                # Membership forms
├── includes/                            # Shared PHP (functions, header, navbar)
├── config/                              # DB connection
├── assets/                              # CSS, JS, images, videos
├── database/                            # SQL schema & seed data
└── archive/                             # Old demos / unused files
```

## Setup

### 1. Requirements

- PHP 8+
- MySQL or MariaDB

### 2. Database

```bash
mysql < database/gym_db.sql
```

Update credentials in:

- `config/db_connect.php`
- `includes/functions.php`

### 3. Run locally

```bash
php -S 127.0.0.1:8080 -t .
```

Then open:

- Website: http://127.0.0.1:8080/pages/gymmanagment.html
- Login: http://127.0.0.1:8080/login.php
- Admin: http://127.0.0.1:8080/admin/

### Demo login

| Field | Value |
|-------|--------|
| Email | `admin@gym.com` |
| Password | `password123` |

## Author

Published under [Jayshah1215](https://github.com/Jayshah1215).
