# ຄູ່ມືການນຳໃຊ້ລະບົບ HRM ແລະ Biometric

## 📖 ສາລະບານ
1. [ພາບລວມລະບົບ](#ພາບລວມລະບົບ)
2. [ການຕິດຕັ້ງແລະເຕືອນມ](#ການຕິດຕັ້ງແລະເຕືອນມ)
3. [ການເຂົ້າໃຊ້ລະບົບ](#ການເຂົ້າໃຊ້ລະບົບ)
4. [ການຈັດການພະນັກງານ](#ການຈັດການພະນັກງານ)
5. [ການຈັດການເຄື່ອງສະແກນລາຍນີວມື](#ການຈັດການເຄື່ອງສະແກນລາຍນີວມື)
6. [ລະບົບບັນທຶກເວລາເຂົ້າ-ອອກ](#ລະບົບບັນທຶກເວລາເຂົ້າ-ອອກ)
7. [ລາຍງານແລະສະຖິຕິ](#ລາຍງານແລະສະຖິຕິ)
8. [ການແກ້ໄຂບັນຫາ](#ການແກ້ໄຂບັນຫາ)

---

## ພາບລວມລະບົບ

### 🎯 ຈຸດປະສົງ
ລະບົບ HRM (Human Resource Management) ພ້ອມ Biometric Integration ແມ່ນລະບົບຈັດການຊັບພະຍາກອນມະນຸດ ທີ່ສາມາດ:
- ຈັດການຂໍ້ມູນພະນັກງານ
- ບັນທຶກເວລາເຂົ້າ-ອອກດ້ວຍເຄື່ອງສະແກນລາຍນີວມື
- ຕິດຕາມການມາເຮັດວຽກ
- ສ້າງລາຍງານຕ່າງໆ

### 🔧 ຄຸນສົມບັດຫຼັກ
- **ຈັດການພະນັກງານ**: ເພີ່ມ, ແກ້ໄຂ, ລຶບຂໍ້ມູນພະນັກງານ
- **Biometric Integration**: ເຊື່ອມຕໍ່ເຄື່ອງສະແກນລາຍນີວມື
- **ລະບົບເວລາເຂົ້າ-ອອກ**: ບັນທຶກເວລາອັດຕະໂນມັດ
- **ລາຍງານ**: ສ້າງລາຍງານການມາເຮັດວຽກ
- **Dashboard**: ເບິ່ງສະຖິຕິແບບ Real-time

---

## ການຕິດຕັ້ງແລະເຕືອນມ

### 📋 ຄວາມຕ້ອງການລະບົບ
- PHP 8.1+ 
- MySQL 8.0+ ຫຼື SQLite
- Composer
- Node.js & NPM
- XAMPP ຫຼື Laravel Valet

### 🚀 ຂັ້ນຕອນການຕິດຕັ້ງ

#### 1. ດາວໂຫລດ Project
```bash
git clone [repository-url]
cd ERP/HRM
```

#### 2. ຕິດຕັ້ງ Dependencies
```bash
# ຕິດຕັ້ງ PHP packages
composer install

# ຕິດຕັ້ງ JavaScript packages  
npm install
npm run build
```

#### 3. ສ້າງ Environment File
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. ຕັ້ງຄ່າຖານຂໍ້ມູນ
ແກ້ໄຂ `.env` file:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# ຫຼື ສຳລັບ MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hrm_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### 5. ສ້າງຖານຂໍ້ມູນ
```bash
# ສ້າງ database tables
php artisan migrate

# ເພີ່ມຂໍ້ມູນຕົວຢ່າງ
php artisan db:seed
php artisan db:seed --class=BiometricDemoSeeder
```

#### 6. ເປີດລະບົບ
```bash
php artisan serve
```
ເຂົ້າໃຊ້ທີ່: http://localhost:8000

---

## ການເຂົ້າໃຊ້ລະບົບ

### 🔐 ການເຂົ້າສູ່ລະບົບ

#### ຂໍ້ມູນເຂົ້າສູ່ລະບົບເລີ່ມຕົ້ນ:
- **Email**: admin@hrm.com
- **Password**: password123

#### ຂັ້ນຕອນການເຂົ້າສູ່ລະບົບ:
1. ເປີດເວັບໄຊທ໌ http://localhost:8000
2. ໃສ່ email ແລະ password
3. ຄລິກ "ເຂົ້າສູ່ລະບົບ"
4. ລະບົບຈະນຳໄປໜ້າ Dashboard

### 🏠 ໜ້າ Dashboard
ໜ້າ Dashboard ສະແດງ:
- **ສະຖິຕິພະນັກງານ**: ຈຳນວນພະນັກງານທັງໝົດ
- **ການມາເຮັດວຽກມື້ນີ້**: Present, Late, Absent
- **ສະຖິຕິ Biometric**: ການເຂົ້າຜ່ານເຄື່ອງສະແກນ
- **ແຈ້ງເຕືອນ**: ເຫດການສຳຄັນ

---

## ການຈັດການພະນັກງານ

### 👥 ການເພີ່ມພະນັກງານໃໝ່

#### 1. ເຂົ້າສູ່ໜ້າພະນັກງານ
- ຄລິກ "Employees" ໃນ sidebar
- ຄລິກ "Add Employee" 

#### 2. ກື່ນຂໍ້ມູນພື້ນຖານ
- **ຊື່**: ຊື່ແລະນາມສະກຸນ
- **ເບີໂທ**: ເບີໂທຕິດຕໍ່
- **Email**: ອີເມວ (ເປັນ optional)
- **ທີ່ຢູ່**: ທີ່ຢູ່ປັດຈຸບັນ

#### 3. ຂໍ້ມູນການເຮັດວຽກ
- **ລະຫັດພະນັກງານ**: ລະບົບສ້າງອັດຕະໂນມັດ
- **ພະແນກ**: ເລືອກພະແນກ
- **ຕຳແໜ່ງ**: ຕຳແໜ່ງງານ
- **ວັນທີເລີ່ມເຮັດວຽກ**: ວັນທີເຂົ້າມາເຮັດວຽກ
- **ເງິນເດືອນ**: ຈຳນວນເງິນເດືອນ

#### 4. ບັນທຶກຂໍ້ມູນ
- ກວດສອບຂໍ້ມູນ
- ຄລິກ "Create Employee"

### ✏️ ການແກ້ໄຂຂໍ້ມູນພະນັກງານ
1. ໄປທີ່ລາຍຊື່ພະນັກງານ
2. ຄລິກ "Edit" ຂ້າງຊື່ພະນັກງານ
3. ແກ້ໄຂຂໍ້ມູນທີ່ຕ້ອງການ
4. ຄລິກ "Update Employee"

### 🗑️ ການລຶບພະນັກງານ
1. ໄປທີ່ລາຍລະອຽດພະນັກງານ
2. ຄລິກ "Edit"
3. ເລື່ອນລົງລຸ່ມສຸດ
4. ຄລິກ "Delete Employee" (ສີແດງ)
5. Confirm ການລຶບ

---

## ການຈັດການເຄື່ອງສະແກນລາຍນີວມື

### 🔧 ການເພີ່ມເຄື່ອງສະແກນໃໝ່

#### 1. ເຂົ້າສູ່ໜ້າ Biometric Devices
- ຄລິກ "Biometric Devices" ໃນ sidebar
- ຄລິກ "Add Device"

#### 2. ຕື່ມຂໍ້ມູນເຄື່ອງ
- **ຊື່ເຄື່ອງ**: ຊື່ເຮີ້ນຂອງເຄື່ອງ (ເຊັ່ນ: Main Entrance Scanner)
- **ປະເພດເຄື່ອງ**: ເລືອກ Fingerprint, Face, ຫຼື Card
- **IP Address**: ທີ່ຢູ່ IP ຂອງເຄື່ອງ (ເຊັ່ນ: 192.168.1.100)
- **Port**: Port ການເຊື່ອມຕໍ່ (ປົກກະຕິ: 4370)
- **ສະຖານທີ່**: ຕຳແໜ່ງຂອງເຄື່ອງ (ເຊັ່ນ: ປະຕູຫຼັກ)
- **Timeout**: ເວລາລໍຖ້າ (milliseconds)

#### 3. ການຕັ້ງຄ່າ
- ✅ ເປີດການໃຊ້ງານ (Enable device)
- ໃສ່ຄຳອະທິບາຍ (ເປັນ optional)

#### 4. ບັນທຶກ
- ຄລິກ "Create Device"

### 🧪 ການທົດສອບການເຊື່ອມຕໍ່

#### 1. ເຂົ້າສູ່ລາຍລະອຽດເຄື່ອງ
- ຄລິກເຄື່ອງທີ່ຕ້ອງການທົດສອບ

#### 2. ທົດສອບການເຊື່ອມຕໍ່
- ຄລິກ "Test Connection"
- ລໍຖ້າຜົນລັບ
- ຖ້າສຳເລັດ: ສະແດງ "Connection successful!"
- ຖ້າລົ້ມເຫລວ: ແສດງຂໍ້ຜິດພາດ

### 👤 ການລົງທະບຽນພະນັກງານກັບເຄື່ອງສະແກນ

#### 1. ໄປທີ່ໜ້າລາຍລະອຽດເຄື່ອງ
- ຄລິກເຄື່ອງທີ່ຕ້ອງການ

#### 2. ລົງທະບຽນພະນັກງານ
- ໃນພາກ "Employee Management"
- ເລືອກພະນັກງານຈາກ dropdown
- ໃສ່ຂໍ້ມູນ fingerprint (ສຳລັບ demo ໃສ່ຂໍ້ຄວາມໃດໆ)
- ຄລິກ "Enroll Fingerprint"

#### 3. ການລຶບພະນັກງານອອກຈາກເຄື່ອງ
- ເລືອກພະນັກງານທີ່ລົງທະບຽນແລ້ວ
- ຄລິກ "Remove Fingerprint"
- Confirm ການລຶບ

### 🔄 ການ Sync ຂໍ້ມູນ

#### ການ Sync ແບບ Manual
1. ເຂົ້າໜ້າລາຍລະອຽດເຄື່ອງ
2. ຄລິກ "Sync Logs" 
3. ລໍຖ້າການດຳເນີນການ
4. ລະບົບຈະສະແດງຈຳນວນຂໍ້ມູນທີ່ sync ໄດ້

#### ການ Sync ແບບ Command Line
```bash
# Sync ທຸກເຄື່ອງ
php artisan biometric:sync

# Sync ເຄື່ອງສະເພາະ
php artisan biometric:sync --device-id=1
```

---

## ລະບົບບັນທຶກເວລາເຂົ້າ-ອອກ

### 📊 ການເບິ່ງຂໍ້ມູນການມາເຮັດວຽກ

#### 1. ເຂົ້າໜ້າ Attendance
- ຄລິກ "Attendance Records" ໃນ sidebar

#### 2. ສະຖິຕິມື້ນີ້
ໜ້າຈະສະແດງ Stats cards:
- **Present Today**: ຄົນມານອນມື້ນີ້
- **Absent Today**: ຄົນຂາດເຮັດວຽກ
- **Late Arrivals**: ຄົນມາຊ້າ
- **On Leave**: ຄົນລາພັກ

#### 3. Biometric Activity Today
- **Biometric Check-ins**: ການເຂົ້າຜ່ານ biometric ມື້ນີ້
- **Online Devices**: ເຄື່ອງທີ່ເຊື່ອມຕໍ່ຢູ່
- **Enrolled Users**: ຈຳນວນຜູ້ໃຊ້ລົງທະບຽນ

### 🔍 ການຄົ້ນຫາແລະຕອງຂໍ້ມູນ

#### 1. ການຕອງຕາມວັນທີ
- ເລືອກວັນທີໃນ Date picker
- ຄລິກ "Search"

#### 2. ການຕອງຕາມພະແນກ
- ເລືອກພະແນກຈາກ dropdown
- ລະບົບຈະສະແດງພະນັກງານໃນພະແນກນັ້ນ

#### 3. ການຕອງຕາມສະຖານະ
- ເລືອກສະຖານະ: Present, Late, Absent, ແລະອື່ນໆ

### ✏️ ການເພີ່ມ/ແກ້ໄຂບັນທຶກເວລາແບບ Manual

#### ການເພີ່ມໃໝ່:
1. ຄລິກ "Add Attendance"
2. ເລືອກພະນັກງານ
3. ເລືອກວັນທີ
4. ໃສ່ເວລາເຂົ້າ-ອອກ
5. ເລືອກສະຖານະ
6. ຄລິກ "Create"

#### ການແກ້ໄຂ:
1. ຄລິກ "Edit" ຂ້າງບັນທຶກ
2. ແກ້ໄຂຂໍ້ມູນ
3. ຄລິກ "Update"

---

## ລາຍງານແລະສະຖິຕິ

### 📈 ການສ້າງລາຍງານ

#### 1. ເຂົ້າໜ້າ Reports
- ຄລິກ "Reports" ໃນ sidebar

#### 2. ປະເພດລາຍງານ
- **Employee Reports**: ລາຍງານພະນັກງານ
- **Attendance Reports**: ລາຍງານການມາເຮັດວຽກ
- **Payroll Reports**: ລາຍງານເງິນເດືອນ
- **Leave Reports**: ລາຍງານການລາ

#### 3. ການກຳນົດໄລຍະເວລາ
- ເລືອກວັນທີເລີ່ມຕົ້ນ
- ເລືອກວັນທີສິ້ນສຸດ
- ເລືອກພະແນກ (ຖ້າຕ້ອງການ)

#### 4. ການ Export ຂໍ້ມູນ
- ຄລິກ "Generate Report"
- ເລືອກຮູບແບບ: CSV, PDF
- ດາວໂຫລດໄຟລ໌

### 📊 Dashboard Analytics

#### ຂໍ້ມູນທີ່ສະແດງ:
- **ກາຟທຸກມື້**: ຈຳນວນຄົນມາເຮັດວຽກ
- **ອັດຕາການມາເຮັດວຽກ**: ເປີເຊັນ
- **ເວລາເລີ່ມງານສະເລ່ຍ**: ເວລາສະເລ່ຍທີ່ມາເຮັດວຽກ
- **ໂອເວີໄທມ໌**: ຊົ່ວໂມງເກີນ

---

## ການແກ້ໄຂບັນຫາ

### ❌ ບັນຫາທົ່ວໄປ

#### 1. ລະບົບເຂົ້າບໍ່ໄດ້
**ສາເຫດ:**
- Email/Password ຜິດ
- ບັນຊີຖືກປິດການນໍາໃຊ້

**ວິທີແກ້:**
```bash
# ສ້າງ user ໃໝ່
php artisan tinker
User::create([
    'name' => 'Admin',
    'email' => 'admin@test.com', 
    'password' => bcrypt('password123'),
    'is_active' => true
]);
```

#### 2. ເຄື່ອງສະແກນເຊື່ອມຕໍ່ບໍ່ໄດ້
**ການກວດສອບ:**
- ກວດ IP Address
- ກວດ Port ວ່າເປີດຢູ່ບໍ່
- ກວດ network connectivity

**ວິທີແກ້:**
- ໃຊ້ IP Address ທີ່ຖືກຕ້ອງ
- ກວດສອບ firewall settings

#### 3. Database Error
**ສາເຫດ:**
- Connection ຜິດພາດ
- Tables ບໍ່ມີ

**ວິທີແກ້:**
```bash
# ສ້າງ database ໃໝ່
php artisan migrate:fresh
php artisan db:seed
```

#### 4. ຂໍ້ມູນ Demo ບໍ່ມີ
**ວິທີແກ້:**
```bash
# ເພີ່ມຂໍ້ມູນ demo
php artisan db:seed --class=BiometricDemoSeeder
```

### 🛠️ ການບຳລຸງຮັກສາ

#### ການສຳຮອງຂໍ້ມູນ:
```bash
# SQLite
cp database/database.sqlite backup_$(date +%Y%m%d).sqlite

# MySQL  
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql
```

#### ການອັບເດດລະບົບ:
```bash
git pull origin main
composer install
npm install && npm run build
php artisan migrate
```

#### ການເຄຼຍຂໍ້ມູນ Cache:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 🆘 ການຕິດຕໍ່ສະໜັບສະໜູນ

### ກໍລະນີຕ້ອງການຄວາມຊ່ວຍເຫຼືອ:
1. **ບັນຫາທາງເຕັກນິກ**: ອ່ານ error logs ໃນ `storage/logs/laravel.log`
2. **ການຝຶກອົບຮົມ**: ຕິດຕໍ່ IT Support
3. **ການແກ້ໄຂ Bug**: ສ້າງ Issue ໃນ GitHub repository

### ໄຟລ໌ Logs ສຳຄັນ:
- `storage/logs/laravel.log` - Error logs
- `storage/logs/biometric.log` - Biometric device logs 
- `.env` - Configuration file

---

## 📚 ຊັບພະຍາກອນເພີ່ມເຕີມ

### ເອກະສານອ້າງອີງ:
- [Laravel Documentation](https://laravel.com/docs)
- [PHP Manual](https://www.php.net/manual)
- [MySQL Documentation](https://dev.mysql.com/doc)

### ວີດິໂອແນະນຳ:
- ການຕິດຕັ້ງລະບົບ
- ການໃຊ້ງານພື້ນຖານ  
- ການຕັ້ງຄ່າ Biometric

---

*ຄູ່ມືນີ້ອັບເດດຄັ້ງສຸດທ້າຍ: ສິງຫາ 2025*
*ເວີຊັ້ນລະບົບ: 1.0.0*