# Quick Start Guide - Bellus Medical

## ✅ Current Status

- ✅ Database restored: **185 tables** imported
- ✅ Database connection: **Working**
- ✅ Laravel configured: **Ready**
- ⚠️ PHP 8.4 deprecation warnings (harmless, app will still work)

## 🚀 How to Run the Project

Since you're using **Herd**, your site should be automatically available at:

### Option 1: Herd Auto-Detection
Herd should automatically detect your site. Try accessing:
- `http://bellus-medical.test`
- `http://bellus-medical.local`

### Option 2: Check Herd Dashboard
1. Open the **Herd** application
2. Go to the **Sites** section
3. Look for "Bellus Medical" or similar
4. Click to open the site URL

### Option 3: Manual Link (if needed)
If the site isn't showing up, you can manually link it:
```bash
cd "/Users/macphersondesigns/Library/Application Support/Herd/config/valet/Sites/Bellus Medical"
valet link bellus-medical
```

Then access: `http://bellus-medical.test`

## 🔍 Verify Everything is Working

### 1. Test Database Connection
```bash
php artisan db:show
```

### 2. Check Laravel Routes
```bash
php artisan route:list
```

### 3. View Logs (if needed)
```bash
tail -f storage/logs/laravel.log
```

## 📋 Database Info

- **Database Name:** `bellus_medical`
- **Host:** `127.0.0.1`
- **Username:** `root`
- **Password:** (empty)
- **Tables:** 185

## 🛠️ Common Tasks

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

### Run Migrations (if needed)
```bash
php artisan migrate
```

### Check Application Status
```bash
php artisan about
```

## ⚠️ Notes

- **PHP Deprecation Warnings:** These are harmless. The app was built for PHP 7.3/8.0, and you're running PHP 8.4. The app will work fine, but you may see deprecation notices in the console.

- **Database:** Your database is already restored with 185 tables. No need to import again unless you want to reset.

## 🐛 Troubleshooting

### Site Not Loading?
1. Check Herd is running
2. Check the site appears in Herd dashboard
3. Try accessing via the URL shown in Herd

### Database Errors?
1. Verify MySQL is running: `brew services list | grep mysql`
2. Check `.env` file has correct database settings
3. Test connection: `mysql -u root -h 127.0.0.1 bellus_medical -e "SELECT 1;"`

### Permission Errors?
```bash
chmod -R 775 storage bootstrap/cache
```

## 📞 Need Help?

Check these files for more details:
- `SETUP.md` - Full setup instructions
- `DATABASE_RESTORE.md` - Database restore guide
- `DATABASE_CONNECTION.md` - Database connection details

