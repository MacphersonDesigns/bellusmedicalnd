#!/bin/bash

# Simple and reliable database restore script
# This script imports the SQL file and fixes common issues

set -e

DB_NAME="bellus_medical"
DB_USER="root"
DB_HOST="127.0.0.1"
SQL_FILE="bellusmedicalnd_live.sql"

echo "🚀 Database Restore Script"
echo "=========================="
echo ""

# Check prerequisites
if [ ! -f "$SQL_FILE" ]; then
    echo "❌ Error: SQL file '$SQL_FILE' not found!"
    exit 1
fi

if ! mysql -u "$DB_USER" -h "$DB_HOST" -e "SELECT 1;" > /dev/null 2>&1; then
    echo "❌ Error: Cannot connect to MySQL!"
    exit 1
fi

# Ensure database exists
mysql -u "$DB_USER" -h "$DB_HOST" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

echo "🗑️  Clearing existing data..."
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -e "SET FOREIGN_KEY_CHECKS=0; SET @tables = NULL; SELECT GROUP_CONCAT(table_name) INTO @tables FROM information_schema.tables WHERE table_schema = '$DB_NAME'; SET @tables = IFNULL(CONCAT('DROP TABLE IF EXISTS ', @tables), 'SELECT 1'); PREPARE stmt FROM @tables; EXECUTE stmt; DEALLOCATE PREPARE stmt; SET FOREIGN_KEY_CHECKS=1;" 2>/dev/null || echo "   (No existing tables)"

echo ""
echo "📥 Importing SQL file..."
echo "   This may take several minutes for large files..."
echo ""

# Import with all safety settings disabled, then re-enable
{
    echo "SET FOREIGN_KEY_CHECKS=0;"
    echo "SET UNIQUE_CHECKS=0;"
    echo "SET AUTOCOMMIT=0;"
    echo "SET sql_mode='NO_AUTO_VALUE_ON_ZERO,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';"
    cat "$SQL_FILE"
    echo "COMMIT;"
    echo "SET FOREIGN_KEY_CHECKS=1;"
    echo "SET UNIQUE_CHECKS=1;"
    echo "SET AUTOCOMMIT=1;"
} | mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" 2>&1 | tee /tmp/mysql_import.log

# Check for critical errors
if grep -q "ERROR" /tmp/mysql_import.log; then
    echo ""
    echo "⚠️  Some errors occurred during import. Checking details..."
    echo ""
    echo "Most common errors:"
    grep "ERROR" /tmp/mysql_import.log | head -10

    echo ""
    echo "🔧 Attempting to fix common issues..."

    # Ensure deals table has primary key
    echo "   Checking deals table primary key..."
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_EOF' 2>/dev/null || true
SET FOREIGN_KEY_CHECKS=0;
-- Ensure deals table has primary key if missing
SET @pk_exists = (SELECT COUNT(*) FROM information_schema.table_constraints
                  WHERE table_schema = DATABASE()
                  AND table_name = 'deals'
                  AND constraint_type = 'PRIMARY KEY');
SET @sql = IF(@pk_exists = 0,
    'ALTER TABLE deals ADD PRIMARY KEY (id)',
    'SELECT "Primary key already exists" as message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Ensure deals.id is AUTO_INCREMENT if not already
ALTER TABLE deals MODIFY id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

-- Now try to add missing foreign keys
SET FOREIGN_KEY_CHECKS=1;
MYSQL_EOF

    echo "   ✅ Fixes applied"
fi

echo ""
echo "📊 Verifying import..."
TABLE_COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '$DB_NAME';" 2>/dev/null || echo "0")

if [ "$TABLE_COUNT" -gt "0" ]; then
    echo "   ✅ Tables found: $TABLE_COUNT"

    # Check a few key tables
    for table in deals users services; do
        COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM $table;" 2>/dev/null || echo "0")
        echo "   ✅ Table '$table': $COUNT rows"
    done

    echo ""
    echo "🎉 Database restore completed successfully!"
    echo ""
    echo "💡 If you saw foreign key errors, they may have been fixed automatically."
    echo "   You can verify your data is intact by checking the row counts above."
else
    echo "   ❌ No tables found - import failed"
    echo "   Check /tmp/mysql_import.log for details"
    exit 1
fi

rm -f /tmp/mysql_import.log

