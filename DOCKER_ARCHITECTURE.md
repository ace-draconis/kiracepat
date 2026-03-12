# Docker Architecture Documentation

## Overview

This CakePHP application uses a complete production-ready Docker architecture with the following components:

- **Nginx**: High-performance web server
- **PHP-FPM**: FastCGI Process Manager for PHP
- **Supervisor**: Process control system
- **MySQL**: Database server
- **phpMyAdmin**: Database management interface

## Architecture Components

### 1. Application Container (`app`)

**Services Managed by Supervisor:**
- Nginx (web server on port 80)
- PHP-FPM 8.3 (FastCGI process manager on port 9000)

**Technology Stack:**
- Ubuntu 24.04 LTS
- Nginx (latest from Ubuntu repositories)
- PHP 8.3 with extensions (MySQL, MBString, XML, Intl, Curl, Zip, GD, BCMath)
- Supervisor for process management
- Composer for dependency management

**Exposed Port:**
- External: 8765 → Internal: 80 (Nginx)

### 2. Database Container (`db`)

**Technology:**
- MySQL 8.0

**Credentials:**
```
Host: db
Database: kira_cepat
Username: dbuser
Password: dbpassword
Root Password: root
```

**Exposed Port:**
- 3306:3306

### 3. phpMyAdmin Container (`phpmyadmin`)

**Technology:**
- phpMyAdmin (latest)

**Exposed Port:**
- 8080:80

## Directory Structure

```
kira_cepat/
├── docker/
│   ├── nginx/
│   │   └── default.conf          # Nginx virtual host configuration
│   └── supervisor/
│       └── supervisord.conf      # Supervisor process configuration
├── Dockerfile                    # Application container definition
├── docker-compose.yml            # Multi-container orchestration
└── ... (CakePHP application files)
```

## Configuration Files

### Nginx Configuration (`docker/nginx/default.conf`)

**Key Features:**
- Document root: `/var/www/html/webroot`
- PHP-FPM integration via FastCGI
- URL rewriting for CakePHP routing
- Gzip compression enabled
- Static asset caching (30 days)
- Max upload size: 64MB
- Security headers and access restrictions

**Important Locations:**
- `/` - Main application handler with URL rewriting
- `~ \.php$` - PHP file processing via PHP-FPM
- Static assets - Cached with long expiration
- Hidden files - Denied access

### Supervisor Configuration (`docker/supervisor/supervisord.conf`)

**Managed Programs:**

1. **php-fpm**
   - Command: `/usr/sbin/php-fpm8.3 -F`
   - Priority: 5 (starts first)
   - Auto-restart: enabled

2. **nginx**
   - Command: `/usr/sbin/nginx -g "daemon off;"`
   - Priority: 10 (starts after PHP-FPM)
   - Auto-restart: enabled

### PHP-FPM Configuration

**Modified Settings:**
- Listen address: `127.0.0.1:9000` (instead of socket)
- Clear environment: `no` (allows environment variables)

## How It Works

### Container Startup Flow

1. **Docker Compose starts** → Creates network and volumes
2. **MySQL container starts** → Initializes database
3. **App container builds** (if needed) →
   - Installs Nginx, PHP-FPM, Supervisor
   - Copies configuration files
   - Sets up permissions
4. **Supervisor starts** →
   - Launches PHP-FPM (listens on 127.0.0.1:9000)
   - Launches Nginx (listens on port 80)
5. **Application ready** → http://localhost:8765

### Request Flow

```
Browser → localhost:8765
    ↓
Docker Port Mapping (8765→80)
    ↓
Nginx (Container Port 80)
    ↓
Process URL rewriting
    ↓
PHP-FPM (127.0.0.1:9000)
    ↓
CakePHP Application
    ↓
MySQL Database (db:3306)
```

## Advantages of This Architecture

### 1. Production-Ready
- Uses Nginx, a production-grade web server
- PHP-FPM provides better performance than built-in PHP server
- Process management via Supervisor ensures reliability

### 2. Self-Sufficient
- No manual server startup required
- Automatic process recovery if crashes occur
- Starts automatically when container starts

### 3. Scalable
- Easy to add more services (Redis, Queue workers, etc.)
- Can scale horizontally by adding more app containers
- Supervisor makes it easy to add background workers

### 4. Maintainable
- Clear separation of concerns
- Configuration files are versioned
- Easy to customize each component

### 5. Development-Friendly
- Volume mounting for live code changes
- Quick restarts without rebuilding
- Access to logs via Docker

## Usage Commands

### Start/Stop Services

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# Restart app container
docker-compose restart app

# View status
docker-compose ps
```

### Rebuild After Configuration Changes

```bash
# Rebuild and restart
docker-compose down
docker-compose up -d --build

# Rebuild without cache
docker-compose build --no-cache app
docker-compose up -d
```

### View Logs

```bash
# All logs
docker-compose logs -f

