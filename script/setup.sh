#!/bin/bash

# Student Management System - Setup Script

set -e

echo "========================================="
echo "Student Management System Setup"
echo "========================================="

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Create necessary directories
echo "Creating directories..."
mkdir -p logs/nginx logs/php ssl backups db/migrations db/seeders

# Copy environment file if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file from template..."
    cp .env.example .env
    echo "Please edit the .env file with your configuration."
fi

# Generate SSL certificates
echo "Generating SSL certificates..."
./scripts/generate-ssl.sh

# Build and start containers
echo "Building Docker containers..."
docker-compose build

echo "Starting containers..."
docker-compose up -d

# Wait for MySQL to be ready
echo "Waiting for MySQL to be ready..."
sleep 30

# Run migrations
echo "Running database migrations..."
docker-compose exec mysql mysql -u root -p${DB_ROOT_PASSWORD:-RootPassword123!} \
    -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME:-sms_db};"

docker cp db/migrations/001_init.sql sms-mysql:/tmp/init.sql
docker-compose exec mysql mysql -u root -p${DB_ROOT_PASSWORD:-RootPassword123!} \
    ${DB_NAME:-sms_db} < /tmp/init.sql

# Run seeders
echo "Seeding database..."
docker cp db/seeders/001_sample_data.sql sms-mysql:/tmp/seed.sql
docker-compose exec mysql mysql -u root -p${DB_ROOT_PASSWORD:-RootPassword123!} \
    ${DB_NAME:-sms_db} < /tmp/seed.sql

# Install PHP dependencies
echo "Installing PHP dependencies..."
docker-compose exec php-fpm composer install

echo ""
echo "========================================="
echo "Setup completed successfully!"
echo "========================================="
echo ""
echo "Application URLs:"
echo "  - Main App:     http://localhost:8080"
echo "  - Adminer:      http://localhost:8081"
echo "  - MailHog:      http://localhost:8025"
echo ""
echo "Default Admin Credentials:"
echo "  - Email:    admin@sms.local"
echo "  - Password: Admin@123"
echo ""
echo "Next steps:"
echo "  1. Access the application at http://localhost:8080"
echo "  2. Login with the credentials above"
echo "  3. Change the default password immediately"
echo ""
echo "To stop the application, run: docker-compose down"
echo "========================================="
