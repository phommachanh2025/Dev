# 🍎 ຄູ່ມືການຕິດຕັ້ງ CRM Laos AutoSales ໃນ macOS

## 📋 ຂັ້ນຕອນການຕິດຕັ້ງ

### 1. ການຕິດຕັ້ງເຄື່ອງມືພື້ນຖານ

#### **A. ຕິດຕັ້ງ Homebrew (Package Manager)**
```bash
# ເປີດ Terminal ແລະຮັນຄຳສັ່ງນີ້
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# ຫຼັງຈາກຕິດຕັ້ງແລ້ວ, ເພີ່ມ PATH
echo 'eval "$(/opt/homebrew/bin/brew shellenv)"' >> ~/.zshrc
source ~/.zshrc

# ກວດສອບການຕິດຕັ້ງ
brew --version
```

#### **B. ຕິດຕັ້ງ PHP 8.2+**
```bash
# ຕິດຕັ້ງ PHP
brew install php@8.2

# ເພີ່ມ PHP ໃສ່ PATH
echo 'export PATH="/opt/homebrew/opt/php@8.2/bin:$PATH"' >> ~/.zshrc
echo 'export PATH="/opt/homebrew/opt/php@8.2/sbin:$PATH"' >> ~/.zshrc
source ~/.zshrc

# ກວດສອບເວີຊັ່ນ
php --version
```

#### **C. ຕິດຕັ້ງ MySQL**
```bash
# ຕິດຕັ້ງ MySQL
brew install mysql

# ເລີ່ມບໍລິການ MySQL
brew services start mysql

# ຕັ້ງລະຫັດຜ່ານ root
mysql_secure_installation
```

#### **D. ຕິດຕັ້ງ Composer**
```bash
# ດາວໂຫຼດແລະຕິດຕັ້ງ Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# ກວດສອບການຕິດຕັ້ງ
composer --version
```

#### **E. ຕິດຕັ້ງ Node.js ແລະ NPM**
```bash
# ຕິດຕັ້ງ Node.js
brew install node

# ກວດສອບເວີຊັ່ນ
node --version
npm --version
```

### 2. ການຕິດຕັ້ງລະບົບ CRM

#### **A. ເຂົ້າໄປໃນໂຟລເດີ XAMPP htdocs**
```bash
# ຖ້າໃຊ້ XAMPP
cd /Applications/XAMPP/xamppfiles/htdocs/HRM

# ຫຼື ສ້າງໂຟລເດີໃໝ່
mkdir ~/Sites/crm-laos-autosales
cd ~/Sites/crm-laos-autosales
```

#### **B. ໃຫ້ການອະນຸຍາດໃນການຮັນ Script**
```bash
# ເຮັດໃຫ້ install script ສາມາດຮັນໄດ້
chmod +x install.sh

# ກວດສອບວ່າ script ມີຢູ່ບໍ່
ls -la install.sh
```

#### **C. ຮັນ Installation Script**
```bash
# ຮັນ script ການຕິດຕັ້ງ
./install.sh
```

### 3. ການແກ້ໄຂບັນຫາທີ່ອາດຈະພົບ

#### **A. ຖ້າພົບ "Permission denied"**
```bash
# ເຮັດໃຫ້ script ສາມາດຮັນໄດ້
chmod +x install.sh

# ຫຼື ຮັນດ້ວຍ bash
bash install.sh
```

#### **B. ຖ້າ PHP ບໍ່ເຮັດວຽກ**
```bash
# ກວດສອບວ່າ PHP ມີຢູ່ບໍ່
which php

# ຖ້າບໍ່ມີ, ຕິດຕັ້ງໃໝ່
brew install php@8.2
brew link php@8.2 --force
```

#### **C. ຖ້າ MySQL ບໍ່ເຮັດວຽກ**
```bash
# ເລີ່ມບໍລິການ MySQL
brew services start mysql

# ຫຼື ຮັນດ້ວຍຕົນເອງ
sudo /usr/local/mysql/support-files/mysql.server start
```

### 4. ການຕັ້ງຄ່າ Database

#### **A. ເຂົ້າສູ່ MySQL**
```bash
# ເຂົ້າສູ່ MySQL
mysql -u root -p
```

#### **B. ສ້າງ Database**
```sql
-- ສ້າງຖານຂໍ້ມູນ
CREATE DATABASE crm_laos_autosales CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ສ້າງຜູ້ໃຊ້ໃໝ່ (ທາງເລືອກ)
CREATE USER 'crm_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON crm_laos_autosales.* TO 'crm_user'@'localhost';
FLUSH PRIVILEGES;

-- ອອກຈາກ MySQL
EXIT;
```

#### **C. ປັບແຕ່ງ .env File**
```bash
# ແກ້ໄຂ environment file
nano .env

# ຫຼືໃຊ້ editor ອື່ນ
code .env    # VS Code
open -a TextEdit .env    # TextEdit
```

```env
# ປັບແຕ່ງຂໍ້ມູນຖານຂໍ້ມູນ
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_laos_autosales
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### 5. ການຮັນລະບົບ

#### **A. ວິທີທີ 1: ໃຊ້ PHP Built-in Server**
```bash
# ເຂົ້າໄປໃນໂຟລເດີໂປຣເຈັກ
cd /Applications/XAMPP/xamppfiles/htdocs/HRM

