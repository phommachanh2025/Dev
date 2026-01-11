# PostgreSQL Setup Guide for HRM Laos System

## Quick Setup (Docker - Recommended)

### Prerequisites
- Docker & Docker Compose installed

### Steps

```bash
# 1. Start PostgreSQL container
docker-compose up -d

# 2. Wait for PostgreSQL to be ready (health check)
docker-compose logs postgres

# 3. Run migrations
php artisan migrate

# 4. Seed database (optional)
php artisan db:seed
```

### Connection Details
- **Host**: 127.0.0.1
- **Port**: 5432
- **Database**: hrm_laos
- **Username**: postgres
- **Password**: postgres

---

## Manual Setup (macOS Homebrew)

### Prerequisites
- PostgreSQL 15 installed via Homebrew
- psql command-line tool

### Steps

```bash
# 1. Start PostgreSQL service
brew services start postgresql@15

# 2. Set postgres user password
psql -U postgres -c "ALTER USER postgres WITH PASSWORD 'postgres';"

# 3. Create database and user
export PGPASSWORD="postgres"
psql -h 127.0.0.1 -U postgres << 'SQL'
DROP DATABASE IF EXISTS hrm_laos;
CREATE DATABASE hrm_laos 
  WITH ENCODING 'UTF8' 
  LC_COLLATE 'en_US.UTF-8' 
  LC_CTYPE 'en_US.UTF-8';

DO $$
BEGIN
    CREATE USER hrm_user WITH PASSWORD 'hrm_password_123' CREATEDB;
EXCEPTION WHEN duplicate_object THEN
    ALTER USER hrm_user WITH PASSWORD 'hrm_password_123';
END
$$;

GRANT ALL PRIVILEGES ON DATABASE hrm_laos TO hrm_user;

\c hrm_laos
GRANT USAGE ON SCHEMA public TO hrm_user;
GRANT CREATE ON SCHEMA public TO hrm_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO hrm_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT USAGE ON SEQUENCES TO hrm_user;
SQL

# 4. Verify connection
psql -h 127.0.0.1 -U postgres -d hrm_laos -c "SELECT 1;"
```

### Configuration (.env)
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=hrm_laos
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

---

## Migration Steps

### 1. Run all migrations
```bash
php artisan migrate
```

### 2. Check migration status
```bash
php artisan migrate:status
```

### 3. Rollback (if needed)
```bash
php artisan migrate:rollback
```

### 4. Reset database (careful!)
```bash
php artisan migrate:reset
php artisan migrate
```

---

## Database Contents

After migration, you'll have these tables:

### Core Tables
- users
- departments
- employees
- positions
- roles
- permissions

### Leave Management
- leave_types
- leave_requests

### Attendance
- attendance

### Payroll
- payroll
- salary_components

### Performance & Training
- performance_reviews
- training_programs
- training_enrollments

### Phase 1 Tables (New)
- resignations
- exit_interviews
- final_settlements
- benefits
- deductions
- employee_benefits
- employee_deductions
- audit_logs

### System Tables
- departments
- employee_documents
- events
- settings
- cache
- migrations

---

## Troubleshooting

### Connection Refused
```bash
# Check if PostgreSQL is running
brew services list

# Start PostgreSQL
brew services start postgresql@15
```

### Authentication Failed
```bash
# Reset postgres user password
psql -U postgres -c "ALTER USER postgres WITH PASSWORD 'postgres';"
```

### Database Already Exists
```bash
# Drop existing database
psql -U postgres -c "DROP DATABASE IF EXISTS hrm_laos;"
```

### Permission Denied
```bash
# Fix permissions
psql -U postgres -d hrm_laos -c "GRANT ALL ON ALL TABLES IN SCHEMA public TO hrm_user;"
```

---

## Backup & Restore

### Backup Database
```bash
pg_dump -h 127.0.0.1 -U postgres hrm_laos > hrm_laos_backup.sql
```

### Restore Database
```bash
export PGPASSWORD="postgres"
psql -h 127.0.0.1 -U postgres hrm_laos < hrm_laos_backup.sql
```

---

## Performance Tips

### Enable Indexes
```bash
php artisan migrate
```
(Indexes are created automatically during migration)

### Check Index Status
```bash
psql -h 127.0.0.1 -U postgres -d hrm_laos -c "
  SELECT tablename, indexname 
  FROM pg_indexes 
  WHERE schemaname = 'public';"
```

### Analyze Database
```bash
psql -h 127.0.0.1 -U postgres -d hrm_laos -c "ANALYZE;"
```

---

## Support

For issues, refer to:
- PostgreSQL Official Docs: https://www.postgresql.org/docs/
- Laravel Database Guide: https://laravel.com/docs/database
- Project Documentation: See main README.md

---

**Last Updated**: 28 December 2025
**Status**: Production Ready ✅
