# HRM Laos Management System

A comprehensive Human Resource Management system specifically designed for businesses in Laos.

![HRM Dashboard](https://via.placeholder.com/800x400/6366f1/ffffff?text=HRM+Dashboard)

## 🏢 About the Project

HRM Laos Management is a full-featured human resource management system built specifically for businesses operating in Laos. The system provides complete HR lifecycle management from employee onboarding to performance evaluation, with full support for both Lao and English languages.

### Key Features

- **Employee Management**: Complete employee database with comprehensive profiles
- **Department Management**: Organizational structure and hierarchy management
- **Payroll Processing**: Automated payroll calculations and payment processing
- **Attendance Tracking**: Real-time attendance monitoring and overtime calculations
- **Leave Management**: Leave request submission, approval, and tracking
- **Performance Reviews**: Comprehensive performance evaluation system
- **Document Management**: Employee document storage and management
- **Training Programs**: Training enrollment and certification tracking
- **Reporting & Analytics**: Comprehensive dashboards and HR reports
- **Multi-language Support**: Native support for Lao and English
- **Role-based Access**: Six-tier permission system for HR operations
- **Mobile Responsive**: Optimized for smartphones and tablets

## 🛠️ Built With

### Backend
- **Laravel 11** - PHP framework
- **MySQL 8.0** - Database
- **Laravel Sanctum** - API authentication
- **Spatie Permissions** - Role-based access control

### Frontend
- **Tailwind CSS** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework
- **Chart.js** - Data visualization
- **Bootstrap Icons** - Icon library

### Additional Features
- **Excel/PDF Export** - Data export capabilities
- **Two-Factor Authentication** - Enhanced security
- **RESTful API** - Full API access
- **Document Upload** - File management system

## 🚀 Quick Start

### Prerequisites

- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Node.js 16+ and NPM

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/laodevtech/hrm-laos-management.git
   cd hrm-laos-management
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   # Create database
   mysql -u root -p -e "CREATE DATABASE hrm_laos_management"
   
   # Update .env with database credentials
   # Run migrations
   php artisan migrate
   php artisan db:seed
   ```

5. **Build frontend assets**
   ```bash
   npm run build
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` and login with:
- **Email**: admin@laodevtech.com
- **Password**: password

## 📊 System Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Database      │
│                 │    │                 │    │                 │
│ • Tailwind CSS  │◄──►│ • Laravel 11    │◄──►│ • MySQL 8.0     │
│ • Alpine.js     │    │ • RESTful API   │    │ • Migrations    │
│ • Chart.js      │    │ • Sanctum Auth  │    │ • Seeders       │
│ • Responsive    │    │ • Role-based    │    │ • Relationships │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 👥 User Roles

| Role | Permissions | Description |
|------|-------------|-------------|
| **Admin** | Full Access | Complete system administration |
| **HR Manager** | HR Operations + Management | Oversee all HR functions |
| **HR Staff** | Employee + HR Management | Handle employee records and HR tasks |
| **Manager** | Team Management | Manage department employees |
| **Employee** | Self-service Access | View own records and submit requests |
| **Viewer** | Read-only Access | View reports and data only |

## 📱 Screenshots

### Dashboard
![Dashboard](https://via.placeholder.com/600x400/6366f1/ffffff?text=HRM+Dashboard)

### Employee Management
![Employees](https://via.placeholder.com/600x400/10b981/ffffff?text=Employee+Management)

### Attendance Tracking
![Attendance](https://via.placeholder.com/600x400/f59e0b/ffffff?text=Attendance+Tracking)

### Payroll Processing
![Payroll](https://via.placeholder.com/600x400/ef4444/ffffff?text=Payroll+Management)

## 🔧 Configuration

### Environment Variables

```env
# Application
APP_NAME="HRM Laos Management"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hrm_laos_management
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Language & Localization
DEFAULT_LOCALE=en
SUPPORTED_LOCALES=en,lo

# Optional Features
ENABLE_2FA=true
FILE_UPLOAD_MAX_SIZE=10240
```

## 🌐 API Documentation

The system provides a comprehensive RESTful API. Full documentation is available in OpenAPI 3.0 format.

### Authentication
```bash
POST /api/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

### Example API Calls
```bash
# Get employees
GET /api/employees
Authorization: Bearer your-token

# Create employee
POST /api/employees
Authorization: Bearer your-token
Content-Type: application/json

{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@company.com",
  "phone": "020-1234567",
  "hire_date": "2024-01-15"
}
```

## 📈 Performance

- **Page Load**: < 2 seconds
- **API Response**: < 500ms average
- **Database Queries**: Optimized with eager loading
- **Caching**: Redis/File-based caching
- **Mobile Performance**: 90+ Lighthouse score

## 🔒 Security Features

- **Input Validation**: Comprehensive server-side validation
- **CSRF Protection**: Token-based request validation
- **SQL Injection Prevention**: Eloquent ORM protection
- **XSS Protection**: Output sanitization
- **Role-based Access Control**: Granular permissions
- **Two-Factor Authentication**: Optional TOTP support
- **Session Security**: Secure session management
- **API Rate Limiting**: Request throttling
- **Document Security**: Secure file upload and storage

## 📊 Reporting Features

### Built-in Reports
- Employee performance analytics
- Attendance and tardiness reports
- Payroll summaries and cost analysis
- Leave utilization reports
- Department performance metrics
- Training completion tracking

### Export Formats
- **Excel**: `.xlsx` format with formatting
- **PDF**: Professional report layouts
- **CSV**: Raw data for analysis

## 🌍 Internationalization

The system supports multiple languages:

- **English** (en): Default language
- **Lao** (lo): Native language support

Language switching is available in the user interface with persistent user preferences.

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Development Guidelines

- Follow PSR-12 coding standards
- Write comprehensive tests
- Update documentation
- Use semantic versioning

## 📞 Support

### Developer Information
- **Company**: LaoDevTech
- **Website**: [www.laodevtech.com](https://www.laodevtech.com)
- **Phone**: 020 589755666
- **Email**: support@laodevtech.com

### Support Tiers
- **Community**: GitHub issues (free)
- **Professional**: Email support (paid)
- **Enterprise**: Dedicated support (paid)

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Laravel Framework team
- Tailwind CSS team
- Alpine.js community
- Bootstrap Icons
- Chart.js team

## 📝 Changelog

### Version 1.0.0 (Current)
- Complete HRM functionality
- Employee lifecycle management
- Department and organizational structure
- Payroll processing and management
- Attendance tracking and monitoring
- Leave management system
- Performance review process
- Document management
- Training program management
- Multi-language support (Lao/English)
- Mobile responsive design
- RESTful API
- Export/Import capabilities
- Role-based permissions
- Two-factor authentication
- Comprehensive reporting

---

**© 2024 LaoDevTech. All rights reserved.**

*Built with ❤️ for businesses in Laos*

🌐 ຂໍ້ມູນ Login ທີ່ຄວນໃຊ້:

- Email: admin@laodevtech.com
- Password: password

ຂໍ້ມູນ Login:
  - Email: admin@laodevtech.com
  - Password: password

  ຫຼື

  - Email: hr@laodevtech.com
  - Password: password