# ຮັນ development server
php artisan serve

# ເປີດ browser ແລະໄປທີ່
# http://localhost:8000
```

#### **B. ວິທີທີ 2: ໃຊ້ XAMPP**
```bash
# ເລີ່ມ XAMPP
sudo /Applications/XAMPP/xamppfiles/xampp start

# ຫຼືໃຊ້ XAMPP Control Panel
open /Applications/XAMPP/manager-osx.app

# ເປີດ browser ແລະໄປທີ່
# http://localhost/HRM/public
```

#### **C. ວິທີທີ 3: ໃຊ້ Laravel Valet (ແນະນຳ)**
```bash
# ຕິດຕັ້ງ Valet
composer global require laravel/valet
valet install

# ເຂົ້າໄປໃນໂຟລເດີ Sites
cd ~/Sites
valet park

# ຫຼື link ໂປຣເຈັກສະເພາະ
cd /path/to/your/project
valet link crm-laos-autosales

# ເຂົ້າເຖິງທີ່
# http://crm-laos-autosales.test
```

### 6. ຂໍ້ມູນການ Login

```
URL: http://localhost:8000
Email: admin@laodevtech.com
Password: password
```

### 7. ການແກ້ໄຂບັນຫາທົ່ວໄປ

#### **A. Port ຖືກໃຊ້ແລ້ວ**
```bash
# ຮັນໃນ port ອື່ນ
php artisan serve --port=8080

# ຫຼືກວດສອບວ່າ port ໃດຖືກໃຊ້
lsof -i :8000
```

#### **B. ບັນຫາ Permission**
```bash
# ໃຫ້ສິດທິ storage ແລະ cache
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# ຖ້າຍັງບໍ່ໄດ້
sudo chown -R $(whoami) storage bootstrap/cache
```

#### **C. ບັນຫາ Dependencies**
```bash
# ຕິດຕັ້ງ dependencies ໃໝ່
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### 8. ການພັດທະນາ

#### **A. ເປີດໃຊ້ Debug Mode**
```env
# ໃນ .env file
APP_ENV=local
APP_DEBUG=true
```

#### **B. ຮັນ Frontend Development**
```bash
# ສຳລັບການພັດທະນາ
npm run dev

# ຫຼືເປີດ watch mode
npm run watch
```

#### **C. ຮັນ Tests**
```bash
# ຮັນ unit tests
php artisan test

# ຮັນ feature tests
php artisan test --testsuite=Feature
```

### 9. Production Setup (ທາງເລືອກ)

#### **A. ການຕັ້ງຄ່າສຳລັບ Production**
```bash
# ປັບ environment
APP_ENV=production
APP_DEBUG=false

# Optimize ແອັບພລິເຄຊັນ
composer install --no-dev --optimize-autoloader
npm run production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### **B. ຕັ້ງຄ່າ Web Server (Nginx/Apache)**
```bash
# ຕິດຕັ້ງ Nginx
brew install nginx

# ແກ້ໄຂ config
sudo nano /opt/homebrew/etc/nginx/nginx.conf
```

### 10. ເຄັດລັບແລະຄຳແນະນຳ

#### **A. ຄຳສັ່ງທີ່ມີປະໂຫຍດ**
```bash
# ກວດສອບສະຖານະ services
brew services list

# ອັບເດດ packages
brew update && brew upgrade

# ກວດສອບ Laravel routes
php artisan route:list

# ກວດສອບ database migrations
php artisan migrate:status
```

#### **B. ການສຳຮອງຂໍ້ມູນ**
```bash
# Backup database
mysqldump -u root -p crm_laos_autosales > backup.sql

# Restore database
mysql -u root -p crm_laos_autosales < backup.sql
```

### 11. ການແກ້ໄຂບັນຫາສະເພາະ macOS

#### **A. M1/M2 Mac Issues**
```bash
# ຖ້າໃຊ້ M1/M2 Mac
arch -arm64 brew install php@8.2
arch -arm64 brew install mysql
```

#### **B. Xcode Command Line Tools**
```bash
# ຕິດຕັ້ງ Xcode command line tools
xcode-select --install
```

#### **C. OpenSSL Issues**
```bash
# ຖ້າມີບັນຫາ OpenSSL
brew install openssl
export PKG_CONFIG_PATH="/opt/homebrew/opt/openssl/lib/pkgconfig"
```

## 📞 ການຊ່ວຍເຫຼືອ

ຖ້າພົບບັນຫາໃດໆ:

- **LaoDevTech Support**: www.laodevtech.com
- **Phone**: 020 589755666  
- **Email**: support@laodevtech.com

## ✅ Checklist ການຕິດຕັ້ງ

- [ ] Homebrew installed
- [ ] PHP 8.2+ installed
- [ ] MySQL installed and running
- [ ] Composer installed
- [ ] Node.js & NPM installed
- [ ] Project cloned/downloaded
- [ ] Database created
- [ ] .env configured
- [ ] Dependencies installed
- [ ] Migrations run
- [ ] Server running
- [ ] Login successful

**ຂໍໃຫ້ມີຄວາມສຸກກັບການພັດທະນາ! 🚀**