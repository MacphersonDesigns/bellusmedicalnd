# Database Restore Guide

## The Problem

When restoring `bellusmedicalnd_live.sql`, you may encounter errors like:

```
ERROR 6125 (HY000): Failed to add the foreign key constraint. 
Missing unique key for constraint 'user_deals_deal_id_foreign' 
in the referenced table 'deals'
```

This happens because:
1. The SQL file adds foreign key constraints at the end
2. Sometimes primary keys aren't fully established when foreign keys are added
3. MySQL validates foreign keys even with `FOREIGN_KEY_CHECKS=0` in some cases

## Solution

I've created several restore scripts to handle this:

### Recommended: `restore-db.sh`

This is the most reliable script. It:
- Imports the SQL file with proper settings
- Logs errors but continues importing
- Automatically fixes missing primary keys
- Verifies the import was successful

**Usage:**
```bash
./restore-db.sh
```

### Alternative Scripts

1. **`restore-simple.sh`** - Basic import with error handling
2. **`restore-database.sh`** - Original script (may have issues)
3. **`fix-and-restore-db.sh`** - More complex splitting approach

## Manual Restore (if scripts don't work)

If you prefer to restore manually:

```bash
# 1. Clear existing database
mysql -u root -h 127.0.0.1 bellus_medical -e "SET FOREIGN_KEY_CHECKS=0; SET @tables = NULL; SELECT GROUP_CONCAT('DROP TABLE IF EXISTS ', table_name) INTO @tables FROM information_schema.tables WHERE table_schema = 'bellus_medical'; SET @tables = IFNULL(@tables, 'SELECT 1'); PREPARE stmt FROM @tables; EXECUTE stmt; DEALLOCATE PREPARE stmt; SET FOREIGN_KEY_CHECKS=1;"

# 2. Import with proper settings
mysql -u root -h 127.0.0.1 bellus_medical <<'EOF'
SET FOREIGN_KEY_CHECKS=0;
SET UNIQUE_CHECKS=0;
SET AUTOCOMMIT=0;
SET sql_mode='NO_AUTO_VALUE_ON_ZERO';
SOURCE bellusmedicalnd_live.sql;
COMMIT;
SET FOREIGN_KEY_CHECKS=1;
SET UNIQUE_CHECKS=1;
SET AUTOCOMMIT=1;
EOF

# 3. Fix deals table if needed
mysql -u root -h 127.0.0.1 bellus_medical <<'EOF'
SET FOREIGN_KEY_CHECKS=0;
ALTER TABLE deals ADD PRIMARY KEY (id);
ALTER TABLE deals MODIFY id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
SET FOREIGN_KEY_CHECKS=1;
EOF
```

## Verification

After restore, verify your database:

```bash
# Check table count
mysql -u root -h 127.0.0.1 bellus_medical -e "SELECT COUNT(*) as table_count FROM information_schema.tables WHERE table_schema = 'bellus_medical';"

# Check key tables
mysql -u root -h 127.0.0.1 bellus_medical -e "SELECT COUNT(*) FROM deals;"
mysql -u root -h 127.0.0.1 bellus_medical -e "SELECT COUNT(*) FROM users;"
mysql -u root -h 127.0.0.1 bellus_medical -e "SELECT COUNT(*) FROM services;"
```

## Troubleshooting

### "Table doesn't exist" errors
- Make sure you're using the correct database name: `bellus_medical`
- Check that MySQL is running: `brew services list | grep mysql`

### Foreign key errors
- These are often non-critical - your data should still be imported
- The script will attempt to fix missing primary keys automatically
- You can manually add foreign keys later if needed

### Connection errors
- Use `127.0.0.1` instead of `localhost` (see DATABASE_CONNECTION.md)
- Check your MySQL credentials in `.env`

## Database Configuration

Your database settings (from `.env`):
- **Host:** `127.0.0.1`
- **Port:** `3306`
- **Database:** `bellus_medical`
- **Username:** `root`
- **Password:** (empty)

See `DATABASE_CONNECTION.md` for more connection details.

