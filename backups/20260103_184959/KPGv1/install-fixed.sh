#!/bin/bash

# CRM Laos AutoSales Installation Script - macOS Fixed Version
# Version: 1.1.0 
# Developer: LaoDevTech (www.laodevtech.com)

echo "========================================"
echo "CRM Laos AutoSales Installation (macOS)"
echo "Version: 1.1.0 - Fixed"
echo "Developer: LaoDevTech"
echo "========================================"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_step() {
    echo -e "${BLUE}[STEP]${NC} $1"
}

# Check if we're in the right directory
check_directory() {
    print_step "Checking directory structure..."
    
    if [ ! -f "composer.json" ]; then
        print_error "composer.json not found. Please ensure you're in the correct directory."
        exit 1
    fi
    
    print_status "Directory structure verified ✓"
}

# Check requirements
check_requirements() {
    print_step "Checking system requirements..."
    
    # Check PHP
    if ! command -v php &> /dev/null; then
        print_error "PHP is not installed. Installing PHP via Homebrew..."
        if command -v brew &> /dev/null; then
            brew install php@8.2
        else
            print_error "Homebrew not found. Please install Homebrew first:"
            print_error '/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"'
            exit 1
        fi
    fi
    
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    print_status "PHP version $PHP_VERSION ✓"
    
    # Check Composer
    if ! command -v composer &> /dev/null; then
        print_error "Composer is not installed. Installing Composer..."
        curl -sS https://getcomposer.org/installer | php
        sudo mv composer.phar /usr/local/bin/composer
    fi
    print_status "Composer ✓"
    
    # Check Node.js
    if ! command -v node &> /dev/null; then
        print_error "Node.js is not installed. Installing Node.js..."
        if command -v brew &> /dev/null; then
            brew install node
        else
            print_error "Please install Node.js manually from https://nodejs.org/"
            exit 1
        fi
    fi
    print_status "Node.js $(node --version) ✓"
    
    # Check MySQL
    if ! command -v mysql &> /dev/null; then
        print_warning "MySQL client not found. Installing MySQL..."
        if command -v brew &> /dev/null; then
            brew install mysql
            brew services start mysql
        fi
    fi
    print_status "MySQL ✓"
}

# Install PHP dependencies with error handling
install_php_dependencies() {
    print_step "Installing PHP dependencies..."
    
    # Clear any previous composer issues
    if [ -d "vendor" ]; then
        print_status "Removing existing vendor directory..."
        rm -rf vendor
    fi
    
    # Install without scripts first
    print_status "Installing dependencies without scripts..."
    if composer install --no-scripts --no-dev; then
        print_status "Base dependencies installed!"
    else
        print_error "Failed to install base dependencies."
        exit 1
    fi
    
    # Now run the scripts manually after we have artisan
    print_status "Running post-install scripts..."
    if [ -f "artisan" ]; then
        php artisan package:discover --ansi
        print_status "Package discovery completed!"
    else
        print_warning "Artisan not found, skipping package discovery"
    fi
}

# Install Node.js dependencies
install_node_dependencies() {
    print_step "Installing Node.js dependencies..."
    
    if npm install; then
        print_status "Node.js dependencies installed successfully!"
    else
        print_error "Failed to install Node.js dependencies."
        exit 1
    fi
}

# Setup environment file
setup_environment() {
    print_step "Setting up environment configuration..."
    
    if [ ! -f .env ]; then
        if cp .env.example .env; then
            print_status "Environment file created from .env.example"
        else
            print_error "Failed to create environment file."
            exit 1
        fi
    else
        print_warning "Environment file already exists. Skipping creation."
    fi
    
    # Generate application key
    print_step "Generating application key..."
    if [ -f "artisan" ]; then
        if php artisan key:generate --ansi; then
            print_status "Application key generated successfully!"
        else
            print_error "Failed to generate application key."
        fi
    else
        print_warning "Artisan not found, skipping key generation"
    fi
}

