# Friend Request System (PHP + Laravel)

This project implements a **Friend Request System** using **Laravel**, **MySQL**, and **Tailwind CSS**.

## Features

- User Authentication
- Dashboard
  - **Request List**: Display a list of friend requests received by the logged-in user. Provide buttons to accept or reject each request. Once accepted, the user should be added to the Friend List.
  - **Friend List**: Display the user's confirmed friends. Include an "Unfriend" button to remove friends from the list.
  - **Send Request Section**: Allow the user to send friend requests to other users.

## Tech Stack

- Laravel (PHP)
- MySQL
- Tailwind CSS

## Setup (Local)

### Installation Guide

1. **Clone the Repository**
   ```bash
   git clone https://github.com/ankitsparta11/Friend_Ship_repo_moon_tech.git
   cd friend-request-system
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Update Database Details in .env**
   ```
   DB_DATABASE=your_database_name
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Add Demo Users**
   ```bash
   php artisan tinker
   ```
   Inside Tinker, run:
   ```php
   App\Models\User::factory()->count(8)->create();
   exit;
   ```

7. **Start the Server**
   ```bash
   php artisan serve
   ```

Now you can log in using emails from your users table and password: `password`.

## Author

Ankit Singh  
JNV GONDA '18  
B.Tech CSE '23

