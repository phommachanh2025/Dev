# Data Encryption Guide
# ຄູ່ມືການເຂົ້າລະຫັດຂໍ້ມູນ

**Date Implemented:** January 12, 2026
**Version:** 1.0
**Status:** ✅ Production Ready

---

## 📋 Table of Contents / ສາລະບານ

1. [Overview / ພາບລວມ](#overview)
2. [Encrypted Fields / ຟິວທີ່ເຂົ້າລະຫັດ](#encrypted-fields)
3. [How It Works / ວິທີການເຮັດວຽກ](#how-it-works)
4. [Security Features / ຄຸນສົມບັດຄວາມປອດໄພ](#security-features)
5. [Usage Examples / ຕົວຢ່າງການໃຊ້ງານ](#usage-examples)
6. [Migration Guide / ຄູ່ມືການ Migrate](#migration-guide)
7. [Backup & Recovery / ການສຳຮອງ ແລະ ກູ້ຄືນ](#backup--recovery)
8. [Troubleshooting / ການແກ້ໄຂບັນຫາ](#troubleshooting)
9. [Security Best Practices / ວິທີປະຕິບັດທີ່ດີທີ່ສຸດ](#security-best-practices)

---

## Overview / ພາບລວມ

This system encrypts sensitive employee data at rest using Laravel's built-in encryption (AES-256-CBC).

ລະບົບນີ້ເຂົ້າລະຫັດຂໍ້ມູນລະອຽດອ່ອນຂອງພະນັກງານດ້ວຍ Laravel encryption (AES-256-CBC).

### Why Encryption? / ເປັນຫຍັງຕ້ອງເຂົ້າລະຫັດ?

**Benefits / ຜົນປະໂຫຍດ:**
- ✅ Protects data from unauthorized database access
  ປົກປ້ອງຂໍ້ມູນຈາກການເຂົ້າເຖິງຖານຂໍ້ມູນໂດຍບໍ່ມີສິດ

- ✅ Complies with data protection regulations (GDPR, etc.)
  ປະຕິບັດຕາມກົດລະບຽບການປົກປ້ອງຂໍ້ມູນ

- ✅ Prevents data leaks from database dumps
  ປ້ອງກັນການຮົ່ວໄຫຼຂໍ້ມູນຈາກ database dump

- ✅ Maintains data integrity
  ຮັກສາຄວາມຖືກຕ້ອງຂອງຂໍ້ມູນ

**Encryption Algorithm:**
- **AES-256-CBC** (Advanced Encryption Standard)
- Key stored in `.env` (`APP_KEY`)
- Unique Initialization Vector (IV) per encrypted value
- HMAC for tamper detection

---

## Encrypted Fields / ຟິວທີ່ເຂົ້າລະຫັດ

### Employee Model / ຕາຕະລາງພະນັກງານ

| Field Name | Description | Example |
|------------|-------------|---------|
| `national_id` | National ID Number / ເລກປະຈຳຕົວປະຊາຊົນ | 1234567890123 |
| `passport_number` | Passport Number / ເລກ Passport | AB1234567 |
| `bank_account_number` | Bank Account Number / ເລກບັນຊີທະນາຄານ | 0123456789 |
| `tax_id` | Tax ID Number / ເລກທະບຽນພາສີ | 01-2345678 |
| `social_security_number` | Social Security Number / ເລກປະກັນສັງຄົມ | 123-45-6789 |

### User Model / ຕາຕະລາງຜູ້ໃຊ້

2FA secrets are manually encrypted in [TwoFactorAuthController.php](app/Http/Controllers/TwoFactorAuthController.php):
- `two_factor_secret` - Manually encrypted
- `two_factor_recovery_codes` - Manually encrypted

---

## How It Works / ວິທີການເຮັດວຽກ

### Automatic Encryption & Decryption / ການເຂົ້າລະຫັດ ແລະ ຖອດລະຫັດອັດຕະໂນມັດ

Laravel automatically handles encryption/decryption when using the `encrypted` cast:

```php
// app/Models/Employee.php
protected $casts = [
    'national_id' => 'encrypted',
    'passport_number' => 'encrypted',
    'bank_account_number' => 'encrypted',
    'tax_id' => 'encrypted',
    'social_security_number' => 'encrypted',
];
```

**How it works:**

1. **When Saving** / ເມື່ອບັນທຶກ:
   ```php
   $employee->national_id = '1234567890123';
   $employee->save();
   // Stored in DB as: eyJpdiI6IjdmN2Y3ZjdmN2Y3ZjdmN2YiLCJ2YWx1ZSI6...
   ```

2. **When Reading** / ເມື່ອອ່ານ:
   ```php
   $nationalId = $employee->national_id;
   // Returns: 1234567890123 (automatically decrypted)
   ```

3. **In Database** / ໃນຖານຂໍ້ມູນ:
   ```
   eyJpdiI6IjdmN2Y3ZjdmN2Y3ZjdmN2YiLCJ2YWx1ZSI6IkFCQ0RFRkdISUpLTE1OT1BRUlNUVVZXWFlaYWJjZGVmZ2hpamtsbW5vcHFyc3R1dnd4eXowMTIzNDU2Nzg5IiwibWFjIjoiMTIzNDU2Nzg5MGFiY2RlZjEyMzQ1Njc4OTBhYmNkZWYxMjM0NTY3ODkwYWJjZGVmMTIzNDU2Nzg5MGFiY2RlZiJ9
   ```

---

## Security Features / ຄຸນສົມບັດຄວາມປອດໄພ

### 1. APP_KEY Protection / ການປົກປ້ອງ APP_KEY

**CRITICAL:** Never commit `.env` to version control!

```bash
# .gitignore
.env
.env.backup
.env.production
```

**Backup APP_KEY securely:**
```bash
# Save to secure password manager
php artisan key:generate --show
```

### 2. Key Rotation / ການປ່ຽນ Key

**WARNING:** Changing `APP_KEY` will make existing encrypted data unreadable!

To rotate the key:
1. Backup current `APP_KEY`
2. Decrypt all data with old key
3. Generate new key: `php artisan key:generate`
4. Re-encrypt all data with new key

### 3. Tamper Detection / ການກວດຫາການແກ້ໄຂ

Each encrypted value includes an HMAC (Hash-based Message Authentication Code) to detect tampering.

ແຕ່ລະຄ່າທີ່ເຂົ້າລະຫັດມີ HMAC ເພື່ອກວດຫາການແກ້ໄຂ.

If data is modified in the database, decryption will fail:
```php
DecryptException: The payload is invalid.
```

### 4. Unique IV per Value / IV ທີ່ເປັນເອກະລັກຕໍ່ຄ່າ

Each encrypted value uses a unique Initialization Vector (IV), preventing pattern analysis.

---

## Usage Examples / ຕົວຢ່າງການໃຊ້ງານ

### Creating an Employee / ສ້າງພະນັກງານ

```php
use App\Models\Employee;

$employee = Employee::create([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'national_id' => '1234567890123',  // Will be encrypted automatically
    'passport_number' => 'AB1234567',   // Will be encrypted automatically
    'bank_account_number' => '0123456789', // Will be encrypted automatically
    // ... other fields
]);
```

### Reading Encrypted Data / ອ່ານຂໍ້ມູນທີ່ເຂົ້າລະຫັດ

```php
$employee = Employee::find(1);

// Automatically decrypted
echo $employee->national_id; // 1234567890123
echo $employee->passport_number; // AB1234567
echo $employee->bank_account_number; // 0123456789
```

### Updating Encrypted Data / ອັບເດດຂໍ້ມູນທີ່ເຂົ້າລະຫັດ

```php
$employee = Employee::find(1);
$employee->national_id = '9876543210987'; // Will be encrypted on save
$employee->save();
```

### Searching Encrypted Data / ຊອກຫາຂໍ້ມູນທີ່ເຂົ້າລະຫັດ

**IMPORTANT:** You CANNOT search encrypted fields directly in the database!

ສຳຄັນ: ບໍ່ສາມາດຊອກຫາຟິວທີ່ເຂົ້າລະຫັດໂດຍກົງໃນຖານຂໍ້ມູນ!

```php
// ❌ This will NOT work
$employee = Employee::where('national_id', '1234567890123')->first();

// ✅ Use this instead (search by ID or other non-encrypted fields)
$employees = Employee::all();
$found = $employees->first(function ($emp) {
    return $emp->national_id === '1234567890123';
});
```

**Better approach:** Create a searchable hash
```php
// Add to Employee model
protected $fillable = [
    // ...
    'national_id_hash', // SHA256 hash for searching
];

// When saving
$employee->national_id = '1234567890123';
$employee->national_id_hash = hash('sha256', '1234567890123');
$employee->save();

// When searching
$hash = hash('sha256', '1234567890123');
$employee = Employee::where('national_id_hash', $hash)->first();
```

---

## Migration Guide / ຄູ່ມືການ Migrate

### Step 1: Backup Database / ສຳຮອງຖານຂໍ້ມູນ

```bash
php artisan backup:run
# Or manually
mysqldump -u root -P 3308 hrm_laos > backup_pre_encryption_$(date +%Y%m%d_%H%M%S).sql
```

### Step 2: Run Encryption Migration / ເຮັດ Migration

```bash
php artisan migrate --path=database/migrations/2026_01_12_091656_encrypt_existing_sensitive_data.php
```

### Step 3: Verify Encryption / ກວດສອບການເຂົ້າລະຫັດ

```bash
# Check in MySQL
/Applications/XAMPP/xamppfiles/bin/mysql -u root -P 3308 hrm_laos -e "SELECT id, national_id FROM employees LIMIT 5;"

# Should see encrypted data like: eyJpdiI6...
```

### Step 4: Test Decryption / ທົດສອບການຖອດລະຫັດ

```bash
php artisan tinker
```

```php
$emp = App\Models\Employee::first();
echo $emp->national_id; // Should display plain text
```

---

## Backup & Recovery / ການສຳຮອງ ແລະ ກູ້ຄືນ

### Critical: Backup APP_KEY / ສຳຮອງ APP_KEY

```bash
# Display current key
grep APP_KEY .env

# Save to secure location (password manager recommended)
# Example: base64:abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJK=
```

### Database Backup / ສຳຮອງຖານຂໍ້ມູນ

```bash
# Full backup
php artisan backup:run

# Manual backup
mysqldump -u root -P 3308 hrm_laos > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Recovery Process / ຂະບວນການກູ້ຄືນ

If you need to restore:

1. **Restore APP_KEY first:**
   ```bash
   # In .env
   APP_KEY=base64:YOUR_BACKED_UP_KEY_HERE
   ```

2. **Then restore database:**
   ```bash
   mysql -u root -P 3308 hrm_laos < backup_file.sql
   ```

3. **Clear caches:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

---

## Troubleshooting / ການແກ້ໄຂບັນຫາ

### Error: "The payload is invalid"

**Problem:** APP_KEY has changed or data is corrupted
**ບັນຫາ:** APP_KEY ປ່ຽນແປງ ຫຼື ຂໍ້ມູນເສຍຫາຍ

**Solution:**
1. Restore correct APP_KEY from backup
2. If no backup, restore database from backup before encryption

### Error: "No application encryption key has been specified"

**Problem:** Missing APP_KEY in `.env`

**Solution:**
```bash
php artisan key:generate
# WARNING: This creates a NEW key and makes old data unreadable!
```

### Decryption Fails After Key Rotation

**Problem:** Data encrypted with old key, trying to decrypt with new key

**Solution:**
1. Restore old APP_KEY
2. Decrypt all data
3. Generate new key
4. Re-encrypt all data

### Performance Issues with Large Datasets

**Problem:** Encryption/decryption slows down queries

**Solutions:**
1. Use database indexes on non-encrypted fields
2. Cache frequently accessed encrypted data
3. Consider encrypting only when necessary
4. Use pagination for large result sets

---

## Security Best Practices / ວິທີປະຕິບັດທີ່ດີທີ່ສຸດ

### For Developers / ສຳລັບນັກພັດທະນາ

- ✅ Never commit `.env` to version control
  ຢ່າ commit `.env` ເຂົ້າ version control

- ✅ Use `.env.example` for documentation
  ໃຊ້ `.env.example` ສຳລັບເອກະສານ

- ✅ Rotate APP_KEY periodically (annually recommended)
  ປ່ຽນ APP_KEY ເປັນປະຈຳ (ແນະນຳປີລະຄັ້ງ)

- ✅ Backup APP_KEY securely before rotation
  ສຳຮອງ APP_KEY ກ່ອນປ່ຽນ

- ✅ Use HTTPS in production
  ໃຊ້ HTTPS ໃນ production

- ✅ Limit database access to application only
  ຈຳກັດການເຂົ້າເຖິງຖານຂໍ້ມູນໃຫ້ແອັບເທົ່ານັ້ນ

- ❌ Never log decrypted sensitive data
  ຢ່າບັນທຶກຂໍ້ມູນລະອຽດອ່ອນທີ່ຖອດລະຫັດແລ້ວໃນ log

- ❌ Never display encrypted data in error messages
  ຢ່າສະແດງຂໍ້ມູນທີ່ເຂົ້າລະຫັດໃນຂໍ້ຄວາມ error

### For System Administrators / ສຳລັບຜູ້ບໍລິຫານລະບົບ

- ✅ Restrict database server access
  ຈຳກັດການເຂົ້າເຖິງເຊີຟເວີຖານຂໍ້ມູນ

- ✅ Use strong database passwords
  ໃຊ້ລະຫັດຜ່ານຖານຂໍ້ມູນທີ່ເຂັ້ມແຂງ

- ✅ Enable database audit logging
  ເປີດໃຊ້ການບັນທຶກ audit log ຂອງຖານຂໍ້ມູນ

- ✅ Regular security audits
  ກວດສອບຄວາມປອດໄພເປັນປະຈຳ

- ✅ Encrypt database backups
  ເຂົ້າລະຫັດການສຳຮອງຖານຂໍ້ມູນ

- ✅ Store backups in secure location
  ເກັບການສຳຮອງໄວ້ໃນບ່ອນປອດໄພ

- ✅ Test recovery procedures regularly
  ທົດສອບຂະບວນການກູ້ຄືນເປັນປະຈຳ

---

## Compliance / ການປະຕິບັດຕາມມາດຕະຖານ

This encryption system helps comply with:

- **GDPR** (General Data Protection Regulation)
- **PDPA** (Personal Data Protection Act)
- **ISO 27001** (Information Security Management)
- **SOC 2** (Service Organization Control)

---

## Performance Considerations / ການພິຈາລະນາປະສິດທິພາບ

### Impact on Performance / ຜົນກະທົບຕໍ່ປະສິດທິພາບ

- **Encryption:** ~0.1ms per field
- **Decryption:** ~0.1ms per field
- **Negligible impact** for typical use cases

### Optimization Tips / ຄຳແນະນຳການເພີ່ມປະສິດທິພາພ

1. **Cache decrypted data** for frequently accessed records
2. **Use eager loading** to reduce query count
3. **Index non-encrypted fields** for searching
4. **Paginate** large result sets

---

## Files Modified / ໄຟລ໌ທີ່ແກ້ໄຂ

1. **Models:**
   - `app/Models/Employee.php` - Added encryption casts
   - `app/Models/User.php` - Comments about manual encryption

2. **Migrations:**
   - `database/migrations/2026_01_12_091656_encrypt_existing_sensitive_data.php`

3. **Documentation:**
   - `DATA_ENCRYPTION_GUIDE.md` (this file)

---

## Testing / ການທົດສອບ

### Manual Testing / ການທົດສອບດ້ວຍມື

```bash
php artisan tinker
```

```php
// Test encryption
$emp = App\Models\Employee::create([
    'first_name' => 'Test',
    'last_name' => 'User',
    'national_id' => '1234567890123',
    'hire_date' => now(),
    'status' => 'active',
]);

// Check database (should be encrypted)
DB::table('employees')->where('id', $emp->id)->value('national_id');
// Output: eyJpdiI6...

// Check model (should be decrypted)
echo $emp->national_id;
// Output: 1234567890123

// Cleanup
$emp->delete();
```

---

## Support / ການສະໜັບສະໜູນ

For issues or questions:
- Check this guide first / ກວດເບິ່ງຄູ່ມືນີ້ກ່ອນ
- Contact your system administrator / ຕິດຕໍ່ຜູ້ບໍລິຫານລະບົບ
- Create issue in project repository / ສ້າງ issue ໃນ repository

---

## Changelog / ປະຫວັດການປ່ຽນແປງ

### Version 1.0 (January 12, 2026)
- ✅ Initial implementation
- ✅ Encrypted 5 employee fields
- ✅ Migration for existing data
- ✅ Full documentation
- ✅ Production ready

---

**Document Version:** 1.0
**Last Updated:** January 12, 2026
**Author:** Claude (Anthropic AI)
**License:** Proprietary - ERP Khamphay
