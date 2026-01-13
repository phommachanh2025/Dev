# ແຜນການແປພາສາລາວ-ອັງກິດ ສຳລັບ ERP Khamphay
# Lao-English Translation Implementation Plan

**ວັນທີ / Date:** 2026-01-13
**ສະຖານະ / Status:** 🟡 In Progress
**ພາສາຫຼັກ / Primary Language:** ພາສາລາວ (Lao)
**ພາສາທີສອງ / Secondary Language:** English

---

## 📋 ພາບລວມ / Overview

ໂປຣເຈັກນີ້ຕ້ອງການລະບົບການແປພາສາທີ່ສົມບູນສຳລັບທຸກໂມດູນ, ໂດຍພາສາລາວເປັນພາສາຫຼັກ ແລະ ພາສາອັງກິດເປັນພາສາທີສອງ.

This project requires a comprehensive translation system for all modules, with Lao as the primary language and English as the secondary language.

---

## 🎯 ເປົ້າໝາຍ / Objectives

### 1. ພາສາຫຼັກຄືພາສາລາວ / Lao as Primary Language
- ✅ ສະແດງພາສາລາວເປັນຫຼັກໃນທຸກໜ້າ
- ✅ ພາສາອັງກິດເປັນພາສາສະໜັບສະໜູນ (ສະແດງຄູ່ກັບພາສາລາວ)
- ✅ UI/UX ໃຊ້ພາສາລາວເປັນຄ່າເລີ່ມຕົ້ນ

### 2. ການແປທີ່ສົມບູນ / Complete Translation
- 🔄 ທຸກເມນູ, ປຸ່ມ, ແລະ ການນຳທາງ
- 🔄 ທຸກຟອມ ແລະ ຊ່ອງປ້ອນຂໍ້ມູນ
- 🔄 ທຸກຂໍ້ຄວາມແຈ້ງເຕືອນ ແລະ ການຢືນຢັນ
- 🔄 ທຸກລາຍງານ ແລະ ສະຖິຕິ

### 3. ການຈັດການສອງພາສາ / Bilingual Management
- ✅ ໃຊ້ Laravel localization system
- ✅ ໃຊ້ `t()` helper function
- ✅ ຮອງຮັບການສະຫຼັບພາສາ (locale switching)

---

## 📊 ສະຖານະການປະຕິບັດ / Implementation Status

### ✅ ສິ່ງທີ່ມີຢູ່ແລ້ວ / What Already Exists

1. **Translation Files:**
   - ✅ `resources/lang/lo/app.php` (1,777 lines - comprehensive)
   - ✅ `resources/lang/lo/ui.php`
   - ✅ `resources/lang/lo/auth.php`
   - ✅ `resources/lang/lo/validation.php`
   - ✅ `resources/lang/lo/messages.php`
   - ✅ `resources/lang/lo/passwords.php`
   - ✅ `resources/lang/lo/pagination.php`
   - ✅ `resources/lang/en/app.php`
   - ✅ `resources/lang/en/ui.php`

2. **Translation Helper:**
   - ✅ `t()` function ທີ່ໃຊ້ງານໄດ້
   - ✅ Automatic fallback ຈາກ lo → en

3. **Modules with Translation:**
   - ✅ HR Management (พาະນັກງານ, ການລາພັກ, ເງິນເດືອນ)
   - ✅ Project Management (ໂຄງການ, ວຽກ)
   - ✅ Asset Management (ຊັບສິນ)
   - ✅ Attendance (ເວລາເຂົ້າວຽກ)
   - ✅ Performance (ການປະເມີນຜົນ)
   - ✅ Recruitment (ການຮັບສະໝັກ)
   - ✅ Payroll (ເງິນເດືອນ)
   - 🟡 **Warehouse (ສາງເກັບສິນຄ້າ) - Partial**

### ⏳ ສິ່ງທີ່ຍັງບໍ່ທັນສຳເລັດ / What's Missing

#### 1. Warehouse Module (80% ແປແລ້ວ)
**ການແປທີ່ຍັງຂາດ:**
- Warehouse show page statistics
- Warehouse locations
- Inventory management
- Stock movements
- Stock adjustments
- Reports

