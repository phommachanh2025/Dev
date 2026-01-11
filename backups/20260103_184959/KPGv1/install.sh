#!/bin/bash

# CRM Laos AutoSales Installation Script
# Version: 1.1.0
# Developer: LaoDevTech (www.laodevtech.com)

echo "========================================"
echo "CRM Laos AutoSales Installation Script"
echo "Version: 1.1.0"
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

# Check if required commands exist
check_requirements() {
    print_step "Checking system requirements..."
    
    # Check PHP
    if ! command -v php &> /dev/null; then
        print_error "PHP is not installed. Please install PHP 8.2 or higher."
        exit 1
    fi
    
    # Check PHP version
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    REQUIRED_VERSION="8.2.0"
    if [ "$(printf '%s\n' "$REQUIRED_VERSION" "$PHP_VERSION" | sort -V | head -n1)" != "$REQUIRED_VERSION" ]; then
        print_error "PHP version $PHP_VERSION is not supported. Please install PHP 8.2 or higher."
        exit 1
    fi
    print_status "PHP version $PHP_VERSION ✓"
    
    # Check Composer
    if ! command -v composer &> /dev/null; then
        print_error "Composer is not installed. Please install Composer first."
        exit 1
    fi
    print_status "Composer ✓"
    
    # Check Node.js
    if ! command -v node &> /dev/null; then
        print_error "Node.js is not installed. Please install Node.js 16 or higher."
        exit 1
    fi
    print_status "Node.js $(node --version) ✓"
    
    # Check NPM
    if ! command -v npm &> /dev/null; then
        print_error "NPM is not installed. Please install NPM."
        exit 1
    fi
    print_status "NPM $(npm --version) ✓"
    
    # Check MySQL
    if ! command -v mysql &> /dev/null; then
        print_warning "MySQL client not found. Make sure MySQL server is accessible."
    else
        print_status "MySQL client ✓"
    fi
    
    print_status "All requirements met!"
}

# Install PHP dependencies
install_php_dependencies() {
    print_step "Installing PHP dependencies..."
    
    if composer install --optimize-autoloader; then
        print_status "PHP dependencies installed successfully!"
    else
        print_error "Failed to install PHP dependencies."
        exit 1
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
    if php artisan key:generate --ansi; then
        print_status "Application key generated successfully!"
    else
        print_error "Failed to generate application key."
        exit 1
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
    
    read -p "Database username: " db_username
    read -s -p "Database password: " db_password
    echo ""
    
    # Update .env file
    sed -i.bak "s/DB_HOST=.*/DB_HOST=$db_host/" .env
    sed -i.bak "s/DB_PORT=.*/DB_PORT=$db_port/" .env
    sed -i.bak "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
    sed -i.bak "s/DB_USERNAME=.*/DB_USERNAME=$db_username/" .env
    sed -i.bak "s/DB_PASSWORD=.*/DB_PASSWORD=$db_password/" .env
    
    print_status "Database configuration updated in .env file"
    
    # Test database connection
    print_step "Testing database connection..."
    if php artisan migrate:status &> /dev/null; then
        print_status "Database connection successful!"
    else
        print_error "Database connection failed. Please check your credentials."
        exit 1
    fi
}

# Run database migrations
run_migrations() {
    print_step "Running database migrations..."
    
    if php artisan migrate --force; then
        print_status "Database migrations completed successfully!"
    else
        print_error "Database migrations failed."
        exit 1
    fi
}

# Seed database
seed_database() {
    print_step "Seeding database with initial data..."
    
    read -p "Do you want to seed the database with sample data? (y/N): " seed_confirm
    if [[ $seed_confirm =~ ^[Yy]$ ]]; then
        if php artisan db:seed --force; then
            print_status "Database seeded successfully!"
            print_status "Default admin credentials:"
            print_status "Email: admin@laodevtech.com"
            print_status "Password: password"
        else
            print_error "Database seeding failed."
            exit 1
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
        print_error "Failed to build frontend assets."
        exit 1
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
    
    if [ $? -eq 0 ]; then
        print_status "File permissions set successfully!"
    else
        print_warning "Failed to set some file permissions. You may need to set them manually."
    fi
}

# Create storage link
create_storage_link() {
    print_step "Creating storage symbolic link..."
    
    if php artisan storage:link; then
        print_status "Storage link created successfully!"
    else
        print_warning "Failed to create storage link. You may need to create it manually."
    fi
}

# Final setup
final_setup() {
    print_step "Finalizing setup..."
    
    # Clear caches
    php artisan config:clear
    php artisan cache:clear
    php artisan view:clear
    php artisan route:clear
    
    # Optimize for production
    read -p "Optimize for production? (y/N): " optimize_confirm
    if [[ $optimize_confirm =~ ^[Yy]$ ]]; then
        php artisan config:cache
        php artisan route:cache
        php artisan view:cache
        php artisan optimize
        print_status "Application optimized for production!"
    fi
    
    print_status "Final setup completed!"
}

# Main installation process
main() {
    echo ""
    print_step "Starting CRM Laos AutoSales installation..."
    echo ""
    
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
    print_status "1. Configure your web server to point to the 'public' directory"
    print_status "2. Set up SSL certificate for production use"
    print_status "3. Configure backup system"
    print_status "4. Review and update .env file for production settings"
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