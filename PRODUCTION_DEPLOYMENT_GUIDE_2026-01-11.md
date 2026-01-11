# ຄູ່ມືການນຳໃຊ້ລະບົບ Production - ERP Khamphay
**ວັນທີ່:** 11 ມັງກອນ 2026
**ສະບັບ:** 1.0
**ສະຖານະ:** ພ້ອມສຳລັບ Production (80%)

---

## 📋 ສາລະບານ

1. [ຄວາມພ້ອມລະບົບ](#ຄວາມພ້ອມລະບົບ)
2. [ຂໍ້ກຳນົດລະບົບ](#ຂໍ້ກຳນົດລະບົບ)
3. [ການຕິດຕັ້ງກ່ອນນຳໃຊ້](#ການຕິດຕັ້ງກ່ອນນຳໃຊ້)
4. [ການຕັ້ງຄ່າຖານຂໍ້ມູນ](#ການຕັ້ງຄ່າຖານຂໍ້ມູນ)
5. [ການຕັ້ງຄ່າ Environment](#ການຕັ້ງຄ່າ-environment)
6. [ການຕັ້ງຄ່າຄວາມປອດໄພ](#ການຕັ້ງຄ່າຄວາມປອດໄພ)
7. [ການນຳໃຊ້ລະບົບ](#ການນຳໃຊ້ລະບົບ)
8. [ການກວດສອບຫຼັງນຳໃຊ້](#ການກວດສອບຫຼັງນຳໃຊ້)
9. [ການບຳລຸງຮັກສາ](#ການບຳລຸງຮັກສາ)
10. [ການແກ້ໄຂບັນຫາ](#ການແກ້ໄຂບັນຫາ)

---

## ✅ ຄວາມພ້ອມລະບົບ

### ສິ່ງທີ່ສຳເລັດແລ້ວ (80%)

#### Phase 1: ການແກ້ໄຂຄວາມປອດໄພ ✅
- [x] ຕັ້ງລະຫັດຜ່ານຖານຂໍ້ມູນ
- [x] ລຶບໄຟລ໌ຊໍ້າກັນ ແລະ SQL backups ທີ່ບໍ່ປອດໄພ
- [x] ແກ້ໄຂ Foreign Key ຊໍ້າກັນໃນ migrations
- [x] ສ້າງຕາຕະລາງ employee_trainings
- [x] ຕັ້ງຄ່າອີເມວ (Mailtrap ສຳລັບ development)
- [x] ເພີ່ມ Database Indexes (16 indexes)
- [x] ເປີດໃຊ້ Strict Mode
- [x] ຫຼຸດ Session timeout ເປັນ 2 ຊົ່ວໂມງ

#### Phase 2: ການປັບປຸງຄວາມປອດໄພ ✅
- [x] Password Policy Validation
- [x] Account Lockout (Rate Limiting)
- [x] Health Check Endpoint

#### Phase 3: ການຕັ້ງຄ່າລະບົບ ✅
- [x] Git Version Control
- [x] HTTPS Redirect Middleware
- [x] Log Rotation Configuration

### ສິ່ງທີ່ຍັງຕ້ອງເຮັດ (20%)

#### ຄວາມສຳຄັນສູງ (ຈຳເປັນກ່ອນ Production)
- [ ] **ຕັ້ງຄ່າ SSL/TLS Certificate** - ສຳລັບ HTTPS
- [ ] **ຕັ້ງຄ່າ Production SMTP** - ອີເມວຈິງ (ບໍ່ໃຊ້ Mailtrap)
- [ ] **ທົດສອບ Backup Restore** - ຢ່າງໜ້ອຍ 1 ຄັ້ງ
- [ ] **ຕັ້ງລະຫັດຜ່ານ MySQL** - ດ້ວຍຄໍາສັ່ງ SQL
- [ ] **ປ່ຽນ APP_DEBUG=false** - ປ້ອງກັນເປີດເຜີຍຂໍ້ມູນ

#### ແນະນຳ (ປັບປຸງຄວາມປອດໄພ)
- [ ] MFA/2FA Implementation
- [ ] Sensitive Data Encryption
- [ ] Security Penetration Testing
- [ ] Load Testing

---

## 🖥️ ຂໍ້ກຳນົດລະບົບ

### Server Requirements

#### ຂໍ້ກຳນົດຂັ້ນຕ່ຳ
```
OS: Ubuntu 22.04 LTS / CentOS 8+ / Debian 11+
CPU: 2 cores @ 2.4 GHz
RAM: 4 GB
Storage: 50 GB SSD
Network: 100 Mbps
```

#### ແນະນຳສຳລັບ Production
```
OS: Ubuntu 22.04 LTS (Long Term Support)
CPU: 4 cores @ 3.0 GHz
RAM: 8 GB
Storage: 100 GB SSD (with RAID 1)
Network: 1 Gbps
Backup Storage: 500 GB (off-site)
```

### Software Stack

```bash
# Web Server
Nginx 1.22+ OR Apache 2.4+

# Application
PHP 8.3+
Composer 2.6+

# Database
MySQL 8.0+ OR MariaDB 10.6+

# Cache & Queue (ແນະນຳ)
Redis 7.0+

# Process Manager
Supervisor (ສຳລັບ queue workers)

# SSL Certificate
Let's Encrypt (ຟຣີ) OR Commercial SSL
```

### PHP Extensions Required

```bash
sudo apt install -y php8.3-cli php8.3-fpm \
  php8.3-mysql php8.3-mbstring php8.3-xml \
  php8.3-bcmath php8.3-curl php8.3-zip \
  php8.3-gd php8.3-redis php8.3-intl
```

---

## 🚀 ການຕິດຕັ້ງກ່ອນນຳໃຊ້

### 1. ຕິດຕັ້ງ Web Server (Nginx)

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Nginx
sudo apt install nginx -y

# Start and enable Nginx
sudo systemctl start nginx
sudo systemctl enable nginx

# Check status
sudo systemctl status nginx
```

### 2. ຕິດຕັ້ງ PHP 8.3

```bash
# Add PHP repository
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Install PHP and extensions
sudo apt install -y php8.3-fpm php8.3-cli php8.3-mysql \
  php8.3-mbstring php8.3-xml php8.3-bcmath \
  php8.3-curl php8.3-zip php8.3-gd php8.3-redis

# Check version
php -v

# Configure PHP-FPM
sudo nano /etc/php/8.3/fpm/php.ini
```

**ການຕັ້ງຄ່າສຳຄັນໃນ php.ini:**
```ini
memory_limit = 256M
upload_max_filesize = 20M
post_max_size = 20M
max_execution_time = 300
date.timezone = Asia/Vientiane
```

### 3. ຕິດຕັ້ງ MySQL 8.0

```bash
# Install MySQL
sudo apt install mysql-server -y

# Secure MySQL installation
sudo mysql_secure_installation

# Answers:
# - Set root password: YES (ໃຊ້ລະຫັດເຂັ້ມແຂງ)
# - Remove anonymous users: YES
# - Disallow root login remotely: YES
# - Remove test database: YES
# - Reload privilege tables: YES
```

### 4. ຕິດຕັ້ງ Composer

```bash
# Download Composer
curl -sS https://getcomposer.org/installer | php

# Move to global location
sudo mv composer.phar /usr/local/bin/composer

# Verify
composer --version
```

### 5. ຕິດຕັ້ງ Redis (Optional ແຕ່ແນະນຳ)

```bash
# Install Redis
sudo apt install redis-server -y

# Configure Redis
sudo nano /etc/redis/redis.conf
# ຊອກຫາ: supervised no
# ປ່ຽນເປັນ: supervised systemd

# Restart Redis
sudo systemctl restart redis
sudo systemctl enable redis

# Test
redis-cli ping
# ຄວນໄດ້ຮັບ: PONG
```

---

## 🗄️ ການຕັ້ງຄ່າຖານຂໍ້ມູນ

### 1. ສ້າງຖານຂໍ້ມູນ ແລະ User

```bash
# Login to MySQL
sudo mysql -u root -p

# ໃນ MySQL console:
```

```sql
-- 1. ສ້າງຖານຂໍ້ມູນ
CREATE DATABASE hrm_laos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. ສ້າງ user ສຳລັບ production
CREATE USER 'erp_user'@'localhost' IDENTIFIED BY 'YOUR_STRONG_PASSWORD_HERE';

-- 3. ໃຫ້ສິດທິໃນການເຂົ້າເຖິງ
GRANT ALL PRIVILEGES ON hrm_laos.* TO 'erp_user'@'localhost';

-- 4. ບັນທຶກການປ່ຽນແປງ
FLUSH PRIVILEGES;

-- 5. ກວດສອບ
SHOW DATABASES;
SELECT User, Host FROM mysql.user WHERE User='erp_user';

-- 6. ອອກຈາກ MySQL
EXIT;
```

### 2. ທົດສອບການເຊື່ອມຕໍ່

```bash
mysql -u erp_user -p hrm_laos
# ປ້ອນລະຫັດຜ່ານທີ່ສ້າງໄວ້

# ຖ້າເຂົ້າໄດ້ແມ່ນຖືກຕ້ອງ
EXIT;
```

### 3. ຕັ້ງຄ່າ Backup ອັດຕະໂນມັດ

```bash
# ສ້າງ backup script
sudo nano /usr/local/bin/erp-backup.sh
```

```bash
#!/bin/bash
# ERP Khamphay Database Backup Script

# Configuration
DB_NAME="hrm_laos"
DB_USER="erp_user"
DB_PASS="YOUR_PASSWORD_HERE"
BACKUP_DIR="/var/backups/erp"
DATE=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=30

# Create backup directory
mkdir -p $BACKUP_DIR

# Perform backup
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/hrm_${DATE}.sql.gz

# Delete old backups
find $BACKUP_DIR -name "hrm_*.sql.gz" -mtime +$RETENTION_DAYS -delete

# Log
echo "Backup completed: hrm_${DATE}.sql.gz" >> $BACKUP_DIR/backup.log
```

```bash
# ໃຫ້ສິດທິ execute
sudo chmod +x /usr/local/bin/erp-backup.sh

# ທົດສອບ
sudo /usr/local/bin/erp-backup.sh

# ຕັ້ງຄ່າ cron job (ທຸກວັນເວລາ 2:00 AM)
sudo crontab -e

# ເພີ່ມບັນທັດນີ້:
0 2 * * * /usr/local/bin/erp-backup.sh
```

---

## ⚙️ ການຕັ້ງຄ່າ Environment

### 1. ອັບໂຫຼດ Code

```bash
# ສ້າງ directory
sudo mkdir -p /var/www/erp-khamphay
sudo chown -R $USER:www-data /var/www/erp-khamphay

# Clone ຈາກ Git (ຖ້າມີ repository)
cd /var/www
git clone https://your-repo-url.git erp-khamphay

# ຫຼື ອັບໂຫຼດດ້ວຍ SCP/FTP
# scp -r /local/path user@server:/var/www/erp-khamphay
```

### 2. ຕັ້ງຄ່າ Permissions

```bash
cd /var/www/erp-khamphay

# Storage and cache directories
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Uploaded files directory
sudo mkdir -p public/uploads
sudo chown -R www-data:www-data public/uploads
sudo chmod -R 775 public/uploads
```

### 3. ຕິດຕັ້ງ Dependencies

```bash
cd /var/www/erp-khamphay

# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# ອະທິບາຍ flags:
# --optimize-autoloader: ເພີ່ມປະສິດທິພາບ
# --no-dev: ບໍ່ຕິດຕັ້ງ development packages
```

### 4. ຕັ້ງຄ່າ .env File

```bash
# Copy example
cp .env.example .env

# Edit production settings
nano .env
```

**ການຕັ້ງຄ່າສຳຄັນໃນ .env:**

```ini
# Application
APP_NAME="ERP Khamphay"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://erp.khamphay.com

# Logging
LOG_CHANNEL=daily
LOG_LEVEL=warning
LOG_RETENTION_DAYS=30

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hrm_laos
DB_USERNAME=erp_user
DB_PASSWORD=YOUR_STRONG_PASSWORD_HERE

# Cache & Session (ໃຊ້ Redis)
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail (Production SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=erp@khamphay.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=erp@khamphay.com
MAIL_FROM_NAME="ERP Khamphay"

# Security
MIN_PASSWORD_LENGTH=12
REQUIRE_PASSWORD_COMPLEXITY=true
MAX_LOGIN_ATTEMPTS=3
LOCKOUT_DURATION=1800
SESSION_LIFETIME=120

# Rate Limiting
API_RATE_LIMIT=60
API_RATE_LIMIT_WINDOW=60
```

### 5. ສ້າງ Application Key

```bash
php artisan key:generate
```

### 6. ແລ່ນ Migrations

```bash
# ທົດສອບການເຊື່ອມຕໍ່ກ່ອນ
php artisan migrate:status

# ແລ່ນ migrations
php artisan migrate --force

# ແລ່ນ seeders (ຖ້າຈຳເປັນ)
php artisan db:seed --class=RolesAndPermissionsSeeder --force
```

### 7. ເພີ່ມປະສິດທິພາບລະບົບ

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🔒 ການຕັ້ງຄ່າຄວາມປອດໄພ

### 1. ຕັ້ງຄ່າ SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# ຮັບ certificate
sudo certbot --nginx -d erp.khamphay.com

# Certbot ຈະຖາມ:
# - Email address: admin@khamphay.com
# - Terms of Service: Agree
# - Redirect HTTP to HTTPS: Yes (2)

# ທົດສອບ auto-renewal
sudo certbot renew --dry-run
```

### 2. Nginx Configuration

```bash
sudo nano /etc/nginx/sites-available/erp-khamphay
```

```nginx
server {
    listen 80;
    server_name erp.khamphay.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name erp.khamphay.com;
    root /var/www/erp-khamphay/public;

    index index.php index.html;

    # SSL Configuration
    ssl_certificate /etc/letsencrypt/live/erp.khamphay.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/erp.khamphay.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    # Logging
    access_log /var/log/nginx/erp-access.log;
    error_log /var/log/nginx/erp-error.log;

    # Max upload size
    client_max_body_size 20M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/erp-khamphay /etc/nginx/sites-enabled/

# Test configuration
sudo nginx -t

# Restart Nginx
sudo systemctl restart nginx
```

### 3. ຕັ້ງຄ່າ Firewall

```bash
# Install UFW
sudo apt install ufw -y

# Default policies
sudo ufw default deny incoming
sudo ufw default allow outgoing

# Allow SSH
sudo ufw allow OpenSSH

# Allow HTTP and HTTPS
sudo ufw allow 'Nginx Full'

# Enable firewall
sudo ufw enable

# Check status
sudo ufw status verbose
```

### 4. ຕັ້ງຄ່າ Queue Workers (Supervisor)

```bash
# Install Supervisor
sudo apt install supervisor -y

# Create config
sudo nano /etc/supervisor/conf.d/erp-worker.conf
```

```ini
[program:erp-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/erp-khamphay/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/erp-khamphay/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
# Update Supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start erp-worker:*

# Check status
sudo supervisorctl status
```

---

## 🎯 ການນຳໃຊ້ລະບົບ

### Pre-Deployment Checklist

ກວດສອບລາຍການນີ້ກ່ອນນຳໃຊ້:

```markdown
- [ ] SSL Certificate ຕິດຕັ້ງແລ້ວ ແລະ ໃຊ້ງານໄດ້
- [ ] MySQL ມີລະຫັດຜ່ານເຂັ້ມແຂງ
- [ ] .env ມີການຕັ້ງຄ່າຖືກຕ້ອງ (APP_ENV=production, APP_DEBUG=false)
- [ ] ລະຫັດຜ່ານທັງໝົດເປັນລະຫັດເຂັ້ມແຂງ
- [ ] Migrations ແລ່ນສຳເລັດ
- [ ] Seeders ແລ່ນສຳເລັດ (roles, permissions)
- [ ] Storage permissions ຖືກຕ້ອງ (775)
- [ ] Nginx configuration ທົດສອບແລ້ວ
- [ ] Firewall ເປີດໃຊ້ງານ
- [ ] Backup script ທົດສອບແລ້ວ
- [ ] Email ສົ່ງໄດ້ (ທົດສອບ)
- [ ] Health check endpoint ໃຊ້ງານໄດ້
- [ ] Admin user ສ້າງແລ້ວ
```

### Deployment Steps

```bash
# 1. ເຂົ້າລະບົບ server
ssh user@erp.khamphay.com

# 2. ສຳຮອງຖານຂໍ້ມູນກ່ອນ
sudo /usr/local/bin/erp-backup.sh

# 3. ເຂົ້າ directory
cd /var/www/erp-khamphay

# 4. Enable maintenance mode
php artisan down --message="System upgrade in progress" --retry=60

# 5. Pull latest code (ຖ້າໃຊ້ Git)
git pull origin main

# 6. Update dependencies
composer install --optimize-autoloader --no-dev

# 7. Run migrations
php artisan migrate --force

# 8. Clear & cache
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 9. Restart services
sudo systemctl restart php8.3-fpm
sudo systemctl restart nginx
sudo supervisorctl restart erp-worker:*

# 10. Disable maintenance mode
php artisan up

# 11. ກວດສອບສຸຂະພາບລະບົບ
curl https://erp.khamphay.com/health
```

### ສ້າງ Admin User ທຳອິດ

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name' => 'System Administrator',
    'email' => 'admin@khamphay.com',
    'password' => bcrypt('YourStrongPassword123!@#'),
    'email_verified_at' => now(),
]);

$user->assignRole('Super Admin');

echo "Admin created: " . $user->email;
exit;
```

---

## ✔️ ການກວດສອບຫຼັງນຳໃຊ້

### 1. ທົດສອບການເຂົ້າເຖິງ

```bash
# ກວດສອບ HTTPS
curl -I https://erp.khamphay.com
# ຄວນໄດ້ຮັບ: 200 OK

# ກວດສອບ HTTP redirect
curl -I http://erp.khamphay.com
# ຄວນໄດ້ຮັບ: 301 Moved Permanently → https://

# Health check
curl https://erp.khamphay.com/health | jq
```

### 2. ທົດສອບການ Login

1. ເປີດ browser: `https://erp.khamphay.com`
2. ກວດສອບ SSL certificate (ລູກກະແຈສີຂຽວ)
3. Login ດ້ວຍ admin account
4. ກວດສອບ dashboard ໂຫຼດໄດ້

### 3. ທົດສອບຄວາມປອດໄພ

```bash
# ທົດສອບ rate limiting (login)
for i in {1..6}; do
  curl -X POST https://erp.khamphay.com/login \
    -d "email=test@test.com&password=wrong" \
    -v
done
# ຫຼັງຈາກ 5 ຄັ້ງ ຄວນໄດ້ຮັບ: 429 Too Many Requests

# ທົດສອບ password policy
# ພະຍາຍາມສ້າງ user ດ້ວຍລະຫັດອ່ອນ → ຄວນຖືກປະຕິເສດ
```

### 4. ກວດສອບ Logs

```bash
# Application logs
tail -f /var/www/erp-khamphay/storage/logs/laravel.log

# Nginx logs
sudo tail -f /var/log/nginx/erp-error.log

# System logs
sudo journalctl -u nginx -f
```

### 5. ທົດສອບ Email

```bash
php artisan tinker
```

```php
Mail::raw('Test email from ERP Khamphay', function($message) {
    $message->to('admin@khamphay.com')
            ->subject('Test Email');
});

echo "Email sent!";
exit;
```

---

## 🔧 ການບຳລຸງຮັກສາ

### ປະຈຳວັນ

```bash
# 1. ກວດສອບສຸຂະພາບລະບົບ
curl https://erp.khamphay.com/health | jq

# 2. ກວດສອບ disk space
df -h

# 3. ກວດສອບ error logs
sudo tail -50 /var/log/nginx/erp-error.log
tail -50 /var/www/erp-khamphay/storage/logs/laravel.log | grep ERROR
```

### ປະຈຳອາທິດ

```bash
# 1. ທົດສອບ backup restore
cd /var/backups/erp
gunzip -c hrm_latest.sql.gz | mysql -u erp_user -p test_restore_db

# 2. ອັບເດດລະບົບ
sudo apt update
sudo apt list --upgradable

# 3. ກວດສອບ failed jobs
php artisan queue:failed

# 4. ລ້າງ old logs
find /var/www/erp-khamphay/storage/logs -name "*.log" -mtime +30 -delete
```

### ປະຈຳເດືອນ

```bash
# 1. ອັບເດດ dependencies
cd /var/www/erp-khamphay
composer update --prefer-stable --no-dev

# 2. ກວດສອບ security vulnerabilities
composer audit

# 3. Renew SSL (automatic ດ້ວຍ Let's Encrypt)
sudo certbot renew

# 4. Review audit logs
# ກວດສອບ storage/logs/audit.log

# 5. Performance review
# ກວດສອບ slow queries, disk usage, memory usage
```

### Monitoring Setup (ແນະນຳ)

#### ຕິດຕັ້ງ Uptime Robot (Free)

1. ໄປທີ່: https://uptimerobot.com
2. ສ້າງບັນຊີ
3. Add New Monitor:
   - Monitor Type: HTTP(s)
   - URL: https://erp.khamphay.com/health
   - Monitoring Interval: 5 minutes
   - Alert Contacts: your-email@example.com

#### Laravel Telescope (Development/Staging)

```bash
# ຕິດຕັ້ງເປັນ dev dependency
composer require laravel/telescope --dev

# Publish assets
php artisan telescope:install
php artisan migrate

# ເຂົ້າເຖິງທີ່: https://erp.khamphay.com/telescope
```

---

## 🚨 ການແກ້ໄຂບັນຫາ

### ບັນຫາທົ່ວໄປ

#### 1. 500 Internal Server Error

```bash
# ກວດສອບ logs
tail -100 /var/www/erp-khamphay/storage/logs/laravel.log
sudo tail -100 /var/log/nginx/erp-error.log

# ສາເຫດທີ່ພົບເລື້ອຍໆ:
# - Storage permissions ບໍ່ຖືກຕ້ອງ
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# - .env configuration ບໍ່ຖືກຕ້ອງ
php artisan config:clear

# - Missing APP_KEY
php artisan key:generate
```

#### 2. Database Connection Error

```bash
# ທົດສອບການເຊື່ອມຕໍ່
php artisan tinker
DB::connection()->getPdo();

# ກວດສອບ MySQL ເປີດຢູ່ບໍ່
sudo systemctl status mysql

# ກວດສອບ credentials ໃນ .env
cat .env | grep DB_
```

#### 3. Email ສົ່ງບໍ່ອອກ

```bash
# ກວດສອບ SMTP settings
cat .env | grep MAIL_

# ທົດສອບ connection
php artisan tinker
Mail::raw('Test', function($m) {
    $m->to('test@example.com')->subject('Test');
});

# ກວດສອບ queue ຖ້າໃຊ້
php artisan queue:work --once
```

#### 4. High CPU/Memory Usage

```bash
# ກວດສອບ process
top
htop

# ກວດສອບ PHP-FPM processes
sudo systemctl status php8.3-fpm

# ເພີ່ມ cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ເພີ່ມ PHP-FPM pool size
sudo nano /etc/php/8.3/fpm/pool.d/www.conf
# ປັບ pm.max_children, pm.start_servers
```

#### 5. Queue Jobs ບໍ່ໄດ້ Process

```bash
# ກວດສອບ supervisor
sudo supervisorctl status

# Restart queue workers
sudo supervisorctl restart erp-worker:*

# ກວດສອບ failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

### Emergency Recovery

#### ຖ້າລະບົບ Crash ທັງໝົດ

```bash
# 1. Enable maintenance mode
php artisan down

# 2. Restore ຈາກ backup
cd /var/backups/erp
gunzip -c hrm_YYYYMMDD_HHMMSS.sql.gz | mysql -u erp_user -p hrm_laos

# 3. Restore code (ຈາກ Git)
cd /var/www/erp-khamphay
git reset --hard HEAD
composer install --no-dev

# 4. Clear caches
php artisan cache:clear
php artisan config:clear

# 5. Restart services
sudo systemctl restart nginx php8.3-fpm mysql redis-server
sudo supervisorctl restart all

# 6. Disable maintenance mode
php artisan up
```

---

## 📞 ການຕິດຕໍ່ສະໜັບສະໜູນ

### ທີມງານເຕັກນິກ
- **Email:** support@khamphay.com
- **Phone:** +856 20 XXXX XXXX
- **ເວລາເຮັດວຽກ:** ຈັນ-ສຸກ 08:00-17:00

### ເອກະສານເພີ່ມເຕີມ
- [User Manual (Lao)](USER_MANUAL_LAO.md)
- [Technical Guide (Lao)](TECHNICAL_GUIDE_LAO.md)
- [Security Audit Report](SECURITY_FIXES_2026-01-10.md)
- [API Documentation](https://erp.khamphay.com/api/docs)

---

## 📝 Change Log

### Version 1.0 (11 ມັງກອນ 2026)
- Initial production release
- Security improvements (11 high-priority fixes)
- Health monitoring endpoint
- HTTPS enforcement
- Log rotation configuration
- Backup automation

---

**ຜູ້ສ້າງ:** Claude Code (Senior ERP Developer)
**ອັບເດດຫຼ້າສຸດ:** 11 ມັງກອນ 2026
**ສະຖານະລະບົບ:** 80% ພ້ອມສຳລັບ Production

🔐 **ຄຳເຕືອນ:** ກະລຸນາຕັ້ງຄ່າ SSL Certificate ແລະ Production SMTP ກ່ອນນຳໃຊ້ລະບົບຕົວຈິງ!
