# Course Registration System (Laravel)

## Setup Instructions

1. Create a fresh Laravel project:
   ```bash
   composer create-project laravel/laravel course-registration
   cd course-registration
   ```

2. Copy/extract all files from this ZIP into the `course-registration` root folder (replace existing `routes/web.php`, `app/Models/User.php`, `database/seeders/DatabaseSeeder.php`, etc.).

3. Configure your `.env` database settings (XAMPP MySQL default):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=course_registration
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Register the `role` middleware alias in `bootstrap/app.php`:
   ```php
   ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias([
           'role' => \App\Http\Middleware\RoleMiddleware::class,
       ]);
   })
   ```

5. Run storage link, migrations, and seeders:
   ```bash
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```

6. Start the development server:
   ```bash
   php artisan serve
   ```

## Default Accounts
- **Admin:** `admin@uni.edu` / `password`
- **Student:** `student@uni.edu` / `password`