# Database configuration
configure_database() {
    print_step "Database configuration..."
    
    echo ""
    print_status "Please provide your database configuration:"
    
    read -p "Database host [127.0.0.1]: " db_host
    db_host=${db_host:-127.0.0.1}
    
    read -p "Database port [3306]: " db_port
    db_port=${db_port:-3306}
    
    read -p "Database name [crm_laos_autosales]: " db_name
    db_name=${db_name:-crm_laos_autosales}
    
    read -p "Database username [root]: " db_username
    db_username=${db_username:-root}
    
    read -s -p "Database password: " db_password
    echo ""
    
    # Update .env file
    if [[ "$OSTYPE" == "darwin"* ]]; then
        # macOS
        sed -i '' "s/DB_HOST=.*/DB_HOST=$db_host/" .env
        sed -i '' "s/DB_PORT=.*/DB_PORT=$db_port/" .env
        sed -i '' "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
        sed -i '' "s/DB_USERNAME=.*/DB_USERNAME=$db_username/" .env
        sed -i '' "s/DB_PASSWORD=.*/DB_PASSWORD=$db_password/" .env
    else
        # Linux
        sed -i "s/DB_HOST=.*/DB_HOST=$db_host/" .env
        sed -i "s/DB_PORT=.*/DB_PORT=$db_port/" .env
        sed -i "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
        sed -i "s/DB_USERNAME=.*/DB_USERNAME=$db_username/" .env
        sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$db_password/" .env
    fi
    
    print_status "Database configuration updated in .env file"
    
    # Create database if it doesn't exist
    print_step "Creating database if it doesn't exist..."
    mysql -h "$db_host" -P "$db_port" -u "$db_username" -p"$db_password" -e "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    
    if [ $? -eq 0 ]; then
        print_status "Database created/verified successfully!"
    else
        print_warning "Could not create database automatically. Please create it manually."
    fi
}

# Run database migrations
run_migrations() {
    print_step "Running database migrations..."
    
    if [ -f "artisan" ]; then
        if php artisan migrate --force; then
            print_status "Database migrations completed successfully!"
        else
            print_error "Database migrations failed. Please check your database connection."
        fi
    else
        print_warning "Artisan not found, skipping migrations"
    fi
}

# Seed database
seed_database() {
    print_step "Seeding database with initial data..."
    
    read -p "Do you want to seed the database with sample data? (y/N): " seed_confirm
    if [[ $seed_confirm =~ ^[Yy]$ ]]; then
        if [ -f "artisan" ] && php artisan db:seed --force; then
            print_status "Database seeded successfully!"
            print_status "Default admin credentials:"
            print_status "Email: admin@laodevtech.com"
            print_status "Password: password"
        else
            print_warning "Database seeding failed or artisan not found."
        fi
    else
        print_status "Skipping database seeding."
    fi
}

# Build frontend assets
build_assets() {
    print_step "Building frontend assets..."
    
    if npm run build; then
        print_status "Frontend assets built successfully!"
    else
        print_warning "Failed to build frontend assets. Trying development build..."
        if npm run dev; then
            print_status "Development assets built successfully!"
        else
            print_error "Failed to build frontend assets."
        fi
    fi
}

# Set permissions
set_permissions() {
    print_step "Setting file permissions..."
    
    # Create necessary directories
    mkdir -p storage/logs
    mkdir -p storage/framework/cache
    mkdir -p storage/framework/sessions  
    mkdir -p storage/framework/views
    mkdir -p bootstrap/cache
    
    # Set permissions
    chmod -R 775 storage
    chmod -R 775 bootstrap/cache
    
    print_status "File permissions set successfully!"
}

# Create storage link
create_storage_link() {
    print_step "Creating storage symbolic link..."
    
    if [ -f "artisan" ]; then
        if php artisan storage:link; then
            print_status "Storage link created successfully!"
        else
            print_warning "Failed to create storage link."
        fi
    else
        print_warning "Artisan not found, skipping storage link creation"
    fi
}

# Final setup
final_setup() {
    print_step "Finalizing setup..."
    
    if [ -f "artisan" ]; then
        # Clear caches
        php artisan config:clear 2>/dev/null
        php artisan cache:clear 2>/dev/null
        php artisan view:clear 2>/dev/null
        php artisan route:clear 2>/dev/null
    fi
    
    print_status "Final setup completed!"
}

# Main installation process
main() {
    echo ""
    print_step "Starting CRM Laos AutoSales installation for macOS..."
    echo ""
    
    check_directory
    check_requirements
    install_php_dependencies
    install_node_dependencies
    setup_environment
    configure_database
    run_migrations
    seed_database
    build_assets
    set_permissions
    create_storage_link
    final_setup
    
    echo ""
    echo "========================================"
    print_status "Installation completed successfully!"
    echo "========================================"
    echo ""
    print_status "Next steps:"
    print_status "1. Start the development server:"
    print_status "   php artisan serve"
    print_status ""
    print_status "2. Or use XAMPP:"
    print_status "   sudo /Applications/XAMPP/xamppfiles/xampp start"
    print_status "   Then visit: http://localhost/HRM/public"
    print_status ""
    print_status "3. Or use Laravel Valet:"
    print_status "   composer global require laravel/valet"
    print_status "   valet install && valet link"
    print_status "   Then visit: http://HRM.test"
    echo ""
    print_status "Default admin login:"
    print_status "Email: admin@laodevtech.com"
    print_status "Password: password"
    echo ""
    print_status "For support, visit: www.laodevtech.com"
    print_status "Phone: 020 589755666"
    echo ""
    print_status "Thank you for using CRM Laos AutoSales!"
    echo ""
}

# Run main function
main