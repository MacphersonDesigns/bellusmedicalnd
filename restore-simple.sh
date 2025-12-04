#!/bin/bash

# Simple database restore - handles errors gracefully

DB_NAME="bellus_medical"
DB_USER="root"
DB_HOST="127.0.0.1"
SQL_FILE="bellusmedicalnd_live.sql"

echo "🚀 Restoring database: $DB_NAME"
echo ""

# Clear existing tables
echo "🗑️  Dropping existing tables..."
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -e "SET FOREIGN_KEY_CHECKS=0; SET @tables = NULL; SELECT GROUP_CONCAT('DROP TABLE IF EXISTS ', table_name) INTO @tables FROM information_schema.tables WHERE table_schema = '$DB_NAME'; SET @tables = IFNULL(@tables, 'SELECT 1'); PREPARE stmt FROM @tables; EXECUTE stmt; DEALLOCATE PREPARE stmt; SET FOREIGN_KEY_CHECKS=1;" 2>/dev/null

echo "📥 Importing SQL file..."
echo "   (This will show errors but continue importing)"

# Import with error handling - continue on error
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_INIT'
SET FOREIGN_KEY_CHECKS=0;
SET UNIQUE_CHECKS=0;
SET AUTOCOMMIT=0;
SET sql_mode='NO_AUTO_VALUE_ON_ZERO';
MYSQL_INIT

# Import the SQL file, but continue on errors
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" < "$SQL_FILE" 2>&1 | grep -E "ERROR|Warning" | head -20 || true

# Finalize
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_FINAL'
SET FOREIGN_KEY_CHECKS=1;
SET UNIQUE_CHECKS=1;
SET AUTOCOMMIT=1;
COMMIT;
MYSQL_FINAL

echo ""
echo "✅ Import completed (some errors may be expected)"
echo ""
echo "🔧 Fixing common issues..."

# Fix deals table primary key if missing
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_FIX' 2>/dev/null || true
SET FOREIGN_KEY_CHECKS=0;

-- Check and add primary key to deals if missing
SET @has_pk = (SELECT COUNT(*) FROM information_schema.table_constraints
               WHERE table_schema = DATABASE()
               AND table_name = 'deals'
               AND constraint_type = 'PRIMARY KEY');

SET @sql = IF(@has_pk = 0,
    'ALTER TABLE deals ADD PRIMARY KEY (id)',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Ensure AUTO_INCREMENT
ALTER TABLE deals MODIFY id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

SET FOREIGN_KEY_CHECKS=1;
MYSQL_FIX

echo "📊 Verifying..."
TABLE_COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '$DB_NAME';" 2>/dev/null || echo "0")
echo "   Tables: $TABLE_COUNT"

if [ "$TABLE_COUNT" -gt "50" ]; then
    echo ""
    echo "🎉 Success! Database restored with $TABLE_COUNT tables"
else
    echo ""
    echo "⚠️  Only $TABLE_COUNT tables found. There may have been import issues."
    echo "   Check the errors above for details."
fi

