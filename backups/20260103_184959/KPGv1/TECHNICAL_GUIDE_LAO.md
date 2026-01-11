# ຄູ່ມືເຕັກນິກລະບົບ HRM ແລະ Biometric Integration

## 🔧 ສາລະບານເຕັກນິກ
1. [ສະຖາປັດຕະຍະກຳລະບົບ](#ສະຖາປັດຕະຍະກຳລະບົບ)
2. [ໂຄງສ້າງຖານຂໍ້ມູນ](#ໂຄງສ້າງຖານຂໍ້ມູນ)
3. [API Documentation](#api-documentation)
4. [ສິ່ງແວດລ້ອມການພັດທະນາ](#ສິ່ງແວດລ້ອມການພັດທະນາ)
5. [ການປັບແຕ່ງແລະຂະຫຍາຍ](#ການປັບແຕ່ງແລະຂະຫຍາຍ)

---

## ສະຖາປັດຕະຍະກຳລະບົບ

### 🏗️ ໂຄງສ້າງລະບົບ

```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   Frontend  │◄──►│   Backend   │◄──►│  Database   │
│  (Blade)    │    │  (Laravel)  │    │ (SQLite/    │
│             │    │             │    │  MySQL)     │
└─────────────┘    └─────────────┘    └─────────────┘
       ▲                   ▲
       │                   │
       ▼                   ▼
┌─────────────┐    ┌─────────────┐
│   Browser   │    │ Biometric   │
│    Users    │    │  Devices    │
└─────────────┘    └─────────────┘
```

### 📁 ໂຄງສ້າງໄດເລກເທີຣິ

```
ERP/HRM/
├── app/
│   ├── Console/Commands/           # Artisan commands
│   │   └── SyncBiometricDevices.php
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
│       └── BiometricDemoSeeder.php
├── resources/views/              # Blade templates
│   └── biometric-devices/
└── routes/                       # Route definitions
    ├── web.php
    └── api.php
```

### 🔄 Data Flow ການເຮັດວຽກ

#### 1. Biometric Authentication Flow:
```
Device Scan → HTTP Request → BiometricService → Employee Lookup → Attendance Record → Database
```

#### 2. Manual Attendance Flow:
```
Web Form → AttendanceController → Validation → Attendance Model → Database
```

#### 3. Sync Process Flow:
```
Scheduler/Command → BiometricService → Device API → Parse Logs → Create Attendance → Update Stats
```

---

## ໂຄງສ້າງຖານຂໍ້ມູນ

### 📊 ຕາຕະລາງຫຼັກ

#### biometric_devices
```sql
CREATE TABLE biometric_devices (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    device_type VARCHAR(50) DEFAULT 'fingerprint',
    ip_address VARCHAR(45) NOT NULL,
    port INT DEFAULT 4370,
    location VARCHAR(255),
    is_active BOOLEAN DEFAULT true,
    timeout INT DEFAULT 5000,
    settings JSON,
    last_connected_at TIMESTAMP,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### employees (ມີການເພີ່ມ)
```sql
ALTER TABLE employees ADD COLUMN (
    has_biometric BOOLEAN DEFAULT false,
    biometric_device_id BIGINT,
    FOREIGN KEY (biometric_device_id) REFERENCES biometric_devices(id)
);
```

#### attendance (ມີການເພີ່ມ)
```sql
ALTER TABLE attendance ADD COLUMN (
    biometric_device_id BIGINT,
    entry_method VARCHAR(50) DEFAULT 'manual',
    FOREIGN KEY (biometric_device_id) REFERENCES biometric_devices(id)
);
```

### 🔗 ຄວາມສຳພັນຂອງຕາຕະລາງ

```
employees (1) ────┐
                  │
                  ├─── (M) attendance
                  │
                  └─── (1) biometric_devices
                           │
                           └─── (M) attendance
```

### 📝 ຕົວຢ່າງຂໍ້ມູນ

#### Employee Record:
```json
{
    "id": 1,
    "employee_code": "EMP000001", 
    "first_name": "ສົມຊາຍ",
    "last_name": "ພອນວິລາ",
    "has_biometric": true,
    "biometric_device_id": 1
}
```

#### Attendance Record:
```json
{
    "id": 1,
    "employee_id": 1,
    "attendance_date": "2025-08-03",
    "check_in_time": "08:30:00",
    "check_out_time": "17:30:00", 
    "status": "present",
    "entry_method": "biometric",
    "biometric_device_id": 1
}
```

---

## API Documentation

### 🌐 Biometric Device APIs

#### 1. Device Status
```http
GET /api/device/status
```

**Response:**
```json
{
    "status": "online",
    "device_name": "Demo Fingerprint Scanner",
    "firmware_version": "2.1.4",
    "total_users": 150,
    "total_records": 1205
}
```

#### 2. Device Information
```http
GET /api/device/info
```

**Response:**
```json
{
    "device_id": "FPS-001",
    "model": "ZKTeco F18", 
    "serial_number": "FPS2024001",
    "capacity": {
        "fingerprints": 3000,
        "records": 100000
    }
}
```

#### 3. Attendance Logs
```http
GET /api/device/attendance/logs?from=2025-08-01&to=2025-08-03
```

**Response:**
```json
[
    {
        "id": 1,
        "employee_code": "EMP000001",
        "timestamp": "2025-08-03 08:30:00",
        "type": "in",
        "verification_method": "fingerprint"
    }
]
```

#### 4. Enroll Fingerprint
```http
POST /api/device/fingerprint/enroll
Content-Type: application/json

{
    "employee_id": 1,
    "employee_code": "EMP000001", 
    "fingerprint_data": "base64_encoded_data",
    "name": "ສົມຊາຍ ພອນວິລາ"
}
```

### 🔧 Internal Web APIs

#### 1. Test Device Connection
```http
POST /biometric-devices/{id}/test-connection
```

#### 2. Sync Device Logs  
```http
POST /biometric-devices/{id}/sync-logs
```

#### 3. Enroll Employee
```http
POST /biometric-devices/{id}/enroll-employee
Content-Type: application/json

{
    "employee_id": 1,
    "fingerprint_data": "demo_data"
}
```

---

## ສິ່ງແວດລ້ອມການພັດທະນາ

### 🛠️ ການຕັ້ງຄ່າ Development Environment

#### 1. Prerequisites
```bash
# PHP Extensions ທີ່ຕ້ອງການ
php -m | grep -E "(pdo|sqlite|mysql|curl|json|mbstring)"

# Composer
composer --version

# Node.js & NPM
node --version
npm --version
```

#### 2. Environment Configuration
```env
# .env ສຳລັບ Development
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=debug

# Biometric Settings
BIOMETRIC_DEFAULT_TIMEOUT=5000
BIOMETRIC_MAX_RETRY=3
```

#### 3. Development Commands
```bash
# ເປີດ development server
php artisan serve

# ເປີດ asset compilation (auto-reload)
npm run dev

# ເປີດ queue worker
php artisan queue:work

# ເປີດ scheduler (cron jobs)
php artisan schedule:work
```

### 🧪 Testing

#### Unit Tests
```bash
# ແລ່ນ tests
php artisan test

# Test ສະເພາະ feature
php artisan test --filter BiometricTest
```

#### API Testing ດ້ວຍ cURL
```bash
# Test device status
curl -X GET http://localhost:8000/api/device/status

# Test connection  
curl -X POST http://localhost:8000/biometric-devices/1/test-connection \
  -H "X-CSRF-TOKEN: your_token"
```

---

## ການປັບແຕ່ງແລະຂະຫຍາຍ

### 🔧 ການເພີ່ມ Device Type ໃໝ່

#### 1. ອັບເດດ Migration
```php
// database/migrations/add_new_device_types.php
Schema::table('biometric_devices', function (Blueprint $table) {
    $table->enum('device_type', [
        'fingerprint', 'face', 'card', 'iris', 'palm'  // ເພີ່ມໃໝ່
    ])->change();
});
```

#### 2. ອັບເດດ Model Validation
```php
// app/Http/Controllers/BiometricDeviceController.php
$validated = $request->validate([
    'device_type' => 'required|string|in:fingerprint,face,card,iris,palm',
    // ...
]);
```

#### 3. ອັບເດດ Frontend
```html
<!-- resources/views/biometric-devices/create.blade.php -->
<option value="iris">{{ __('Iris Scanner') }}</option>
<option value="palm">{{ __('Palm Reader') }}</option>
```

### 📡 ການເພີ່ມ Protocol ໃໝ່

#### 1. ສ້າງ Protocol Handler
```php
// app/Services/Protocols/ZKTecoProtocol.php
class ZKTecoProtocol implements BiometricProtocolInterface
{
    public function connect($ip, $port) { }
    public function getAttendance() { }
    public function enrollUser() { }
}
```

#### 2. ອັບເດດ BiometricService
```php
// app/Services/BiometricService.php
public function getProtocolHandler(BiometricDevice $device)
{
    switch($device->device_type) {
        case 'zkteco':
            return new ZKTecoProtocol();
        case 'suprema':
            return new SupremaProtocol();
        default:
            return new DefaultHttpProtocol();
    }
}
```

### 🎨 ການປັບແຕ່ງ UI

#### 1. ການເພີ່ມ Dashboard Widget
```php
// app/Http/Controllers/DashboardController.php
public function index()
{
    $biometricStats = [
        'devices_count' => BiometricDevice::count(),
        'online_devices' => BiometricDevice::online()->count(),
        'today_scans' => Attendance::biometricToday()->count()
    ];
    
    return view('dashboard', compact('biometricStats'));
}
```

#### 2. ການສ້າງ Component ໃໝ່
```html
<!-- resources/views/components/device-status-card.blade.php -->
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center">
        <div class="text-2xl {{ $device->isOnline() ? 'text-green-500' : 'text-red-500' }}">
            @if($device->isOnline())
                <i class="bi bi-wifi"></i>
            @else  
                <i class="bi bi-wifi-off"></i>
            @endif
        </div>
        <div class="ml-4">
            <h3 class="font-semibold">{{ $device->name }}</h3>
            <p class="text-gray-600">{{ $device->location }}</p>
        </div>
    </div>
</div>
```

### 📊 ການເພີ່ມ Analytics

#### 1. ສ້າງ Analytics Service
```php
// app/Services/AnalyticsService.php
class AnalyticsService 
{
    public function getAttendanceTrends($days = 30)
    {
        return Attendance::selectRaw('DATE(attendance_date) as date, COUNT(*) as count')
            ->where('attendance_date', '>=', now()->subDays($days))
            ->groupBy('date')
            ->get();
    }
    
    public function getDeviceUsage()
    {
        return BiometricDevice::withCount(['attendances' => function($query) {
            $query->whereDate('attendance_date', today());
        }])->get();
    }
}
```

#### 2. ສ້າງ Chart Component
```html
<!-- resources/views/components/attendance-chart.blade.php -->
<canvas id="attendanceChart"></canvas>
<script>
const ctx = document.getElementById('attendanceChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($dates),
        datasets: [{
            label: 'Attendance Count',
            data: @json($counts),
            borderColor: 'rgb(59, 130, 246)',
            tension: 0.1
        }]
    }
});
</script>
```

### 🔒 ການເພີ່ມ Security Features

#### 1. API Rate Limiting
```php
// app/Http/Kernel.php
protected $routeMiddleware = [
    'biometric_throttle' => \App\Http\Middleware\BiometricThrottle::class,
];

// routes/api.php
Route::middleware(['biometric_throttle:60,1'])->group(function () {
    Route::post('/device/attendance', [BiometricController::class, 'receiveAttendance']);
});
```

#### 2. Device Authentication
```php
// app/Http/Middleware/DeviceAuthentication.php
public function handle($request, Closure $next)
{
    $deviceKey = $request->header('X-Device-Key');
    
    if (!$this->isValidDevice($deviceKey)) {
        return response()->json(['error' => 'Unauthorized device'], 403);
    }
    
    return $next($request);
}
```

### 📅 ການເພີ່ມ Scheduled Tasks

#### 1. ສ້າງ Cron Jobs
```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // Sync ທຸກໆ 5 ນາທີ
    $schedule->command('biometric:sync')
             ->everyFiveMinutes()
             ->withoutOverlapping();
             
    // ກວດສອບ device status ທຸກໆ ຊົ່ວໂມງ
    $schedule->command('biometric:health-check')
             ->hourly();
             
    // Backup ຂໍ້ມູນທຸກມື້
    $schedule->command('backup:create')
             ->daily();
}
```

#### 2. ສ້າງ Health Check Command  
```php
// app/Console/Commands/BiometricHealthCheck.php
class BiometricHealthCheck extends Command
{
    protected $signature = 'biometric:health-check';
    
    public function handle()
    {
        $devices = BiometricDevice::active()->get();
        
        foreach ($devices as $device) {
            $service = new BiometricService($device);
            $result = $service->testConnection($device);
            
            if (!$result['success']) {
                // Send alert notification
                $this->sendAlert($device, $result['message']);
            }
        }
    }
}
```

---

## 🚀 Performance Optimization

### 📈 Database Optimization

#### 1. ເພີ່ມ Indexes
```php
// database/migrations/add_attendance_indexes.php
Schema::table('attendance', function (Blueprint $table) {
    $table->index(['employee_id', 'attendance_date']);
    $table->index(['biometric_device_id', 'attendance_date']);
    $table->index('entry_method');
});
```

#### 2. Query Optimization
```php
// ໃຊ້ Eager Loading
$attendances = Attendance::with(['employee', 'biometricDevice'])
    ->whereDate('attendance_date', today())
    ->get();

// ໃຊ້ Chunking ສຳລັບຂໍ້ມູນຈຳນວນຫຼາຍ
Attendance::chunk(1000, function ($attendances) {
    foreach ($attendances as $attendance) {
        // Process attendance
    }
});
```

### 🎯 Caching Strategy

#### 1. Cache Device Status
```php
// app/Services/BiometricService.php
public function getDeviceStatus(BiometricDevice $device)
{
    return Cache::remember("device_status_{$device->id}", 300, function () use ($device) {
        return $this->testConnection($device);
    });
}
```

#### 2. Cache Daily Stats
```php
// app/Http/Controllers/DashboardController.php
public function getTodayStats()
{
    return Cache::remember('today_attendance_stats', 600, function () {
        return [
            'present' => Attendance::whereDate('attendance_date', today())->where('status', 'present')->count(),
            'late' => Attendance::whereDate('attendance_date', today())->where('status', 'late')->count(),
            // ...
        ];
    });
}
```

---

## 🔍 Monitoring ແລະ Logging

### 📊 Application Monitoring

#### 1. Custom Log Channels
```php
// config/logging.php
'channels' => [
    'biometric' => [
        'driver' => 'single',
        'path' => storage_path('logs/biometric.log'),
        'level' => env('LOG_LEVEL', 'debug'),
    ],
];

// ການນຳໃຊ້
Log::channel('biometric')->info('Device connected', ['device_id' => $device->id]);
```

#### 2. Health Check Endpoints
```php
// routes/web.php
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'database' => DB::connection()->getPdo() ? 'connected' : 'disconnected',
        'cache' => Cache::has('health_check') ? 'working' : 'not_working',
        'devices_online' => BiometricDevice::online()->count(),
    ]);
});
```

---

*ຄູ່ມືເຕັກນິກນີ້ອັບເດດຄັ້ງສຸດທ້າຍ: ສິງຫາ 2025*
*ເວີຊັ້ນລະບົບ: 1.0.0*