# Nginx logs
docker-compose exec app tail -f /var/log/nginx/access.log
docker-compose exec app tail -f /var/log/nginx/error.log

# PHP-FPM logs
docker-compose exec app tail -f /var/log/php8.3-fpm.log

# Supervisor logs
docker-compose exec app tail -f /var/log/supervisor/supervisord.log

# CakePHP logs
docker-compose exec app tail -f logs/error.log
docker-compose exec app tail -f logs/debug.log
```

### Access Container Shell

```bash
# App container
docker-compose exec app bash

# Database shell
docker-compose exec db mysql -u root -proot kira_cepat
```

### Manage Supervisor Processes

```bash
# Access container
docker-compose exec app bash

# Check status
supervisorctl status

# Restart PHP-FPM
supervisorctl restart php-fpm

# Restart Nginx
supervisorctl restart nginx

# Restart all
supervisorctl restart all

# Stop a service
supervisorctl stop nginx

# Start a service
supervisorctl start nginx
```

### Monitor Resource Usage

```bash
# Container stats
docker stats cakephp_app

# Process list inside container
docker-compose exec app ps aux
```

## Troubleshooting

### Container Won't Start

**Check logs:**
```bash
docker-compose logs app
```

**Common issues:**
- Port 8765 already in use → Change port in docker-compose.yml
- Build errors → Check Dockerfile syntax

### Nginx Not Responding

**Check if Nginx is running:**
```bash
docker-compose exec app supervisorctl status nginx
```

**Restart Nginx:**
```bash
docker-compose exec app supervisorctl restart nginx
```

**Check Nginx logs:**
```bash
docker-compose exec app tail -50 /var/log/nginx/error.log
```

### PHP Errors

**Check PHP-FPM status:**
```bash
docker-compose exec app supervisorctl status php-fpm
```

**Restart PHP-FPM:**
```bash
docker-compose exec app supervisorctl restart php-fpm
```

**Check PHP-FPM logs:**
```bash
docker-compose exec app tail -50 /var/log/php8.3-fpm.log
```

### Permission Issues

**Fix file permissions:**
```bash
sudo chown -R $USER:$USER .
docker-compose exec app chown -R www-data:www-data tmp logs
docker-compose exec app chmod -R 775 tmp logs
```

### Database Connection Issues

**Verify database is running:**
```bash
docker-compose ps db
```

**Test connection:**
```bash
docker-compose exec app bin/cake cache clear_all
docker-compose exec app bin/cake schema_cache clear
```

## Customization

### Change PHP Settings

Edit `/etc/php/8.3/fpm/php.ini` in the container or add configuration to Dockerfile:

```dockerfile
RUN echo "upload_max_filesize = 128M" >> /etc/php/8.3/fpm/php.ini && \
    echo "post_max_size = 128M" >> /etc/php/8.3/fpm/php.ini
```

### Add More Nginx Sites

Create additional `.conf` files in `docker/nginx/` and copy them in Dockerfile.

### Add Background Workers

Add to `docker/supervisor/supervisord.conf`:

```ini
[program:queue-worker]
command=/var/www/html/bin/cake queue worker
autostart=true
autorestart=true
user=www-data
stdout_logfile=/dev/stdout
stderr_logfile=/dev/stderr
```

### Enable Xdebug

Add to Dockerfile:
```dockerfile
RUN apt-get install -y php8.3-xdebug && \
    echo "xdebug.mode=debug" >> /etc/php/8.3/fpm/conf.d/20-xdebug.ini
```

## Performance Optimization

### Production Settings

1. **Enable OPcache** (add to Dockerfile):
```dockerfile
RUN echo "opcache.enable=1" >> /etc/php/8.3/fpm/php.ini && \
    echo "opcache.memory_consumption=256" >> /etc/php/8.3/fpm/php.ini
```

2. **Disable debug mode** in `config/app_local.php`:
```php
'debug' => false,
```

3. **Enable caching** in `config/app.php`:
```php
'Cache' => [
    'default' => [
        'className' => 'File',
    ],
],
```

## Security Considerations

### Production Checklist

- [ ] Change all default passwords
- [ ] Disable debug mode
- [ ] Remove phpMyAdmin from production
- [ ] Use HTTPS (add SSL certificates)
- [ ] Restrict database access
- [ ] Enable firewall rules
- [ ] Use environment variables for secrets
- [ ] Regular security updates
- [ ] Implement rate limiting
- [ ] Add security headers in Nginx

### Environment Variables

Consider using `.env` file for production:

```env
DB_HOST=db
DB_NAME=kira_cepat
DB_USER=dbuser
DB_PASS=dbpassword
SECURITY_SALT=your-random-salt-here
```

## Conclusion

This architecture provides a solid foundation for both development and production deployment. The combination of Nginx, PHP-FPM, and Supervisor ensures high performance, reliability, and easy management of your CakePHP application.
