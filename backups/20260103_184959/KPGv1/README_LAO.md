# ລະບົບ HRM ແລະ Biometric Integration

> ລະບົບຈັດການຊັບພະຍາກອນມະນຸດແບບຄົບຖ້ວນ ພ້ອມການເຊື່ອມຕໍ່ເຄື່ອງສະແກນລາຍນີວມື

## 🌟 ພາບລວມ

ລະບົບນີ້ເປັນການພັດທະນາລະບົບ HRM (Human Resource Management) ທີ່ທັນສະໄໝ ດ້ວຍ Laravel Framework ພ້ອມການເຊື່ອມຕໍ່ເຄື່ອງສະແກນລາຍນີວມືເພື່ອບັນທຶກເວລາເຂົ້າ-ອອກແບບອັດຕະໂນມັດ

## 🎯 ຈຸດເດັ່ນ

- ✅ **ຈັດການພະນັກງານ** - ບັນທຶກຂໍ້ມູນພະນັກງານແບບຄົບຖ້ວນ
- ✅ **Biometric Integration** - ເຊື່ອມຕໍ່ເຄື່ອງສະແກນລາຍນີວມື
- ✅ **Auto Attendance** - ບັນທຶກເວລາເຂົ້າ-ອອກອັດຕະໂນມັດ
- ✅ **Real-time Dashboard** - ເບິ່ງສະຖິຕິແບບ Real-time
- ✅ **Multi-device Support** - ຮອງຮັບຫຼາຍເຄື່ອງພ້ອມກັນ
- ✅ **Reports & Analytics** - ລາຍງານແລະການວິເຄາະຂໍ້ມູນ
- ✅ **Responsive Design** - ໃຊ້ງານໄດ້ທຸກອຸປະກອນ

## 📸 ຮູບຕົວຢ່າງ