**Translation Keys ທີ່ຕ້ອງເພີ່ມ:**
```php
// Warehouse Management
'Warehouse Management System' => 'ລະບົບຈັດການສາງເກັບສິນຄ້າ',
'Warehouses' => 'ສາງເກັບສິນຄ້າ',
'Create Warehouse' => 'ສ້າງສາງໃໝ່',
'Edit Warehouse' => 'ແກ້ໄຂສາງ',
'Delete Warehouse' => 'ລຶບສາງ',
'View Warehouse' => 'ເບິ່ງສາງ',
'Manage all warehouses' => 'ຈັດການສາງທັງໝົດ',
'Add a new warehouse to the system.' => 'ເພີ່ມສາງເກັບສິນຄ້າເຂົ້າສູ່ລະບົບ',

// Warehouse Types
'Main Warehouse' => 'ສາງຫຼັກ',
'Branch Warehouse' => 'ສາງສາຂາ',
'Transit Warehouse' => 'ສາງຂົນສົ່ງ',
'Returns Warehouse' => 'ສາງຄືນສິນຄ້າ',

// Warehouse Fields
'Warehouse Code' => 'ລະຫັດສາງ',
'Warehouse Name English' => 'ຊື່ສາງ (ອັງກິດ)',
'Warehouse Name (Lao)' => 'ຊື່ສາງ (ລາວ)',
'Warehouse Type' => 'ປະເພດສາງ',
'Warehouse Manager' => 'ຜູ້ຈັດການສາງ',
'Main company warehouse' => 'ສາງຫຼັກຂອງບໍລິສັດ',
'Capacity Usage' => 'ການໃຊ້ຄວາມຈຸ',
'Total Capacity' => 'ຄວາມຈຸທັງໝົດ',
'Used Capacity' => 'ຄວາມຈຸທີ່ໃຊ້ແລ້ວ',
'Available Capacity' => 'ຄວາມຈຸທີ່ວ່າງ',

// Statistics
'Total Locations' => 'ຈຳນວນຕຳແໜ່ງທັງໝົດ',
'Active Locations' => 'ຕຳແໜ່ງທີ່ເປີດໃຊ້',
'Total Inventory Items' => 'ຈຳນວນສິນຄ້າທັງໝົດ',
'Total Inventory Value' => 'ມູນຄ່າສິນຄ້າລວມ',
'Low Stock Items' => 'ສິນຄ້າໃກ້ໝົດ',
'Expiring Soon' => 'ໃກ້ໝົດອາຍຸ',

// Actions
'Back to Warehouses' => 'ກັບຄືນສູ່ລາຍການສາງ',
'No warehouses found' => 'ບໍ່ພົບສາງເກັບສິນຄ້າ',
'There are no warehouses to display. Please create a new warehouse to get started.' => 'ບໍ່ມີສາງເກັບສິນຄ້າໃນລະບົບ. ກະລຸນາສ້າງສາງໃໝ່ເພື່ອເລີ່ມຕົ້ນ.',
```

#### 2. Procurement Module
**ການແປທີ່ຕ້ອງການ:**
- Purchase Requisitions (ຄຳຂໍຊື້)
- Purchase Orders (ໃບສັ່ງຊື້)
- Quotations (ໃບສະເໜີລາຄາ)
- Suppliers/Vendors (ຜູ້ສະໜອງ)

#### 3. Inventory Module
**ການແປທີ່ຕ້ອງການ:**
- Inventory Items (ລາຍການສິນຄ້າຄົງຄັງ)
- Stock Levels (ລະດັບສິນຄ້າ)
- Stock Movements (ການເຄື່ອນໄຫວສິນຄ້າ)
- Stock Adjustments (ການປັບຍອດສິນຄ້າ)
- Low Stock Alerts (ແຈ້ງເຕືອນສິນຄ້າໃກ້ໝົດ)
- Expiring Products (ສິນຄ້າໃກ້ໝົດອາຍຸ)

#### 4. Reports Module
**ການແປທີ່ຕ້ອງການ:**
- Warehouse Reports (ລາຍງານສາງ)
- Inventory Reports (ລາຍງານສິນຄ້າ)
- Stock Valuation (ການປະເມີນມູນຄ່າສິນຄ້າ)
- Movement History (ປະຫວັດການເຄື່ອນໄຫວ)

