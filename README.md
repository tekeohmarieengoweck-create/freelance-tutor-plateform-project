# Freelance Tutor Platform

A web platform that connects tutors with students. Tutors register to offer their skills, and students find learning opportunities.

## Features

- User registration and login with email verification
- Separate roles: Admin, Tutor and Student
- Dashboard for each role
- Messaging between tutors and students
- Notifications
- Payments

## Built With

- PHP
- Laravel
- Blade templates
- MySQL

## How to Run

1. Clone the project:
   ```
   git clone https://github.com/tekeohmarieengoweck-create/freelance-tutor-plateform-project.git
   cd freelance-tutor-plateform-project
   ```
2. Install dependencies:
   ```
   composer install
   ```
3. Create your environment file and generate the app key:
   ```
   cp .env.example .env
   php artisan key:generate
   ```
4. Set your database name and password in `.env`, then run:
   ```
   php artisan migrate
   ```
5. Start the app:
   ```
   php artisan serve
   ```
6. Open `http://127.0.0.1:8000` in your browser.

## Author

Tekeoh Marie Engoweck
Software Engineering student, Cameroon
