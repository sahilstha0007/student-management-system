.PHONY: help install up down restart build clean logs test migrate seed

help:
	@echo "Student Management System - Docker Commands"
	@echo ""
	@echo "Available commands:"
	@echo "  install      Install dependencies (composer and npm)"
	@echo "  up           Start all containers"
	@echo "  down         Stop all containers"
	@echo "  restart      Restart all containers"
	@echo "  build        Rebuild all containers"
	@echo "  clean        Stop containers and remove volumes"
	@echo "  logs         Show container logs"
	@echo "  test         Run tests"
	@echo "  migrate      Run database migrations"
	@echo "  seed         Seed database with sample data"
	@echo "  ssl          Generate self-signed SSL certificates"
	@echo "  backup       Backup database"
	@echo "  restore      Restore database from backup"

install:
	docker-compose run --rm php-fpm composer install
	@echo "Dependencies installed"

up:
	docker-compose up -d
	@echo "Containers started"

down:
	docker-compose down
	@echo "Containers stopped"

restart:
	docker-compose restart
	@echo "Containers restarted"

build:
	docker-compose build --no-cache
	@echo "Containers rebuilt"

clean:
	docker-compose down -v
	@echo "Containers stopped and volumes removed"

logs:
	docker-compose logs -f

test:
	docker-compose run --rm php-fpm vendor/bin/phpunit

migrate:
	docker-compose exec mysql mysql -u root -p${DB_ROOT_PASSWORD} -e "DROP DATABASE IF EXISTS ${DB_NAME}; CREATE DATABASE ${DB_NAME};"
	docker cp db/migrations/001_init.sql sms-mysql:/tmp/init.sql
	docker-compose exec mysql mysql -u root -p${DB_ROOT_PASSWORD} ${DB_NAME} < /tmp/init.sql
	@echo "Database migrated"

seed:
	docker cp db/seeders/001_sample_data.sql sms-mysql:/tmp/seed.sql
	docker-compose exec mysql mysql -u root -p${DB_ROOT_PASSWORD} ${DB_NAME} < /tmp/seed.sql
	@echo "Database seeded"

ssl:
	mkdir -p ssl
	openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
		-keyout ssl/server.key -out ssl/server.crt \
		-subj "/C=US/ST=State/L=City/O=Organization/OU=IT/CN=localhost"
	@echo "SSL certificates generated"

backup:
	mkdir -p backups
	docker-compose exec mysql mysqldump -u root -p${DB_ROOT_PASSWORD} ${DB_NAME} > backups/backup_$(shell date +%Y%m%d_%H%M%S).sql
	@echo "Database backed up"

restore:
	@if [ -z "$(file)" ]; then \
		echo "Usage: make restore file=backups/backup.sql"; \
		exit 1; \
	fi
	docker-compose exec -T mysql mysql -u root -p${DB_ROOT_PASSWORD} ${DB_NAME} < $(file)
	@echo "Database restored"
