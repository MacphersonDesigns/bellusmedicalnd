#!/usr/bin/env python3
"""
Fix SQL import issues by ensuring proper execution order:
1. CREATE TABLE statements
2. INSERT statements
3. ALTER TABLE for PRIMARY KEYs
4. ALTER TABLE for AUTO_INCREMENT
5. ALTER TABLE for FOREIGN KEYs
"""

import re
import sys

def parse_sql_file(filename):
    """Parse SQL file into sections"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()

    sections = {
        'create_tables': [],
        'inserts': [],
        'primary_keys': [],
        'auto_increment': [],
        'foreign_keys': [],
        'other': []
    }

    # Split by statements (rough approximation)
    statements = re.split(r';\s*\n', content)

    for stmt in statements:
        stmt = stmt.strip()
        if not stmt or stmt.startswith('--') or stmt.startswith('/*'):
            continue

        stmt_upper = stmt.upper()

        if 'CREATE TABLE' in stmt_upper:
            sections['create_tables'].append(stmt)
        elif 'INSERT INTO' in stmt_upper:
            sections['inserts'].append(stmt)
        elif 'ADD PRIMARY KEY' in stmt_upper or 'ADD KEY' in stmt_upper and 'PRIMARY' in stmt_upper:
            sections['primary_keys'].append(stmt)
        elif 'AUTO_INCREMENT' in stmt_upper and 'MODIFY' in stmt_upper:
            sections['auto_increment'].append(stmt)
        elif 'ADD CONSTRAINT' in stmt_upper and 'FOREIGN KEY' in stmt_upper:
            sections['foreign_keys'].append(stmt)
        elif 'ALTER TABLE' in stmt_upper:
            # Other ALTER TABLE statements (indexes, etc.)
            if 'PRIMARY KEY' not in stmt_upper and 'FOREIGN KEY' not in stmt_upper:
                sections['primary_keys'].append(stmt)  # Treat as index/primary key setup
        else:
            sections['other'].append(stmt)

    return sections

def write_fixed_sql(sections, output_file):
    """Write SQL file in correct order"""
    with open(output_file, 'w', encoding='utf-8') as f:
        # Write header
        f.write("-- Fixed SQL file - reordered for proper import\n")
        f.write("SET FOREIGN_KEY_CHECKS=0;\n")
        f.write("SET UNIQUE_CHECKS=0;\n")
        f.write("SET AUTOCOMMIT=0;\n")
        f.write("SET sql_mode='NO_AUTO_VALUE_ON_ZERO';\n\n")

        # 1. Create tables
        f.write("-- ========================================\n")
        f.write("-- CREATE TABLES\n")
        f.write("-- ========================================\n\n")
        for stmt in sections['create_tables']:
            f.write(stmt + ';\n\n')

        # 2. Insert data
        f.write("-- ========================================\n")
        f.write("-- INSERT DATA\n")
        f.write("-- ========================================\n\n")
        for stmt in sections['inserts']:
            f.write(stmt + ';\n\n')

        # 3. Add primary keys and indexes
        f.write("-- ========================================\n")
        f.write("-- PRIMARY KEYS AND INDEXES\n")
        f.write("-- ========================================\n\n")
        for stmt in sections['primary_keys']:
            f.write(stmt + ';\n\n')

        # 4. Set auto increment
        f.write("-- ========================================\n")
        f.write("-- AUTO INCREMENT\n")
        f.write("-- ========================================\n\n")
        for stmt in sections['auto_increment']:
            f.write(stmt + ';\n\n')

        # 5. Add foreign keys (last!)
        f.write("-- ========================================\n")
        f.write("-- FOREIGN KEY CONSTRAINTS\n")
        f.write("-- ========================================\n\n")
        for stmt in sections['foreign_keys']:
            f.write(stmt + ';\n\n')

        # 6. Other statements
        if sections['other']:
            f.write("-- ========================================\n")
            f.write("-- OTHER STATEMENTS\n")
            f.write("-- ========================================\n\n")
            for stmt in sections['other']:
                f.write(stmt + ';\n\n')

        # Finalize
        f.write("COMMIT;\n")
        f.write("SET FOREIGN_KEY_CHECKS=1;\n")
        f.write("SET UNIQUE_CHECKS=1;\n")
        f.write("SET AUTOCOMMIT=1;\n")

if __name__ == '__main__':
    input_file = 'bellusmedicalnd_live.sql'
    output_file = 'bellusmedicalnd_live_fixed.sql'

    print(f"📋 Parsing {input_file}...")
    sections = parse_sql_file(input_file)

    print(f"   Found:")
    print(f"   - {len(sections['create_tables'])} CREATE TABLE statements")
    print(f"   - {len(sections['inserts'])} INSERT statements")
    print(f"   - {len(sections['primary_keys'])} PRIMARY KEY/INDEX statements")
    print(f"   - {len(sections['auto_increment'])} AUTO_INCREMENT statements")
    print(f"   - {len(sections['foreign_keys'])} FOREIGN KEY statements")

    print(f"\n📝 Writing fixed SQL to {output_file}...")
    write_fixed_sql(sections, output_file)

    print(f"✅ Done! You can now import {output_file}")
    print(f"\n   mysql -u root -h 127.0.0.1 bellus_medical < {output_file}")