---

## 🏗️ ໂຄງສ້າງການຈັດການ Translation / Translation Structure

### ວິທີການປັດຈຸບັນ / Current Approach
```
resources/lang/
├── lo/
│   ├── app.php           (1,777 lines - ທຸກອັນໃນນີ້)
│   ├── ui.php
│   ├── auth.php
│   ├── validation.php
│   └── messages.php
└── en/
    ├── app.php
    └── ui.php
```

### ວິທີການທີ່ແນະນຳ / Recommended Approach (Modular)

**ຂໍ້ດີ:**
- ງ່າຍຕໍ່ການຊອກຫາ
- ງ່າຍຕໍ່ການບຳລຸງຮັກສາ
- ແຍກຕາມໂມດູນ
- Performance ດີກວ່າ (ໂຫຼດສະເພາະສ່ວນທີ່ຕ້ອງການ)

**ໂຄງສ້າງໃໝ່:**
```
resources/lang/
├── lo/
│   ├── common.php         (ຄຳທົ່ວໄປ: Save, Cancel, Edit, Delete...)
│   ├── navigation.php     (ເມນູ, Sidebar)
│   ├── auth.php           (Login, Register, Forgot Password...)
│   ├── validation.php     (ຂໍ້ຄວາມ validation)
│   ├── messages.php       (ຂໍ້ຄວາມແຈ້ງເຕືອນ)
│   │
│   ├── hr.php             (HR Module)
│   ├── employees.php      (ພະນັກງານ)
│   ├── leaves.php         (ການລາພັກ)
│   ├── payroll.php        (ເງິນເດືອນ)
│   ├── attendance.php     (ເວລາເຂົ້າວຽກ)
│   ├── performance.php    (ການປະເມີນຜົນ)
│   ├── recruitment.php    (ການຮັບສະໝັກ)
│   │
│   ├── projects.php       (ໂຄງການ)
│   ├── tasks.php          (ວຽກ)
│   │
│   ├── assets.php         (ຊັບສິນ)
│   │
│   ├── warehouse.php      (ສາງເກັບສິນຄ້າ) ⭐ NEW
│   ├── inventory.php      (ສິນຄ້າຄົງຄັງ) ⭐ NEW
│   ├── procurement.php    (ການຈັດຊື້) ⭐ NEW
│   │
│   └── reports.php        (ລາຍງານ)
│
└── en/
    └── [Same structure as lo/]
```

---

## 📝 ຂັ້ນຕອນການປະຕິບັດ / Implementation Steps

### Phase 1: ເພີ່ມການແປ Warehouse Module (ດ່ວນ)
**ສະຖານະ:** 🔄 In Progress
**ເວລາປະມານການ:** 30 minutes

**Tasks:**
1. ✅ ກວດສອບ translation keys ທີ່ຂາດ
2. ⏳ ເພີ່ມເຂົ້າໃນ `resources/lang/lo/app.php`
3. ⏳ ເພີ່ມເຂົ້າໃນ `resources/lang/en/app.php`
4. ⏳ ທົດສອບທຸກໜ້າ Warehouse module

### Phase 2: ສ້າງໂຄງສ້າງແບບໂມດູນ (ແນະນຳ)
**ສະຖານະ:** ⏳ Pending
**ເວລາປະມານການ:** 2-3 hours

**Tasks:**
1. ⏳ ສ້າງ `resources/lang/lo/warehouse.php`
2. ⏳ ສ້າງ `resources/lang/lo/inventory.php`
3. ⏳ ສ້າງ `resources/lang/lo/procurement.php`
4. ⏳ ແຍກການແປຈາກ `app.php` ໃສ່ໄຟລ່ໂມດູນ
5. ⏳ ອັບເດດການອ້າງອີງໃນ views: `t('Warehouse')` → `t('warehouse.title')`

### Phase 3: Inventory & Stock Management
**ສະຖານະ:** ⏳ Pending
**ເວລາປະມານການ:** 1-2 hours

**Tasks:**
1. ⏳ Inventory module translations
2. ⏳ Stock Movements translations
3. ⏳ Stock Adjustments translations
4. ⏳ Low Stock & Expiring alerts translations

