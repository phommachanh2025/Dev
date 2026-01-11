-- Active: 1765870425394@@127.0.0.1@5433@kpg_db
# MySQL to PostgreSQL Migration Guide

## 📝 ສະຖານະໂປຣເຈັກ

**ປະຈຸບັນ**: MySQL (XAMPP) ກຳລັງເຮັດວຽກ
**ເປົ້າໝາຍ**: ອັບເກຣດເປັນ PostgreSQL ໃນອະນາຄົດ

---

## ✅ ສິ່ງທີ່ໄດ້ກວດສອບ

### 1. Code Compatibility
- ✅ Migrations ເປັນ database-agnostic (ໃຊ້ Eloquent Schema Builder)
- ✅ ບໍ່ມີ MySQL-specific raw SQL queries
- ✅ Laravel 11 ຮອງຮັບ PostgreSQL ໂດຍກາຍເກົ່າ

### 2. Current Configuration
```env
DB_CONNECTION=mysql          # ກຳລັງໃຊ້ MySQL ປະຈຸບັນ
DB_HOST=127.0.0.1
DB_PORT=3308                # XAMPP MySQL port
DB_DATABASE=hrm_laos
DB_USERNAME=root
DB_PASSWORD=                # ບໍ່ມີລະຫັດຜ່ານ
```

---

## 📋 ວິທີອັບເກຣດເປັນ PostgreSQL

### ຂັ້ນ 1: ຕິດຕັ້ງ PostgreSQL (ຖ້າເຫຼືອ)

**macOS with Homebrew:**
```bash
brew install postgresql@15
brew services start postgresql@15
```

**Verify:**
```bash
psql --version
psql -U postgres
```

### ຂັ້ນ 2: ສ້າງ Database ແລະ User

```bash
psql -U postgres

# ໃນ PostgreSQL shell:
CREATE DATABASE hrm_laos;
CREATE USER hrm_user WITH PASSWORD 'secure_password_here';
ALTER USER hrm_user WITH SUPERUSER;
GRANT ALL PRIVILEGES ON DATABASE hrm_laos TO hrm_user;
\q
```

### ຂັ້ນ 3: ອັບເດດ .env

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=hrm_laos
DB_USERNAME=hrm_user
DB_PASSWORD=secure_password_here
```

### ຂັ້ນ 4: ອັບເດດ config/database.php

```php
'default' => env('DB_CONNECTION', 'pgsql'),
```

### ຂັ້ນ 5: ແລ່ນ Migration

```bash
php artisan migrate:fresh --seed
```

### ຂັ້ນ 6: ທົດສອບ Connection

```bash
php artisan tinker
>>> DB::connection()->getPdo();
>>> DB::select('SELECT version()');
```

---

## 🔄 Migration Process: MySQL → PostgreSQL

### ທີ່ຕ້ອງເປັນກັງວົນ

| ລັກສະນະ | MySQL | PostgreSQL | ວິທີແກ້ |
|--------|-------|-----------|--------|
| Enum | Native ENUM | String + CHECK | ວົງ Eloquent ຮັກສາ |
| Boolean | TINYINT(1) | BOOLEAN | ວົງ Eloquent ແປງ |
| Case Sensitivity | Insensitive | Sensitive | ໃຊ້ lowercase ຕາມແບບ |
| AUTO_INCREMENT | ໂຕໜຶ່ງ | SERIAL | ວົງ Eloquent ສ້າງ |
| Charset | utf8mb4 | utf8/UTF-8 | PostgreSQL UTF-8 ດີກວ່າ |

### ວົງ Eloquent ແກ້ໄຂອັດຕະໂນມັດ

Laravel Eloquent ຈະຈັດການ:
- ✅ Type casting (boolean, integer, etc.)
- ✅ Timestamp formatting
- ✅ Enum constraints
- ✅ Foreign keys
- ✅ Indexes

---

## ⚡ ຄຳແນະນຳ

### ກ່ອນ Migration
1. ສຳລັບ backup MySQL database
2. ສຳລັບ test ໃນ development environment ກ່ອນ
3. ກວດສອບວ່າບໍ່ມີ MySQL-specific code

### ຫຼັງ Migration
1. ແລ່ນ test suites
2. ກວດສອບ data integrity
3. ປະຕິບັດ performance testing

---

## 🔐 Security Tips

### PostgreSQL User Permissions
```sql
-- ສ້າງ application user (ບໍ່ SUPERUSER)
CREATE USER hrm_app WITH PASSWORD 'app_password';
GRANT CONNECT ON DATABASE hrm_laos TO hrm_app;
GRANT USAGE ON SCHEMA public TO hrm_app;
GRANT CREATE ON SCHEMA public TO hrm_app;
```

### .env Security
```bash
# ບໍ່ຄວນ commit .env ກັບ repo
echo ".env" >> .gitignore

# ໃຊ້ environment variables ຕົວຈິງ
export DB_PASSWORD='your_secret_password'
```

---

## ✓ Checklist for Migration

- [ ] PostgreSQL ຕິດຕັ້ງ
- [ ] Database ສ້າງ
- [ ] User ສ້າງ ແລະ permissions ກໍາໜົດ
- [ ] .env ອັບເດດ
- [ ] config/database.php ອັບເດດ
- [ ] Migration ແລ່ນ ສຳເລັດ
- [ ] Tests ຜ່ານ
- [ ] Application ເຮັດວຽກ

---

## 📚 Documentation

- [Laravel Database Configuration](https://laravel.com/docs/11.x/database#configuration)
- [PostgreSQL Official Docs](https://www.postgresql.org/docs/)
- [PostgreSQL Role and Permission Management](https://www.postgresql.org/docs/current/database-roles.html)

---

**ຄວາມໝາຍ**: ໂປຣເຈັກນີ້ສາມາດອັບເກຣດໄປ PostgreSQL ໄດ້ງ່າຍ! 🎉

