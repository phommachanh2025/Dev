#!/bin/bash

# PostgreSQL Setup Script for HRM Laos System
# This script sets up PostgreSQL database for development/production

set -e

export PATH="/opt/homebrew/opt/postgresql@15/bin:$PATH"

echo "════════════════════════════════════════════════════════════"
echo "  PostgreSQL Database Setup for HRM Laos System"
echo "════════════════════════════════════════════════════════════"

# Configuration
DB_NAME="hrm_laos"
DB_USER="hrm_user"
DB_PASSWORD="hrm_password_123"
PG_USER="postgres"

echo ""
echo "📊 Configuration:"
echo "  Database Name: $DB_NAME"
echo "  User: $DB_USER"
echo "  Password: ••••••••••••••"
echo ""

# Check if PostgreSQL is running
echo "🔍 Checking PostgreSQL status..."
if ! pgrep -x "postgres" > /dev/null; then
    echo "❌ PostgreSQL is not running!"
    echo "   Start it with: brew services start postgresql@15"
    exit 1
fi
echo "✓ PostgreSQL is running"

# Create SQL script
cat > /tmp/hrm_setup.sql << 'SQL'
-- Drop existing connections to hrm_laos database
SELECT pg_terminate_backend(pg_stat_activity.pid)
FROM pg_stat_activity
WHERE pg_stat_activity.datname = 'hrm_laos'
AND pid <> pg_backend_pid();

-- Drop database if exists
DROP DATABASE IF EXISTS hrm_laos;

-- Create database
CREATE DATABASE hrm_laos
    WITH ENCODING 'UTF8'
    LC_COLLATE 'en_US.UTF-8'
    LC_CTYPE 'en_US.UTF-8';

-- Create user if doesn't exist
DO $$
BEGIN
    CREATE USER hrm_user WITH PASSWORD 'hrm_password_123' CREATEDB;
EXCEPTION WHEN duplicate_object THEN
    ALTER USER hrm_user WITH PASSWORD 'hrm_password_123';
END
$$;

-- Grant privileges on database
GRANT ALL PRIVILEGES ON DATABASE hrm_laos TO hrm_user;

-- Connect to database and set up schema
\c hrm_laos

-- Grant schema privileges
GRANT USAGE ON SCHEMA public TO hrm_user;
GRANT CREATE ON SCHEMA public TO hrm_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO hrm_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT USAGE ON SEQUENCES TO hrm_user;
SQL

echo ""
echo "🗄️  Creating database and user..."

# Execute SQL via psql (use PGPASSWORD to avoid prompt)
# Try different methods to connect
export PGPASSWORD="$DB_PASSWORD"

# Method 1: Try TCP connection with password
if psql -h 127.0.0.1 -U "$PG_USER" -f /tmp/hrm_setup.sql 2>/dev/null; then
    echo "✓ Setup successful via TCP connection"
elif psql -U "$PG_USER" -f /tmp/hrm_setup.sql 2>/dev/null; then
    echo "✓ Setup successful via socket connection"
else
    echo "⚠️  Could not connect to PostgreSQL with automated setup"
    echo ""
    echo "📋 Manual Setup Required:"
    echo "   1. Open terminal and run:"
    echo "      psql -U postgres"
    echo ""
    echo "   2. Paste the following SQL:"
    cat /tmp/hrm_setup.sql
    echo ""
    echo "   3. Then exit psql with: \\q"
    exit 1
fi

# Clean up
rm -f /tmp/hrm_setup.sql

echo ""
echo "✓ Database setup complete!"
echo ""
echo "🔐 Connection Details:"
echo "   Host: 127.0.0.1"
echo "   Port: 5432"
echo "   Database: $DB_NAME"
echo "   Username: $DB_USER"
echo "   Password: (set in .env)"
echo ""

echo "📋 Next steps:"
echo "   1. Update .env file with database credentials"
echo "   2. Run migrations: php artisan migrate"
echo "   3. Run seeders: php artisan db:seed"
echo ""
echo "════════════════════════════════════════════════════════════"

# Test connection
echo ""
echo "🧪 Testing connection..."
if psql -h 127.0.0.1 -U "$DB_USER" -d "$DB_NAME" -c "SELECT 1;" 2>/dev/null; then
    echo "✅ Connection successful!"
else
    echo "⚠️  Could not verify connection. Please check credentials."
fi
