# Laravel Project Setup Guide

## ✅ Completed Steps

1. ✅ Installed PHP dependencies (`composer install`)
2. ✅ Created `.env` file from `.env.example`
3. ✅ Generated application key (`php artisan key:generate`)
4. ✅ Created storage symlink (`php artisan storage:link`)

## 🔧 Next Steps

### 1. Configure Database in `.env`

Open the `.env` file in your project root and update these database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bellus_medical
DB_USERNAME=root
DB_PASSWORD=
```

**For Herd/Valet users:**

-   Default MySQL username is usually `root`
-   Default password is usually empty (leave `DB_PASSWORD=` blank)
-   If you have a different MySQL setup, adjust accordingly

### 2. Create the Database

You have a few options:

#### Option A: Using Herd's Database Tool

1. Open Herd application
2. Go to Database section
3. Create a new database named `bellus_medical`

#### Option B: Using MySQL Command Line

If you have MySQL command line tools available:

```bash
mysql -u root -e "CREATE DATABASE bellus_medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

#### Option C: Using a Database GUI Tool

-   Use TablePlus, Sequel Pro, MySQL Workbench, or any MySQL client
-   Connect to `127.0.0.1` (or `localhost`)
-   Username: `root` (or your MySQL username)
-   Password: (usually empty for Herd)
-   Create a new database: `bellus_medical`

### 3. Import Your SQL File

Once the database is created, import your SQL file:

#### Option A: Using MySQL Command Line

```bash
mysql -u root bellus_medical < /path/to/your/database.sql
```

#### Option B: Using a Database GUI Tool

1. Open your database client (TablePlus, Sequel Pro, etc.)
2. Select the `bellus_medical` database
3. Import/Execute SQL file
4. Choose your `.sql` file and import it

#### Option C: Using Laravel Tinker (for small files)

```bash
php artisan tinker
# Then manually execute SQL if needed
```

### 4. Test Database Connection

Run this command to test if Laravel can connect to your database:

```bash
php artisan migrate:status
```

If you see a list of migrations (or "Nothing to migrate"), the connection is working!

### 5. Install Node.js Dependencies (if needed)

If the project uses frontend assets:

```bash
npm install
```

### 6. Build Frontend Assets (if needed)

```bash
npm run dev
# or for production:
npm run production
```

### 7. Access Your Application

Since you're using Herd/Valet, your site should be accessible at:

-   `http://bellus-medical.test` (or similar, based on your folder name)

If the domain isn't set up, you can:

1. Run `valet link bellus-medical` in the project directory
2. Or access via `http://localhost` if configured

## 🐛 Troubleshooting

### Database Connection Errors

If you get database connection errors:

1. **Check MySQL is running:**

    - Open Herd app and ensure MySQL service is running
    - Or check: `brew services list | grep mysql`

2. **Verify credentials in `.env`:**

    - Make sure `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` match your MySQL setup

3. **Test MySQL connection manually:**
    ```bash
    mysql -u root -e "SHOW DATABASES;"
    ```

### Permission Errors

If you see permission errors:

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Deprecation Warnings

You may see PHP 8.4 deprecation warnings. These are harmless but indicate the project was built for PHP 7.3/8.0. The application should still work fine.

## 📝 Notes

-   The project uses Laravel 8.75
-   PHP 8.4 is installed (newer than required, but should work)
-   Make sure your SQL file is compatible with MySQL/MariaDB
-   If importing fails, check the SQL file encoding (should be UTF-8)

## 🆘 Need Help?

If you encounter issues:

1. Check Laravel logs: `storage/logs/laravel.log`
2. Enable debug mode in `.env`: `APP_DEBUG=true`
3. Check PHP error logs in Herd