### Phase 4: Procurement Module
**ສະຖານະ:** ⏳ Pending
**ເວລາປະມານການ:** 1 hour

**Tasks:**
1. ⏳ Purchase Requisitions
2. ⏳ Purchase Orders
3. ⏳ Quotations
4. ⏳ Suppliers/Vendors

### Phase 5: Reports & Analytics
**ສະຖານະ:** ⏳ Pending
**ເວລາປະມານການ:** 1 hour

**Tasks:**
1. ⏳ Warehouse Reports
2. ⏳ Inventory Reports
3. ⏳ Stock Valuation
4. ⏳ Movement History

### Phase 6: Quality Assurance
**ສະຖານະ:** ⏳ Pending
**ເວລາປະມານການ:** 2 hours

**Tasks:**
1. ⏳ ກວດທຸກໜ້າໃນລະບົບ
2. ⏳ ກວດການສະກົດຄຳພາສາລາວ
3. ⏳ ກວດຄວາມຖືກຕ້ອງຂອງການແປ
4. ⏳ ກວດ UI/UX ສອງພາສາ
5. ⏳ ສ້າງເອກະສານການແປສຳລັບຜູ້ພັດທະນາ

---

## 📚 ຄູ່ມືການແປ / Translation Guidelines

### 1. ຮູບແບບການແປ / Translation Format

**ຮູບແບບແນະນຳ:**
```blade
<!-- ✅ ດີ: ພາສາລາວເປັນຫຼັກ, ອັງກິດເປັນທາງເລືອກ -->
<h1>{{ t('Warehouses') }}</h1>

<!-- ✅ ດີ: ສະແດງສອງພາສາໃນປ້າຍ/ຟອມ -->
<label>ຊື່ສາງ / Warehouse Name</label>

<!-- ✅ ດີ: ປຸ່ມແບບສອງພາສາ -->
<button>ບັນທຶກ / Save</button>

<!-- ❌ ບໍ່ດີ: Hard-coded text -->
<h1>Warehouses</h1>

<!-- ❌ ບໍ່ດີ: ອັງກິດເປັນຫຼັກ -->
<label>Warehouse Name</label>
```

### 2. ການສະກົດຄຳພາສາລາວ / Lao Spelling

**ຕົວຢ່າງທີ່ຖືກຕ້ອງ:**
- ພະນັກງານ (ບໍ່ແມ່ນ ພະນັກງາຍ)
- ສາງເກັບສິນຄ້າ (ບໍ່ແມ່ນ ສາງເກັບສິນຄາ)
- ຄົງຄັງ (ບໍ່ແມ່ນ ຄົງຄາງ)
- ຈັດການ (ບໍ່ແມ່ນ ຈັດການ)

### 3. Naming Conventions

**Translation Keys:**
```php
// ✅ ດີ: Descriptive keys
'Create Warehouse' => 'ສ້າງສາງໃໝ່'
'Main Warehouse' => 'ສາງຫຼັກ'

// ❌ ບໍ່ດີ: Generic keys
'create' => 'ສ້າງ'
'main' => 'ຫຼັກ'
```

### 4. ການຈັດຮູບແບບ / Formatting

**ໃຊ້ context ໃຫ້ຖືກຕ້ອງ:**
```php
// Navigation
'Warehouses' => 'ສາງເກັບສິນຄ້າ'

// Page Title
'Warehouse Management' => 'ການຈັດການສາງເກັບສິນຄ້າ'

// Button/Action
'Create Warehouse' => 'ສ້າງສາງໃໝ່'
'View Warehouse' => 'ເບິ່ງສາງ'
```

---

## 🎯 ຜົນທີ່ຄາດວ່າຈະໄດ້ / Expected Outcomes

### ເມື່ອສຳເລັດທັງໝົດ:

1. **✅ ພາສາລາວເປັນຫຼັກ 100%**
   - ທຸກໜ້າສະແດງພາສາລາວເປັນຫຼັກ
   - ພາສາອັງກິດເປັນພາສາສະໜັບສະໜູນ

2. **✅ Translation ຄົບຖ້ວນ**
   - ທຸກໂມດູນມີການແປ Lao/English
   - ບໍ່ມີ hard-coded text

