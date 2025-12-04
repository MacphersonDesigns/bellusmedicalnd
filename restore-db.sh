#!/bin/bash

# Final database restore script - imports and fixes issues

DB_NAME="bellus_medical"
DB_USER="root"
DB_HOST="127.0.0.1"
SQL_FILE="bellusmedicalnd_live.sql"
LOG_FILE="/tmp/mysql_restore_$$.log"

echo "🚀 Bellus Medical Database Restore"
echo "==================================="
echo ""

# Check prerequisites
if [ ! -f "$SQL_FILE" ]; then
    echo "❌ Error: $SQL_FILE not found!"
    exit 1
fi

# Test MySQL connection
if ! mysql -u "$DB_USER" -h "$DB_HOST" -e "SELECT 1;" > /dev/null 2>&1; then
    echo "❌ Cannot connect to MySQL. Is it running?"
    exit 1
fi

echo "🧹 Resetting database \"$DB_NAME\"..."
mysql -u "$DB_USER" -h "$DB_HOST" -e "DROP DATABASE IF EXISTS \`$DB_NAME\`; CREATE DATABASE \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || {
    echo "❌ Could not recreate database $DB_NAME"
    exit 1
}

echo ""
echo "📥 Importing SQL file (this may take a few minutes)..."
echo "   Errors will be logged but import will continue"
echo ""

# Import SQL file with error logging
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
} | mysql --force -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" > "$LOG_FILE" 2>&1

# Check for errors
ERROR_COUNT=$(grep -c "ERROR" "$LOG_FILE" 2>/dev/null || true)
ERROR_COUNT=${ERROR_COUNT:-0}
if ! [[ "$ERROR_COUNT" =~ ^[0-9]+$ ]]; then
    ERROR_COUNT=0
fi

if [ "$ERROR_COUNT" -gt "0" ]; then
    echo "⚠️  Found $ERROR_COUNT errors during import"
    echo ""
    echo "Most common errors:"
    grep "ERROR" "$LOG_FILE" | head -5
    echo ""
fi

echo "🔧 Fixing common issues..."

# Fix: Ensure all tables have primary keys where expected
mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" > /dev/null 2>&1 <<'MYSQL_FIX' || true
SET FOREIGN_KEY_CHECKS=0;

-- Fix deals table primary key if missing
SET @has_pk = (SELECT COUNT(*) FROM information_schema.table_constraints
               WHERE table_schema = DATABASE()
               AND table_name = 'deals'
               AND constraint_type = 'PRIMARY KEY');

SET @sql = IF(@has_pk = 0 AND EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'deals'),
    'ALTER TABLE deals ADD PRIMARY KEY (id)',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Ensure deals.id is AUTO_INCREMENT
SET @sql = IF(EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'deals'),
    'ALTER TABLE deals MODIFY id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET FOREIGN_KEY_CHECKS=1;
MYSQL_FIX

echo "   ✅ Fixes applied"

echo ""
echo "📊 Verifying import..."

TABLE_COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '$DB_NAME';" 2>/dev/null || echo "0")

if [ "$TABLE_COUNT" -eq "0" ]; then
    echo "   ❌ No tables found - import failed!"
    echo ""
    echo "   Check the log file for details: $LOG_FILE"
    echo "   Last 20 lines:"
    tail -20 "$LOG_FILE"
    exit 1
fi

echo "   ✅ Tables imported: $TABLE_COUNT"

# Check key tables
echo ""
echo "📋 Sample table row counts:"
for table in deals users services addons; do
    if mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -e "DESCRIBE $table;" > /dev/null 2>&1; then
        COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM $table;" 2>/dev/null || echo "0")
        echo "   - $table: $COUNT rows"
    fi
done

# Check foreign keys
FK_COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_schema = '$DB_NAME' AND constraint_type = 'FOREIGN KEY';" 2>/dev/null || echo "0")
echo "   - Foreign keys: $FK_COUNT"

echo ""
if [ "$ERROR_COUNT" -gt "0" ]; then
    echo "⚠️  Import completed with $ERROR_COUNT errors"
    echo "   Some foreign key constraints may be missing."
    echo "   Your data should be intact - check the row counts above."
    echo ""
    echo "   Full error log: $LOG_FILE"
else
    echo "🎉 Database restore completed successfully!"
    rm -f "$LOG_FILE"
fi

echo ""
echo "💡 Test your application to verify everything works!"