### Dashboard
![Dashboard](https://via.placeholder.com/800x400?text=HRM+Dashboard)

### Biometric Device Management
![Devices](https://via.placeholder.com/800x400?text=Biometric+Devices)

### Attendance Records
![Attendance](https://via.placeholder.com/800x400?text=Attendance+Records)

## 🚀 ການເລີ່ມຕົ້ນໄວ

### ຄວາມຕ້ອງການລະບົບ

- PHP 8.1+
- Composer
- Node.js & NPM
- MySQL 8.0+ ຫຼື SQLite
- Web Server (Apache/Nginx)

### ການຕິດຕັ້ງ

1. **Clone Project**
   ```bash
   git clone [repository-url]
   cd ERP/HRM
   ```

2. **ຕິດຕັ້ງ Dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **ຕັ້ງຄ່າ Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **ສ້າງຖານຂໍ້ມູນ**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan db:seed --class=BiometricDemoSeeder
   ```

5. **ເປີດລະບົບ**
   ```bash
   php artisan serve
   ```

6. **ເຂົ້າໃຊ້ລະບົບ**
   - URL: http://localhost:8000
   - Email: admin@hrm.com
   - Password: password123

## 📊 ຄຸນສົມບັດຫຼັກ

### 👥 ການຈັດການພະນັກງານ
- ບັນທຶກຂໍ້ມູນສ່ວນຕົວແລະການເຮັດວຽກ
- ຈັດການພະແນກແລະຕຳແໜ່ງ
- ລະບົບສິດທິການເຂົ້າເຖິງ
- ການຄົ້ນຫາແລະກັ່ນຕອງ

### 🔐 ລະບົບ Biometric
- ຮອງຮັບເຄື່ອງສະແກນຫຼາຍປະເພດ (ລາຍນີວມື, ໜ້າ, ບັດ)
- ການຕັ້ງຄ່າ IP/Port ທີ່ຍືດຫຍຸ່ນ
- ການທົດສອບການເຊື່ອມຕໍ່ Real-time
- ລະບົບ Auto-sync ຂໍ້ມູນ
- ການຈັດການຜູ້ໃຊ້ໃນເຄື່ອງ

### ⏰ ບັນທຶກເວລາເຂົ້າ-ອອກ
- ບັນທຶກແບບ Manual ແລະ Biometric
- ຄຳນວນຊົ່ວໂມງການເຮັດວຽກອັດຕະໂນມັດ
- ຕິດຕາມການມາຊ້າແລະການລາ
- ລະບົບໂອເວີໄທມ໌
- ສະຖິຕິແລະກາຟ

### 📈 ລາຍງານແລະວິເຄາະ
- Dashboard ແບບ Real-time
- ລາຍງານການມາເຮັດວຽກ
- ສົ່ງອອກຂໍ້ມູນ CSV/PDF
- ສະຖິຕິຕາມພະແນກ
- ການວິເຄາະແນວໂນ້ມ

## 🏗️ ໂຄງສ້າງເຕັກນິກ

### Backend
- **Framework**: Laravel 10
- **Database**: SQLite/MySQL
- **API**: RESTful APIs
- **Authentication**: Laravel Sanctum
- **Queue**: Redis/Database

### Frontend  
- **Template Engine**: Blade
- **CSS Framework**: Tailwind CSS
- **JavaScript**: Vanilla JS + Alpine.js
- **Icons**: Bootstrap Icons
- **Charts**: Chart.js

### Biometric Integration
- **Protocol**: HTTP/REST API
- **Data Format**: JSON
- **Authentication**: Device-based tokens
- **Sync Method**: Real-time + Scheduled

## 📁 ໂຄງສ້າງໂຟນເດີ

```
ERP/HRM/
├── app/
│   ├── Console/Commands/          # Artisan commands
│   ├── Http/Controllers/          # Controllers
│   │   ├── BiometricDeviceController.php
│   │   ├── AttendanceController.php
│   │   └── Api/BiometricController.php
│   ├── Models/                    # Eloquent models
│   │   ├── BiometricDevice.php
│   │   ├── Employee.php
│   │   └── Attendance.php
│   └── Services/                  # Business logic
│       └── BiometricService.php
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Demo data
├── resources/
│   ├── views/                    # Blade templates
│   │   ├── biometric-devices/
│   │   ├── attendance/
│   │   └── employees/
│   ├── css/                      # Stylesheets
│   └── js/                       # JavaScript
├── routes/
│   ├── web.php                   # Web routes
│   └── api.php                   # API routes
└── public/                       # Public assets
```

## 🔧 API Endpoints

### Device Management
```http
GET    /api/device/status              # ສະຖານະເຄື່ອງ
GET    /api/device/info                # ຂໍ້ມູນເຄື່ອງ
GET    /api/device/attendance/logs     # Attendance logs
POST   /api/device/fingerprint/enroll  # ລົງທະບຽນລາຍນີວມື
DELETE /api/device/fingerprint/{code}  # ລຶບລາຍນີວມື
```

### Web APIs
```http
POST   /biometric-devices/{id}/test-connection  # ທົດສອບການເຊື່ອມຕໍ່
POST   /biometric-devices/{id}/sync-logs        # Sync ຂໍ້ມູນ
POST   /biometric-devices/{id}/enroll-employee  # ລົງທະບຽນພະນັກງານ
```

## 🎛️ ການຕັ້ງຄ່າ

### Environment Variables
```env
# Database
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite

# Biometric Settings
BIOMETRIC_DEFAULT_TIMEOUT=5000
BIOMETRIC_MAX_RETRY=3
BIOMETRIC_SYNC_INTERVAL=300

# Cache
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### Device Configuration
```json
{
    "name": "Main Entrance Scanner",
    "device_type": "fingerprint",
    "ip_address": "192.168.1.100",
    "port": 4370,
    "timeout": 5000,
    "settings": {
        "auto_sync": true,
        "sync_interval": 300,
        "quality_threshold": 80
    }
}
```

## 📚 ເອກະສານ

- 📖 [ຄູ່ມືການນຳໃຊ້](USER_MANUAL_LAO.md) - ສຳລັບຜູ້ໃຊ້ທົ່ວໄປ
- 🔧 [ຄູ່ມືເຕັກນິກ](TECHNICAL_GUIDE_LAO.md) - ສຳລັບນັກພັດທະນາ
- 🗄️ [Database Schema](database/schema.sql) - ໂຄງສ້າງຖານຂໍ້ມູນ

## 🧪 ການທົດສອບ

### ຂໍ້ມູນ Demo
ລະບົບມາພ້ອມກັບຂໍ້ມູນ Demo:
- 3 ເຄື່ອງສະແກນຕົວຢ່າງ
- 8 ພະນັກງານທີ່ລົງທະບຽນແລ້ວ  
- 48+ ບັນທຶກເວລາໃນ 30 ມື້ຜ່ານມາ

### Command Line Testing
```bash
# ທົດສອບການເຊື່ອມຕໍ່ເຄື່ອງ
php artisan biometric:sync --device-id=1

# ສ້າງຂໍ້ມູນເພີ່ມ
php artisan db:seed --class=BiometricDemoSeeder

# ກວດສອບສະຖານະລະບົບ
php artisan queue:work
```

## 🔄 ການ Sync ຂໍ້ມູນ

### Automatic Sync
ລະບົບສາມາດ sync ຂໍ້ມູນອັດຕະໂນມັດດ້ວຍ:
- **Real-time**: ເມື່ອມີການສະແກນໃໝ່
- **Scheduled**: ທຸກໆ 5 ນາທີ (ຕັ້ງຄ່າໄດ້)
- **Manual**: ຜ່ານ Web interface

### Sync Process
1. ເຊື່ອມຕໍ່ເຄື່ອງສະແກນ
2. ດຶງ attendance logs
3. ຈັບຄູ່ກັບພະນັກງານ
4. ສ້າງ attendance records  
5. ອັບເດດສະຖິຕິ

## 🛡️ ຄວາມປອດໄພ

### Security Features
- ✅ CSRF Protection
- ✅ SQL Injection Prevention  
- ✅ XSS Protection
- ✅ Rate Limiting
- ✅ Device Authentication
- ✅ Session Management

### Best Practices
- ການຝຶກ permissions ຕາມ roles
- ການ encrypt sensitive data
- ການ audit logs
- ການ backup ຂໍ້ມູນສະຫມຳ

## 📱 Responsive Design

ລະບົບສາມາດໃຊ້ງານໄດ້ຢ່າງເຕັມປະສິດທິພາບໃນ:
- 💻 Desktop (1920x1080+)
- 💻 Laptop (1366x768+)
- 📱 Tablet (768x1024)
- 📱 Mobile (375x667+)

## 🔍 ການ Troubleshooting

### ບັນຫາທົ່ວໄປ

#### ເຄື່ອງສະແກນເຊື່ອມຕໍ່ບໍ່ໄດ້
```bash
# ກວດສອບ network connectivity
ping 192.168.1.100

# ກວດສອບ port
telnet 192.168.1.100 4370

# ກວດສອບ logs
tail -f storage/logs/biometric.log
```

#### Database ມີບັນຫາ
```bash
# ສ້າງ database ໃໝ່
php artisan migrate:fresh
php artisan db:seed
```

## 🤝 ການມີສ່ວນຮ່ວມ

### Development Workflow
1. Fork repository
2. ສ້າງ feature branch
3. ຂຽນ code + tests
4. Submit pull request

### Coding Standards
- PSR-12 Coding Standards
- Laravel Best Practices
- Comment ເປັນພາສາລາວ/ອັງກິດ
- Git commit messages ເປັນອັງກິດ

## 📞 ການສະໜັບສະໜູນ

### ຊ່ອງທາງຕິດຕໍ່
- 📧 Email: support@hrm-lao.com
- 💬 Telegram: @hrm_support
- 📞 Phone: +856 20 XXXX XXXX

### ຊ່ວງເວລາບໍລິການ
- ວັນຈັນ - ວັນສຸກ: 08:00 - 17:00
- ວັນເສົາ: 08:00 - 12:00
- ວັນອາທິດ: ປິດບໍລິການ

## 📄 License

ໂຄງການນີ້ໃຊ້ license [MIT License](LICENSE)

## 🙏 ຂອບໃຈ

ຂອບໃຈຕໍ່:
- Laravel Community
- Tailwind CSS Team  
- Bootstrap Icons
- ແລະນັກພັດທະນາທຸກທ່ານ

---

<div align="center">
  <strong>🚀 ພັດທະນາດ້ວຍ ❤️ ໃນ ພ.ດ.ປ. ລາວ</strong>
</div>