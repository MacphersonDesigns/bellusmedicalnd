#!/bin/bash

# Database Restore Script for Bellus Medical
# This script handles common SQL restore issues

set -e  # Exit on error

DB_NAME="bellus_medical"
DB_USER="root"
DB_HOST="127.0.0.1"
SQL_FILE="bellusmedicalnd_live.sql"

echo "🚀 Starting database restore..."
echo "Database: $DB_NAME"
echo "SQL File: $SQL_FILE"
echo ""

# Check if SQL file exists
if [ ! -f "$SQL_FILE" ]; then
    echo "❌ Error: SQL file '$SQL_FILE' not found!"
    exit 1
fi

# Check database connection
echo "📡 Checking database connection..."
if ! mysql -u "$DB_USER" -h "$DB_HOST" -e "SELECT 1;" > /dev/null 2>&1; then
    echo "❌ Error: Cannot connect to MySQL!"
    echo "   Make sure MySQL is running: brew services start mysql"
    exit 1
fi

# Check if database exists
if ! mysql -u "$DB_USER" -h "$DB_HOST" -e "USE $DB_NAME;" > /dev/null 2>&1; then
    echo "⚠️  Database '$DB_NAME' does not exist. Creating it..."
    mysql -u "$DB_USER" -h "$DB_HOST" -e "CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    echo "✅ Database created!"
fi

echo "🗑️  Dropping existing tables (if any)..."
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -e "SET FOREIGN_KEY_CHECKS=0; SET @tables = NULL; SELECT GROUP_CONCAT(table_name) INTO @tables FROM information_schema.tables WHERE table_schema = '$DB_NAME'; SET @tables = CONCAT('DROP TABLE IF EXISTS ', @tables); PREPARE stmt FROM @tables; EXECUTE stmt; DEALLOCATE PREPARE stmt; SET FOREIGN_KEY_CHECKS=1;" 2>/dev/null || echo "   (No tables to drop or error occurred - continuing anyway)"

echo "📥 Importing SQL file..."
echo "   This may take a few minutes..."

# Import with proper settings - disable foreign key checks and unique checks
# Pipe the SQL file through mysql with proper settings
{
    echo "SET FOREIGN_KEY_CHECKS=0;"
    echo "SET UNIQUE_CHECKS=0;"
    echo "SET AUTOCOMMIT=0;"
    echo "SET sql_mode='NO_AUTO_VALUE_ON_ZERO';"
    cat "$SQL_FILE"
    echo "COMMIT;"
    echo "SET FOREIGN_KEY_CHECKS=1;"
    echo "SET UNIQUE_CHECKS=1;"
    echo "SET AUTOCOMMIT=1;"
} | mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME"

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ Database restore completed successfully!"
    echo ""
    echo "📊 Verifying import..."
    TABLE_COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '$DB_NAME';" 2>/dev/null || echo "0")
    echo "   Tables imported: $TABLE_COUNT"
    echo ""
    echo "🎉 Done! Your database is ready to use."
else
    echo ""
    echo "❌ Error: Database restore failed!"
    echo "   Check the error messages above for details."
    exit 1
fi

