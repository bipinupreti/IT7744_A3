# Image Gallery – IT7744 Assessment 3

- **Name:** Bipin Upreti
- **Student ID:** 20240703
**GitHub:** [IT7744_A3](https://github.com/bipinupreti/IT7744_A3)

## About my project

I built this image gallery using Laravel, Blade, Vue and MySQL. Visitors can see the latest images without creating an account. After signing in, users can update their profile, browse their own images and other users’ images, and publish, edit or delete their own posts. The admin dashboard has separate pages for managing users and posts.

## How to run the project

I used XAMPP for the database and PowerShell in VS Code to run the project. You’ll need PHP 8.2 or later, Composer and MySQL or MariaDB. You’ll also need Node.js and npm to run the JavaScript and browser tests.

1. Open a terminal in the project folder where `artisan` and `database.sql` are located.

2. Install the PHP dependencies. If you don’t already have a `.env` file, copy `.env.example` and generate the application key.

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Start MySQL in XAMPP. In phpMyAdmin, create a database called `it7744_a3` and import the included `database.sql` into it.

4. Open `.env` and set the database details. Change `DB_USERNAME` and `DB_PASSWORD` if your MySQL setup uses different credentials.

   ```dotenv
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=it7744_a3
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Create the storage link if `public/storage` doesn’t already exist. Then start the application.

   ```powershell
   php artisan storage:link
   php artisan serve --host=127.0.0.1 --port=8000
   ```

6. Open [http://127.0.0.1:8000](http://127.0.0.1:8000) and use the details in `03_Login_Credentials.txt`, which is in the main assessment folder. After signing in as the admin, click **Admin dashboard**.

## What to try

- Open the gallery as a visitor to see **Latest Images**.
- Sign in to switch between **Latest Images**, **My Images**, and **Other Users’ Images**.
- From the dashboard, publish a JPG, PNG or WebP image up to 2 MB. Add a title, description and filter. Check that it appears under **My Images**, then try editing or deleting it.
- From the admin dashboard, use **Manage Users** or **Manage Posts** to create, edit or delete a demo record.

## How I tested it

### JavaScript unit tests

```powershell
node --test .\tests\js\image-gallery.test.cjs .\tests\js\image-publishing.test.cjs
```

My run had **7 passing tests**. These check the gallery views, expired sessions, upload validation and what happens when the same upload is retried.

### Laravel tests

```powershell
php artisan test
```

My run had **3 passing tests**. One of these checks that retrying an upload saves only one post and one image file. The Laravel test setup needs the PHP `pdo_sqlite` extension. The running app uses `pdo_mysql`.

### Browser tests

Keep the Laravel server running and open a second PowerShell terminal in the project folder.

```powershell
npm ci
npx playwright install chromium

$env:E2E_USERNAME = Read-Host "Demo username"
$securePassword = Read-Host "Demo password" -AsSecureString
$env:E2E_PASSWORD = [System.Net.NetworkCredential]::new('', $securePassword).Password

try {
    npx playwright test tests/browser/image-publishing.spec.cjs --headed
} finally {
    Remove-Item Env:E2E_USERNAME, Env:E2E_PASSWORD
    Remove-Variable securePassword
}
```

My run had **2 passing tests**. One checks the welcome message and registration link. The other signs in with a username, publishes an image, and deletes it without reloading the dashboard.

## Other submission files

I included my supporting document, demo login details and short demonstration video in the main assessment folder. The supporting document explains my decisions and includes screenshots and test results.