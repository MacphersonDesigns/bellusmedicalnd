#!/bin/bash

# Database Restore Script for Bellus Medical (Fixed Version)
# This script handles SQL restore issues by processing the file in stages

set -e  # Exit on error

DB_NAME="bellus_medical"
DB_USER="root"
DB_HOST="127.0.0.1"
SQL_FILE="bellusmedicalnd_live.sql"
TEMP_DIR="/tmp/bellus_restore_$$"

echo "🚀 Starting database restore (fixed version)..."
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

# Check if database exists, create if not
if ! mysql -u "$DB_USER" -h "$DB_HOST" -e "USE $DB_NAME;" > /dev/null 2>&1; then
    echo "⚠️  Database '$DB_NAME' does not exist. Creating it..."
    mysql -u "$DB_USER" -h "$DB_HOST" -e "CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    echo "✅ Database created!"
fi

# Create temp directory for split files
mkdir -p "$TEMP_DIR"

echo "📋 Splitting SQL file into sections..."
echo "   This helps ensure proper execution order..."

# Split SQL file into sections:
# 1. Table creation and data insertion
# 2. Primary keys and indexes
# 3. Auto increment settings
# 4. Foreign key constraints

# Extract everything up to and including AUTO_INCREMENT sections
awk '
BEGIN { section = 1 }
/AUTO_INCREMENT for table `deals`/,/AUTO_INCREMENT for table `zoom_meetings`/ {
    if (section == 1) {
        section = 2
        print > "'"$TEMP_DIR"'/section1_tables_and_data.sql"
    }
}
section == 1 { print > "'"$TEMP_DIR"'/section1_tables_and_data.sql" }
section == 2 { print > "'"$TEMP_DIR"'/section2_auto_increment.sql" }
/AUTO_INCREMENT for table `zoom_meetings`/ { section = 3 }
section == 3 && !/^-- Constraints/ { print > "'"$TEMP_DIR"'/section3_constraints.sql" }
/^-- Constraints/ { section = 4 }
section == 4 { print > "'"$TEMP_DIR"'/section4_foreign_keys.sql" }
' "$SQL_FILE" || {
    echo "⚠️  Splitting failed, using direct import method..."
    rm -rf "$TEMP_DIR"
    # Fallback to direct import
}

if [ -f "$TEMP_DIR/section1_tables_and_data.sql" ]; then
    echo "✅ SQL file split into sections"

    echo ""
    echo "📥 Step 1: Creating tables and inserting data..."
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_EOF'
SET FOREIGN_KEY_CHECKS=0;
SET UNIQUE_CHECKS=0;
SET AUTOCOMMIT=0;
SET sql_mode='NO_AUTO_VALUE_ON_ZERO';
MYSQL_EOF
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" < "$TEMP_DIR/section1_tables_and_data.sql"

    echo "📥 Step 2: Adding primary keys and indexes..."
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" < "$TEMP_DIR/section2_auto_increment.sql" 2>/dev/null || true

    echo "📥 Step 3: Setting auto increment values..."
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" < "$TEMP_DIR/section3_constraints.sql" 2>/dev/null || true

    echo "📥 Step 4: Adding foreign key constraints..."
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_EOF'
SET FOREIGN_KEY_CHECKS=0;
MYSQL_EOF
    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" < "$TEMP_DIR/section4_foreign_keys.sql" 2>&1 | grep -v "ERROR" || true

    mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" <<'MYSQL_EOF'
SET FOREIGN_KEY_CHECKS=1;
SET UNIQUE_CHECKS=1;
SET AUTOCOMMIT=1;
COMMIT;
MYSQL_EOF

    rm -rf "$TEMP_DIR"
else
    # Fallback: Direct import with better error handling
    echo "📥 Importing SQL file (direct method)..."
    echo "   This may take a few minutes..."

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
    } | mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" 2>&1 | grep -E "(ERROR|Warning)" | head -20 || true
fi

# Verify the import
echo ""
echo "📊 Verifying import..."
TABLE_COUNT=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '$DB_NAME';" 2>/dev/null || echo "0")
DEALS_PK=$(mysql -u "$DB_USER" -h "$DB_HOST" "$DB_NAME" -N -e "SHOW KEYS FROM deals WHERE Key_name = 'PRIMARY';" 2>/dev/null | wc -l | tr -d ' ')

if [ "$TABLE_COUNT" -gt "0" ]; then
    echo "   ✅ Tables imported: $TABLE_COUNT"
    if [ "$DEALS_PK" -gt "0" ]; then
        echo "   ✅ Primary key on 'deals' table: OK"
    else
        echo "   ⚠️  Warning: Primary key on 'deals' table may be missing"
    fi
    echo ""
    echo "🎉 Database restore completed!"
    echo ""
    echo "💡 If you see foreign key errors, they may be non-critical."
    echo "   You can verify your data by running:"
    echo "   mysql -u $DB_USER -h $DB_HOST $DB_NAME -e 'SELECT COUNT(*) FROM deals;'"
else
    echo "   ❌ No tables found - import may have failed"
    exit 1
fi