3. **✅ ງ່າຍຕໍ່ການບຳລຸງຮັກສາ**
   - ໂຄງສ້າງແບບໂມດູນ
   - ເອກະສານທີ່ຊັດເຈນ
   - ມາດຕະຖານທີ່ເປັນກົງກັນ

4. **✅ ປະສົບການຜູ້ໃຊ້ທີ່ດີ**
   - ພາສາລາວທີ່ຖືກຕ້ອງ
   - ການແປທີ່ສອດຄ່ອງ
   - UI/UX ສອງພາສາທີ່ສະດວກ

---

## 📊 ສະຖິຕິການແປ / Translation Statistics

### ໂມດູນທີ່ມີການແປແລ້ວ:

| Module | Translation Status | Completeness |
|--------|-------------------|--------------|
| HR Management | ✅ Complete | 100% |
| Employees | ✅ Complete | 100% |
| Leave Management | ✅ Complete | 100% |
| Payroll | ✅ Complete | 100% |
| Attendance | ✅ Complete | 100% |
| Performance | ✅ Complete | 100% |
| Recruitment | ✅ Complete | 100% |
| Projects | ✅ Complete | 100% |
| Tasks | ✅ Complete | 100% |
| Assets | ✅ Complete | 100% |
| **Warehouse** | 🟡 **Partial** | **80%** |
| Inventory | ❌ Missing | 0% |
| Stock Movements | ❌ Missing | 0% |
| Stock Adjustments | ❌ Missing | 0% |
| Procurement | ❌ Missing | 0% |
| Reports (Warehouse) | ❌ Missing | 0% |

### ຈຳນວນລວມ:
- **ໂມດູນທັງໝົດ:** 16 modules
- **ສຳເລັດແລ້ວ:** 10 modules (62.5%)
- **ບາງສ່ວນ:** 1 module (Warehouse - 80%)
- **ຍັງບໍ່ທັນສຳເລັດ:** 5 modules (31.25%)

### Translation Keys:
- **ມີແລ້ວໃນ lo/app.php:** ~1,500+ keys
- **ຕ້ອງເພີ່ມສຳລັບ Warehouse:** ~50+ keys
- **ຕ້ອງເພີ່ມສຳລັບ Inventory/Stock:** ~150+ keys
- **ຕ້ອງເພີ່ມສຳລັບ Procurement:** ~100+ keys

---

## 🚀 ການເລີ່ມຕົ້ນໃຊ້ງານ / Getting Started

### ສຳລັບຜູ້ພັດທະນາ:

1. **ເພີ່ມ Translation Key ໃໝ່:**
```php
// resources/lang/lo/app.php
'Your New Key' => 'ການແປພາສາລາວ',

// resources/lang/en/app.php
'Your New Key' => 'English Translation',
```

2. **ໃຊ້ໃນ View:**
```blade
{{ t('Your New Key') }}
```

3. **ກວດສອບການສະແດງຜົນ:**
```bash
# ສະຫຼັບພາສາ
php artisan config:clear
```

---

## 📞 ການຊ່ວຍເຫຼືອ / Support

ຖ້າມີຄຳຖາມກ່ຽວກັບການແປ:
1. ກວດເບິ່ງ `resources/lang/lo/app.php` ກ່ອນ
2. ກວດເບິ່ງ Translation Guidelines ໃນເອກະສານນີ້
3. ຖາມທີມພັດທະນາ

---

**ສະຫຼຸບ / Summary:**
ລະບົບການແປມີພື້ນຖານທີ່ດີແລ້ວ (10/16 modules = 62.5%), ແຕ່ຍັງຕ້ອງເພີ່ມການແປສຳລັບ Warehouse ແລະ Procurement modules ໃຫ້ສຳເລັດ ເພື່ອໃຫ້ລະບົບມີການແປພາສາທີ່ສົມບູນ 100%.

**ຄວາມສຳຄັນ / Priority:**
1. 🔥 **High:** Warehouse Module (80% → 100%)
2. 🔥 **High:** Inventory & Stock Management
3. 🔶 **Medium:** Procurement Module
4. 🔷 **Low:** Refactor to Modular Structure (Optional)

---

**ສ້າງໂດຍ / Created by:** Claude Sonnet 4.5
**ວັນທີ / Date:** 2026-01-13
**Version:** 1.0
