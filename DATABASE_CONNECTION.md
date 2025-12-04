# Database Connection Guide

## ✅ MySQL Status
- MySQL is installed and running
- Database `bellus_medical` has been created
- Connection via TCP/IP is working

## DBeaver Connection Settings

When setting up a new MySQL connection in DBeaver:

### Basic Settings Tab:
- **Server Host:** `127.0.0.1` ⚠️ **Important: Use 127.0.0.1, NOT localhost**
- **Port:** `3306`
- **Database:** `bellus_medical`
- **Username:** `root`
- **Password:** (leave blank - no password)

### Driver Properties Tab:
- Make sure **"Use SSL"** is set to **"No"** (or disabled)
- Connection method should be **TCP/IP** (not Unix Socket)

### Why 127.0.0.1 instead of localhost?
- MySQL 9.x on macOS may not create the socket file in `/tmp/mysql.sock`
- Using `127.0.0.1` forces a TCP/IP connection which works reliably
- This is the same setting used in your `.env` file

## Importing Your SQL File

Once connected in DBeaver:

1. Right-click on the `bellus_medical` database
2. Select **"SQL Editor"** → **"Execute SQL Script"**
3. Choose your `.sql` file
4. Click **"Start"** to import

Or use the command line:
```bash
mysql -u root -h 127.0.0.1 bellus_medical < /path/to/your/database.sql
```

## Troubleshooting

### "Connection Refused" Error
- Make sure MySQL is running: `brew services list | grep mysql`
- Start MySQL if needed: `brew services start mysql`
- Use `127.0.0.1` instead of `localhost`

### "Access Denied" Error
- Username should be `root`
- Password should be blank (empty)
- If you set a password during installation, use that password

### Testing Connection from Terminal
```bash
mysql -u root -h 127.0.0.1 -e "SHOW DATABASES;"
```

## Current Database Configuration

Your `.env` file is already configured correctly:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bellus_medical
DB_USERNAME=root
DB_PASSWORD=
```


