# GitHub Copilot Instructions for Kira Cepat

## Project Overview
This is a CakePHP 5.x application running in a Dockerized environment with MySQL and phpMyAdmin.

## Tech Stack
- **Framework**: CakePHP 5.3+
- **PHP Version**: 8.3
- **Database**: MySQL 8.0
- **Container**: Ubuntu 24.04
- **Web Server**: PHP Built-in Server (development)

## Docker Environment

### Services
- **app**: CakePHP application container (port 8765)
- **db**: MySQL 8.0 database (port 3306)
- **phpmyadmin**: Database management UI (port 8080)

### Database Credentials
```
Host: db
Database: kira_cepat
Username: dbuser
Password: dbpassword
Root Password: root
```

### Common Docker Commands
```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# View logs
docker-compose logs -f app

# Access app container shell
docker-compose exec app bash

# Run Composer commands
docker-compose exec app composer install
docker-compose exec app composer require package/name

# Access MySQL
docker-compose exec db mysql -u root -proot kira_cepat

# Start CakePHP server
docker-compose exec app php -S 0.0.0.0:8765 -t webroot
```

## ⚠️ DOCKER-ONLY ACCESS POLICY

**IMPORTANT**: All database access, PHP commands, and debugging MUST be done through Docker containers. Never run commands directly on the host machine.

### Database Access (MySQL)
```bash
# Access MySQL CLI
docker-compose exec db mysql -u root -proot kira_cepat

# Run SQL queries
docker-compose exec db mysql -u root -proot kira_cepat -e "SELECT * FROM quizzes;"

# Check table structure
docker-compose exec db mysql -u root -proot kira_cepat -e "DESCRIBE table_name;"

# Export database
docker-compose exec db mysqldump -u root -proot kira_cepat > backup.sql

# Import database
docker-compose exec -T db mysql -u root -proot kira_cepat < backup.sql
```

### PHP Commands & Error Checking
```bash
# Check PHP syntax
docker-compose exec app php -l /var/www/html/src/Controller/SomeController.php

# Run PHP scripts
docker-compose exec app php /var/www/html/script.php

# Check PHP version and configuration
docker-compose exec app php -v
docker-compose exec app php -i

# Run CakePHP console commands
docker-compose exec app bin/cake [command]
```

### Error Logs & Debugging
```bash
# View application logs (real-time)
docker-compose logs -f app

# View last 100 lines of app logs
docker-compose logs --tail=100 app

# View database logs
docker-compose logs -f db

# Check CakePHP error logs
docker-compose exec app tail -f logs/error.log
docker-compose exec app tail -f logs/debug.log

# Check Nginx/PHP-FPM logs (if applicable)
docker-compose exec app tail -f /var/log/nginx/error.log
docker-compose exec app tail -f /var/log/php8.3-fpm.log
```

### File Operations
```bash
# List files in container
docker-compose exec app ls -la /var/www/html

# Search for files
docker-compose exec app find /var/www/html -name "*.php"

# Check file permissions
docker-compose exec app ls -la /var/www/html/tmp
docker-compose exec app ls -la /var/www/html/logs

# Fix permissions from inside container
docker-compose exec app chmod -R 777 tmp/ logs/
```

### Container Management
```bash
# Check container status
docker-compose ps

# Restart specific service
docker-compose restart app

# View container resource usage
docker stats

# Access container shell
docker-compose exec app bash
docker-compose exec db bash
```

## CakePHP Conventions

### File Structure
- `src/Controller/` - Controllers
- `src/Model/Table/` - Table classes (models)
- `src/Model/Entity/` - Entity classes
- `templates/` - View templates
- `config/` - Configuration files
- `webroot/` - Public assets (CSS, JS, images)
- `tests/` - Test files

### Naming Conventions
- **Controllers**: PascalCase with "Controller" suffix (e.g., `UsersController`)
- **Tables**: PascalCase with "Table" suffix (e.g., `UsersTable`)
- **Entities**: PascalCase singular (e.g., `User`)
- **Templates**: snake_case, plural folder names (e.g., `templates/Users/index.php`)
- **Database tables**: snake_case, plural (e.g., `users`, `user_profiles`)

### Code Style
- Follow PSR-12 coding standards
- Use type hints for method parameters and return types
- Document classes and methods with PHPDoc blocks
- Use dependency injection where possible

### Database Configuration
Database connection is configured in `config/app_local.php`:
```php
'Datasources' => [
    'default' => [
        'host' => 'db',
        'username' => 'dbuser',
        'password' => 'dbpassword',
        'database' => 'kira_cepat',
    ],
],
```

## Development Workflow

### Creating New Features
1. **Bake Models**: `docker-compose exec app bin/cake bake model ModelName`
2. **Bake Controllers**: `docker-compose exec app bin/cake bake controller ModelName`
3. **Bake Templates**: `docker-compose exec app bin/cake bake template ModelName`
4. **Run Migrations**: `docker-compose exec app bin/cake migrations migrate`

### Testing
```bash
# Run all tests
docker-compose exec app vendor/bin/phpunit

# Run specific test
docker-compose exec app vendor/bin/phpunit tests/TestCase/Controller/UsersControllerTest.php
```

### Code Analysis
```bash
# PHPStan
docker-compose exec app vendor/bin/phpstan analyse

# Psalm
docker-compose exec app vendor/bin/psalm

# PHP Code Sniffer
docker-compose exec app vendor/bin/phpcs
```

## Important Notes

### ⚠️ Docker-First Development
- **ALWAYS** run commands through Docker containers using `docker-compose exec`
- **NEVER** run PHP, MySQL, or composer commands directly on host
- All file paths in commands should use container paths: `/var/www/html/`
- Database host is always `db` (not `localhost` or `127.0.0.1`)

### When Generating Code
- Always use the `db` hostname for database connections (not `localhost`)
- All commands should run inside the Docker container using `docker-compose exec app`
- File paths inside container use `/var/www/html` as the project root
- The project directory is mounted as a volume, so local changes reflect immediately

### Debugging Best Practices
- Check syntax: `docker-compose exec app php -l path/to/file.php`
- View logs: `docker-compose logs -f app`
- Check errors: `docker-compose exec app tail -f logs/error.log`
- Test queries: `docker-compose exec db mysql -u root -proot kira_cepat -e "QUERY"`

### Common Patterns
- Use `TableRegistry::getTableLocator()->get('ModelName')` for loading models
- Use query builder instead of raw SQL when possible
- Always validate and sanitize user input
- Use CakePHP's built-in security features (CSRF protection, etc.)

### Security Best Practices
- Never commit `config/app_local.php` with real credentials
- Use environment variables for sensitive data where possible
- Keep the `debug` flag disabled in production
- Sanitize all user inputs using CakePHP's validation

## Troubleshooting

### Permission Issues
If you encounter permission errors:
```bash
sudo chown -R $USER:$USER /home/ace/kira_cepat
docker-compose exec app chmod -R 777 tmp/ logs/
```

### Database Connection Issues
1. Ensure containers are running: `docker-compose ps`
2. Check database credentials in `config/app_local.php`
3. Verify MySQL is accepting connections: `docker-compose logs db`

### Container Issues
```bash
# Rebuild containers
docker-compose down
docker-compose up -d --build

# Clear cache
docker-compose exec app bin/cake cache clear_all
```

## URLs
- Application: http://localhost:8765
- phpMyAdmin: http://localhost:8080
- MySQL: localhost:3306
