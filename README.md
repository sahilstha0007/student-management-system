# Student Management System (SMS)

A secure, production-ready full-stack web application for managing student records.

## Features

- **Secure Authentication**: Admin login with password hashing, CSRF protection, and rate limiting
- **Student CRUD**: Full Create, Read, Update, Delete operations
- **REST API**: JSON API endpoints for all operations
- **Responsive UI**: Modern interface with Tailwind CSS
- **Dockerized**: Complete Docker setup with nginx, PHP-FPM, MySQL, and Redis
- **Security**: Comprehensive security measures including XSS protection, SQL injection prevention, and security headers

## Tech Stack

### Backend
- PHP 8.2 with OOP and MVC pattern
- MySQL 8.x with PDO prepared statements
- Composer for dependency management

### Frontend
- Vanilla JavaScript
- Tailwind CSS for styling
- Font Awesome for icons

### Infrastructure
- Docker & Docker Compose
- Nginx web server with PHP-FPM
- Adminer for database management
- Redis for rate limiting (optional)

## Quick Start

### Prerequisites
- Docker and Docker Compose
- Git

### Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd student-management-system
