# Two-Factor Authentication (2FA/MFA) Guide
# ຄູ່ມືການນຳໃຊ້ລະບົບຢືນຢັນຕົວຕົນສອງຂັ້ນຕອນ

**Date Implemented:** January 12, 2026
**Version:** 1.0
**Status:** ✅ Production Ready

---

## 📋 Table of Contents / ສາລະບານ

1. [Overview / ພາບລວມ](#overview)
2. [Features / ຄຸນສົມບັດ](#features)
3. [Installation / ການຕິດຕັ້ງ](#installation)
4. [User Guide / ຄູ່ມືສຳລັບຜູ້ໃຊ້](#user-guide)
5. [Admin Guide / ຄູ່ມືສຳລັບ Admin](#admin-guide)
6. [Technical Documentation / ເອກະສານທາງເຕັກນິກ](#technical-documentation)
7. [Troubleshooting / ການແກ້ໄຂບັນຫາ](#troubleshooting)
8. [Security Best Practices / ການປະຕິບັດທີ່ດີທີ່ສຸດດ້ານຄວາມປອດໄພ](#security-best-practices)

---

## Overview / ພາບລວມ

Two-Factor Authentication (2FA) adds an extra layer of security to user accounts by requiring two forms of verification:
1. Something you know (password)
2. Something you have (authenticator app on your phone)

ການຢືນຢັນຕົວຕົນສອງຂັ້ນຕອນ (2FA) ເພີ່ມຄວາມປອດໄພໃຫ້ກັບບັນຊີຜູ້ໃຊ້ໂດຍຕ້ອງການການຢືນຢັນສອງແບບ:
1. ສິ່ງທີ່ທ່ານຮູ້ (ລະຫັດຜ່ານ)
2. ສິ່ງທີ່ທ່ານມີ (ແອັບຢືນຢັນໃນໂທລະສັບ)

---

## Features / ຄຸນສົມບັດ

### Core Features / ຄຸນສົມບັດຫຼັກ

- ✅ **QR Code Setup** - Easy setup by scanning QR code
  ຕັ້ງຄ່າງ່າຍດ້ວຍການສະແກນ QR Code

- ✅ **Multiple Authenticator Apps Support** - Works with:
  - Google Authenticator
  - Microsoft Authenticator
  - Authy
  - Any TOTP-compatible app

- ✅ **Recovery Codes** - 8 one-time use recovery codes
  ລະຫັດກູ້ຄືນ 8 ລະຫັດ ໃຊ້ໄດ້ຄັ້ງດຽວ

- ✅ **Account Lockout Protection** - Auto-lock after 5 failed attempts
  ລັອກບັນຊີອັດຕະໂນມັດຫຼັງພະຍາຍາມຜິດ 5 ຄັ້ງ

- ✅ **Full Lao Language Support** - Complete translation
  ພາສາລາວ 100%

- ✅ **User-Friendly Interface** - Simple and intuitive
  ສ່ວນຕິດຕໍ່ຜູ້ໃຊ້ງ່າຍໆ

---

## Installation / ການຕິດຕັ້ງ

### Prerequisites / ຄວາມຕ້ອງການ

```bash
# PHP 8.1+
# Laravel 11+
# MySQL 8.0+
```

### Package Installed / Package ທີ່ຕິດຕັ້ງແລ້ວ

```bash
composer require pragmarx/google2fa-laravel
```

### Database Schema / ໂຄງສ້າງຖານຂໍ້ມູນ

The following columns have been added to the `users` table:

```sql
two_factor_enabled BOOLEAN DEFAULT FALSE
two_factor_secret TEXT NULL
two_factor_recovery_codes TEXT NULL
two_factor_confirmed_at TIMESTAMP NULL
```

---

## User Guide / ຄູ່ມືສຳລັບຜູ້ໃຊ້

### How to Enable 2FA / ວິທີເປີດໃຊ້ 2FA

#### Step 1: Install Authenticator App / ຕິດຕັ້ງແອັບຢືນຢັນ

Download one of these apps on your smartphone:
- **Google Authenticator** (Android/iOS)
- **Microsoft Authenticator** (Android/iOS)
- **Authy** (Android/iOS)

ດາວໂຫລດແອັບໃດໜຶ່ງດັ່ງນີ້ໃສ່ໂທລະສັບ:
- **Google Authenticator** (Android/iOS)
- **Microsoft Authenticator** (Android/iOS)
- **Authy** (Android/iOS)

#### Step 2: Navigate to Setup Page / ໄປໜ້າຕັ້ງຄ່າ

1. Log in to your account / ເຂົ້າສູ່ລະບົບ
2. Go to **Profile → Security Settings** / ໄປທີ່ **ໂປຟາຍ → ການຕັ້ງຄ່າຄວາມປອດໄພ**
3. Click **"Enable Two-Factor Authentication"** / ກົດ **"ເປີດໃຊ້ການຢືນຢັນສອງຂັ້ນຕອນ"**

Or visit directly:
```
https://your-domain.com/two-factor/setup
```

#### Step 3: Scan QR Code / ສະແກນ QR Code

1. Open your authenticator app / ເປີດແອັບຢືນຢັນ
2. Tap **"Add Account"** or **"+"** / ກົດ **"ເພີ່ມບັນຊີ"** ຫຼື **"+"**
3. Select **"Scan QR Code"** / ເລືອກ **"ສະແກນ QR Code"**
4. Point camera at the QR code on screen / ນຳກ້ອງສ່ອງໃສ່ QR Code ທີ່ຫນ້າຈໍ

**Alternative:** Enter the secret key manually
**ທາງເລືອກອື່ນ:** ໃສ່ລະຫັດລັບດ້ວຍມື

#### Step 4: Verify / ຢືນຢັນ

1. Enter the 6-digit code from your app / ໃສ່ລະຫັດ 6 ຕົວເລກຈາກແອັບ
2. Enter your password / ໃສ່ລະຫັດຜ່ານຂອງທ່ານ
3. Click **"Enable Two-Factor Authentication"** / ກົດ **"ເປີດໃຊ້"**

#### Step 5: Save Recovery Codes / ບັນທຶກລະຫັດກູ້ຄືນ

**IMPORTANT! / ສຳຄັນຫຼາຍ!**

You will see 8 recovery codes. Save them in a secure location:

ທ່ານຈະເຫັນລະຫັດກູ້ຄືນ 8 ລະຫັດ. ບັນທຶກໄວ້ໃນບ່ອນປອດໄພ:

- ✅ Print them out / ພິມອອກມາ
- ✅ Download as text file / ດາວໂຫລດເປັນໄຟລ໌ຂໍ້ຄວາມ
- ✅ Store in password manager / ເກັບໄວ້ໃນໂປຼແກມຈັດການລະຫັດຜ່ານ
- ❌ DON'T screenshot (can be stolen) / ຢ່າຖ່າຍຮູບໜ້າຈໍ (ອາດຖືກລັກ)

### How to Login with 2FA / ວິທີເຂົ້າສູ່ລະບົບດ້ວຍ 2FA

1. Enter email and password as usual / ໃສ່ອີເມວແລະລະຫັດຜ່ານຕາມປົກກະຕິ
2. You will be redirected to 2FA challenge page / ຈະຖືກນຳໄປໜ້າຢືນຢັນ 2FA
3. Open your authenticator app / ເປີດແອັບຢືນຢັນ
4. Enter the current 6-digit code / ໃສ່ລະຫັດ 6 ຕົວເລກປັດຈຸບັນ
5. Click **"Verify"** / ກົດ **"ຢືນຢັນ"**

### Using Recovery Codes / ການໃຊ້ລະຫັດກູ້ຄືນ

If you lose access to your authenticator app:

ຖ້າທ່ານເຂົ້າເຖິງແອັບຢືນຢັນບໍ່ໄດ້:

1. On the 2FA challenge page / ທີ່ໜ້າຢືນຢັນ 2FA
2. Click **"Use a recovery code"** / ກົດ **"ໃຊ້ລະຫັດກູ້ຄືນ"**
3. Enter one of your 10-character recovery codes / ໃສ່ລະຫັດກູ້ຄືນ 10 ຕົວອັກສອນ
4. That code will be deleted and cannot be used again / ລະຫັດນັ້ນຈະຖືກລຶບ ແລະໃຊ້ອີກບໍ່ໄດ້

### How to Disable 2FA / ວິທີປິດ 2FA

1. Go to **Profile → Security Settings** / ໄປທີ່ **ໂປຟາຍ → ການຕັ້ງຄ່າຄວາມປອດໄພ**
2. Click **"Disable Two-Factor Authentication"** / ກົດ **"ປິດການຢືນຢັນສອງຂັ້ນຕອນ"**
3. Enter your password / ໃສ່ລະຫັດຜ່ານ
4. Confirm / ຢືນຢັນ

---

## Admin Guide / ຄູ່ມືສຳລັບ Admin

### Disabling 2FA for a User / ປິດ 2FA ໃຫ້ຜູ້ໃຊ້

If a user loses access to both their authenticator app AND recovery codes:

ຖ້າຜູ້ໃຊ້ເຂົ້າເຖິງທັງແອັບຢືນຢັນ ແລະລະຫັດກູ້ຄືນບໍ່ໄດ້:

```php
// Via Tinker
php artisan tinker

$user = User::where('email', 'user@example.com')->first();
$user->update([
    'two_factor_enabled' => false,
    'two_factor_secret' => null,
    'two_factor_recovery_codes' => null,
    'two_factor_confirmed_at' => null,
]);
```

Or via MySQL:

```sql
UPDATE users
SET two_factor_enabled = 0,
    two_factor_secret = NULL,
    two_factor_recovery_codes = NULL,
    two_factor_confirmed_at = NULL
WHERE email = 'user@example.com';
```

### Viewing 2FA Status / ເບິ່ງສະຖານະ 2FA

```sql
SELECT
    id,
    first_name,
    last_name,
    email,
    two_factor_enabled,
    two_factor_confirmed_at
FROM users
WHERE two_factor_enabled = 1;
```

### Enforcing 2FA for Specific Roles / ບັງຄັບໃຊ້ 2FA ສຳລັບ Role ສະເພາະ

To make 2FA mandatory for admins, add this middleware:

```php
// app/Http/Middleware/RequireTwoFactor.php
public function handle($request, Closure $next)
{
    $user = auth()->user();

    if ($user->hasRole('admin') && !$user->two_factor_enabled) {
        return redirect()->route('two-factor.setup')
            ->with('warning', t('Administrators must enable 2FA'));
    }

    return $next($request);
}
```

---

## Technical Documentation / ເອກະສານທາງເຕັກນິກ

### Files Created / ໄຟລ໌ທີ່ສ້າງ

#### Controller
- `app/Http/Controllers/TwoFactorAuthController.php`

#### Views
- `resources/views/auth/two-factor/setup.blade.php`
- `resources/views/auth/two-factor/challenge.blade.php`
- `resources/views/auth/two-factor/recovery-codes.blade.php`

#### Routes
```php
// Guest routes
Route::get('/two-factor-challenge', [TwoFactorAuthController::class, 'challenge']);
Route::post('/two-factor-challenge', [TwoFactorAuthController::class, 'verify']);

// Authenticated routes
Route::get('/two-factor/setup', [TwoFactorAuthController::class, 'show']);
Route::post('/two-factor/enable', [TwoFactorAuthController::class, 'enable']);
Route::get('/two-factor/recovery-codes', [TwoFactorAuthController::class, 'showRecoveryCodes']);
Route::post('/two-factor/recovery-codes', [TwoFactorAuthController::class, 'regenerateRecoveryCodes']);
Route::post('/two-factor/disable', [TwoFactorAuthController::class, 'disable']);
```

### Security Features / ຄຸນສົມບັດຄວາມປອດໄພ

1. **Encrypted Storage** - Secret keys and recovery codes are encrypted
   ການເກັບຂໍ້ມູນແບບເຂົ້າລະຫັດ

2. **Time-Based OTP** - Codes expire after 30 seconds
   ລະຫັດມີອາຍຸ 30 ວິນາທີ

3. **Window Tolerance** - Accepts codes from ±2 time windows
   ຍອມຮັບລະຫັດຈາກຊ່ວງເວລາ ±2

4. **Rate Limiting** - Account locks after 5 failed attempts
   ລັອກບັນຊີຫຼັງພະຍາຍາມຜິດ 5 ຄັ້ງ

5. **Password Confirmation** - Required to enable/disable 2FA
   ຕ້ອງໃສ່ລະຫັດຜ່ານເພື່ອເປີດ/ປິດ

---

## Troubleshooting / ການແກ້ໄຂບັນຫາ

### Code Not Working / ລະຫັດໃຊ້ບໍ່ໄດ້

**Problem:** 6-digit code is rejected
**ບັນຫາ:** ລະຫັດ 6 ຕົວເລກບໍ່ຖືກຕ້ອງ

**Solutions:**
1. Check time sync on phone / ກວດເບິ່ງເວລາໃນໂທລະສັບ
2. Try the next code / ລອງໃຊ້ລະຫັດຕໍ່ໄປ
3. Use recovery code instead / ໃຊ້ລະຫັດກູ້ຄືນແທນ

### Lost Authenticator App / ສູນເສຍແອັບຢືນຢັນ

**Problem:** Phone lost or app deleted
**ບັນຫາ:** ໂທລະສັບສູນຫາຍ ຫຼືລຶບແອັບ

**Solutions:**
1. Use recovery code / ໃຊ້ລະຫັດກູ້ຄືນ
2. Contact administrator / ຕິດຕໍ່ຜູ້ບໍລິຫານລະບົບ

### Lost Recovery Codes / ສູນເສຍລະຫັດກູ້ຄືນ

**Problem:** Cannot find recovery codes
**ບັນຫາ:** ຊອກລະຫັດກູ້ຄືນບໍ່ເຫັນ

**Solutions:**
1. If logged in: Regenerate codes at `/two-factor/recovery-codes`
   ຖ້າເຂົ້າສູ່ລະບົບຢູ່: ສ້າງລະຫັດໃໝ່ທີ່ `/two-factor/recovery-codes`

2. If locked out: Contact administrator
   ຖ້າເຂົ້າບໍ່ໄດ້: ຕິດຕໍ່ຜູ້ບໍລິຫານ

### Account Locked / ບັນຊີຖືກລັອກ

**Problem:** "Account locked for 15 minutes"
**ບັນຫາ:** "ບັນຊີຖືກລັອກເປັນເວລາ 15 ນາທີ"

**Solution:** Wait 15 minutes, then try again
**ວິທີແກ້:** ລໍ 15 ນາທີ, ຫຼັງຈາກນັ້ນລອງໃໝ່

---

## Security Best Practices / ການປະຕິບັດທີ່ດີທີ່ສຸດດ້ານຄວາມປອດໄພ

### For Users / ສຳລັບຜູ້ໃຊ້

- ✅ Enable 2FA on all important accounts
  ເປີດໃຊ້ 2FA ໃນບັນຊີທີ່ສຳຄັນທັງໝົດ

- ✅ Store recovery codes offline securely
  ເກັບລະຫັດກູ້ຄືນແບບ offline ໃນບ່ອນປອດໄພ

- ✅ Use different passwords for each account
  ໃຊ້ລະຫັດຜ່ານຕ່າງກັນສຳລັບແຕ່ລະບັນຊີ

- ✅ Keep authenticator app updated
  ອັບເດດແອັບຢືນຢັນໃຫ້ເປັນປະຈຳ

- ❌ Don't share QR codes or secret keys
  ຢ່າແບ່ງປັນ QR Code ຫຼືລະຫັດລັບ

- ❌ Don't save recovery codes in email/cloud
  ຢ່າບັນທຶກລະຫັດກູ້ຄືນໃນອີເມວ/cloud

### For Administrators / ສຳລັບຜູ້ບໍລິຫານ

- ✅ Require 2FA for admin accounts
  ບັງຄັບໃຊ້ 2FA ສຳລັບບັນຊີ admin

- ✅ Educate users about 2FA
  ໃຫ້ຄວາມຮູ້ຜູ້ໃຊ້ກ່ຽວກັບ 2FA

- ✅ Keep audit logs of 2FA events
  ບັນທຶກ log ການເຮັດວຽກຂອງ 2FA

- ✅ Have backup admin accounts
  ມີບັນຊີ admin ສຳຮອງ

- ✅ Document emergency procedures
  ມີຂັ້ນຕອນສຸກເສີນ

---

## Testing / ການທົດສອບ

### Test Accounts / ບັນຊີທົດສອບ

For testing purposes, you can use these test authenticator apps:
- **Authy Desktop** (Has both desktop and mobile versions)
- **Browser extensions** (Search for "TOTP Authenticator")

### Manual Testing Checklist / ລາຍການກວດສອບ

- [ ] Enable 2FA successfully
- [ ] Login with 2FA code
- [ ] Login with recovery code
- [ ] Account locks after 5 failed attempts
- [ ] Recovery codes regenerate correctly
- [ ] Disable 2FA successfully
- [ ] Translations display correctly in Lao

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
- ✅ QR Code setup
- ✅ Recovery codes
- ✅ Account lockout
- ✅ Full Lao language support
- ✅ Production ready

---

**Document Version:** 1.0
**Last Updated:** January 12, 2026
**Author:** Claude (Anthropic AI)
**License:** Proprietary - ERP Khamphay
