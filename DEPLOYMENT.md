# Deployment Guide

Panduan lengkap untuk deployment Laporin Lingkungan ke production environment.

## 🚀 Prerequisites

### Server Requirements

- **PHP:** 7.4 atau lebih tinggi
- **MySQL:** 5.7 atau lebih tinggi (8.0 recommended)
- **Web Server:** Apache 2.4+ atau Nginx 1.18+
- **SSL Certificate:** Untuk HTTPS
- **Memory:** Minimum 512MB RAM
- **Storage:** Minimum 1GB free space

### PHP Extensions

```bash
# Required PHP extensions
php-mysql
php-mysqli
php-json
php-session
php-mbstring
php-curl
php-gd
php-zip
php-xml
php-opcache
```

## 📦 Installation Methods

### Method 1: Manual Installation

#### 1. Download Source Code

```bash
# Clone repository
git clone https://github.com/your-repo/LaporLingkungan.git
cd LaporLingkungan

# Atau download ZIP file
wget https://github.com/your-repo/LaporLingkungan/archive/main.zip
unzip main.zip
cd LaporLingkungan-main
```

#### 2. Upload to Server

```bash
# Upload files to web server directory
scp -r ./* user@your-server:/var/www/html/laporin/

# Atau menggunakan FTP/SFTP client
```

#### 3. Set Permissions

```bash
# Set proper file permissions
chmod 755 /var/www/html/laporin/
chmod 644 /var/www/html/laporin/*.php
chmod 755 /var/www/html/laporin/uploads/
chmod 600 /var/www/html/laporin/db.php
chmod 644 /var/www/html/laporin/.htaccess

# Set ownership (adjust user/group as needed)
chown -R www-data:www-data /var/www/html/laporin/
```

### Method 2: Using Composer

```bash
# Install Composer dependencies
composer install --no-dev --optimize-autoloader

# Install frontend dependencies
npm install --production
npm run build
```

### Method 3: Docker Deployment

```dockerfile
# Dockerfile
FROM php:7.4-apache

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html/
RUN chmod 755 /var/www/html/uploads/

# Enable Apache modules
RUN a2enmod rewrite

EXPOSE 80
```

```yaml
# docker-compose.yml
version: '3.8'
services:
  web:
    build: .
    ports:
      - "80:80"
    depends_on:
      - db
    environment:
      - DB_HOST=db
      - DB_USER=laporin
      - DB_PASS=your_password
      - DB_NAME=laporin_lingkungan

  db:
    image: mysql:8.0
    environment:
      - MYSQL_DATABASE=laporin_lingkungan
      - MYSQL_USER=laporin
      - MYSQL_PASSWORD=your_password
      - MYSQL_ROOT_PASSWORD=root_password
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

## 🗄️ Database Setup

### 1. Create Database

```sql
-- Create database
CREATE DATABASE laporin_lingkungan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user
CREATE USER 'laporin'@'localhost' IDENTIFIED BY 'your_secure_password';

-- Grant privileges
GRANT ALL PRIVILEGES ON laporin_lingkungan.* TO 'laporin'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Import Database Schema

```bash
# Import database schema
mysql -u laporin -p laporin_lingkungan < database.sql
```

### 3. Configure Database Connection

Edit `db.php`:

```php
<?php
$host = 'localhost';
$username = 'laporin';
$password = 'your_secure_password';
$database = 'laporin_lingkungan';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
```

## 🌐 Web Server Configuration

### Apache Configuration

```apache
# /etc/apache2/sites-available/laporin.conf
<VirtualHost *:80>
    ServerName laporin.yourdomain.com
    DocumentRoot /var/www/html/laporin
    
    <Directory /var/www/html/laporin>
        AllowOverride All
        Require all granted
    </Directory>
    
    # Security headers
    Header always set X-Frame-Options SAMEORIGIN
    Header always set X-Content-Type-Options nosniff
    Header always set X-XSS-Protection "1; mode=block"
    
    # Enable compression
    <IfModule mod_deflate.c>
        AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/xml+rss application/json
    </IfModule>
    
    # Enable caching
    <IfModule mod_expires.c>
        ExpiresActive On
        ExpiresByType text/css "access plus 1 month"
        ExpiresByType application/javascript "access plus 1 month"
        ExpiresByType image/png "access plus 1 month"
        ExpiresByType image/jpg "access plus 1 month"
        ExpiresByType image/jpeg "access plus 1 month"
    </IfModule>
    
    ErrorLog ${APACHE_LOG_DIR}/laporin_error.log
    CustomLog ${APACHE_LOG_DIR}/laporin_access.log combined
</VirtualHost>
```

### Nginx Configuration

```nginx
# /etc/nginx/sites-available/laporin
server {
    listen 80;
    server_name laporin.yourdomain.com;
    root /var/www/html/laporin;
    index index.php index.html;

    # Security headers
    add_header X-Frame-Options SAMEORIGIN;
    add_header X-Content-Type-Options nosniff;
    add_header X-XSS-Protection "1; mode=block";

    # Handle PHP files
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Handle uploads
    location /uploads/ {
        try_files $uri =404;
    }

    # Enable gzip compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript;

    # Cache static files
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1M;
        add_header Cache-Control "public, immutable";
    }

    # Security: block access to sensitive files
    location ~ /\. {
        deny all;
    }

    location ~ \.(htaccess|htpasswd|env|log|sql)$ {
        deny all;
    }
}
```

## 🔒 SSL/HTTPS Configuration

### Let's Encrypt (Recommended)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache

# Get SSL certificate
sudo certbot --apache -d laporin.yourdomain.com

# Auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

### Manual SSL Certificate

```apache
# Apache SSL configuration
<VirtualHost *:443>
    ServerName laporin.yourdomain.com
    DocumentRoot /var/www/html/laporin
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    SSLCertificateChainFile /path/to/chain.crt
    
    # Redirect HTTP to HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
```

## 🔧 Environment Configuration

### Production Settings

```php
// config/production.php
<?php
// Error reporting (disable in production)
error_reporting(0);
ini_set('display_errors', 0);

// Session security
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);

// Performance settings
ini_set('opcache.enable', 1);
ini_set('opcache.memory_consumption', 128);
ini_set('opcache.interned_strings_buffer', 8);
ini_set('opcache.max_accelerated_files', 4000);
?>
```

### Environment Variables

```bash
# .env file
DB_HOST=localhost
DB_USER=laporin
DB_PASS=your_secure_password
DB_NAME=laporin_lingkungan

APP_ENV=production
APP_DEBUG=false
APP_URL=https://laporin.yourdomain.com

UPLOAD_MAX_SIZE=32M
POST_MAX_SIZE=64M
```

## 📊 Performance Optimization

### PHP Optimization

```ini
; php.ini optimizations
memory_limit = 256M
max_execution_time = 300
max_input_time = 300
post_max_size = 64M
upload_max_filesize = 32M

; OPcache settings
opcache.enable = 1
opcache.memory_consumption = 128
opcache.interned_strings_buffer = 8
opcache.max_accelerated_files = 4000
opcache.revalidate_freq = 2
opcache.fast_shutdown = 1
```

### Database Optimization

```sql
-- MySQL optimizations
SET GLOBAL innodb_buffer_pool_size = 256M;
SET GLOBAL query_cache_size = 64M;
SET GLOBAL max_connections = 200;

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_laporan_user_id ON laporan(user_id);
CREATE INDEX idx_laporan_status ON laporan(status);
CREATE INDEX idx_laporan_tanggal ON laporan(tanggal_laporan);
```

### Caching

```php
// Implement caching for frequently accessed data
function getCachedData($key, $callback, $ttl = 3600) {
    $cache_file = "cache/{$key}.cache";
    
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $ttl) {
        return unserialize(file_get_contents($cache_file));
    }
    
    $data = $callback();
    file_put_contents($cache_file, serialize($data));
    return $data;
}
```

## 🔍 Monitoring & Logging

### Error Logging

```php
// Custom error logging
function logError($message, $level = 'ERROR') {
    $log_file = 'logs/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[{$timestamp}] {$level}: {$message}" . PHP_EOL;
    
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}
```

### Performance Monitoring

```bash
# Monitor server resources
htop
iotop
nethogs

# Monitor web server logs
tail -f /var/log/apache2/laporin_access.log
tail -f /var/log/apache2/laporin_error.log
```

## 🔄 Backup Strategy

### Database Backup

```bash
#!/bin/bash
# backup.sh
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backup/database"
DB_NAME="laporin_lingkungan"

# Create backup
mysqldump -u laporin -p$DB_PASSWORD $DB_NAME > $BACKUP_DIR/backup_$DATE.sql

# Compress backup
gzip $BACKUP_DIR/backup_$DATE.sql

# Keep only last 7 days
find $BACKUP_DIR -name "backup_*.sql.gz" -mtime +7 -delete
```

### File Backup

```bash
#!/bin/bash
# file_backup.sh
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backup/files"
SOURCE_DIR="/var/www/html/laporin"

# Create backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz $SOURCE_DIR

# Keep only last 7 days
find $BACKUP_DIR -name "files_*.tar.gz" -mtime +7 -delete
```

## 🚨 Security Checklist

- [ ] HTTPS enabled
- [ ] SSL certificate installed
- [ ] Security headers configured
- [ ] File permissions set correctly
- [ ] Database user has minimal privileges
- [ ] Error reporting disabled
- [ ] Backup strategy implemented
- [ ] Firewall configured
- [ ] Regular security updates scheduled
- [ ] Monitoring and logging enabled

## 📞 Troubleshooting

### Common Issues

1. **500 Internal Server Error**
   - Check file permissions
   - Check PHP error logs
   - Verify database connection

2. **404 Not Found**
   - Check .htaccess file
   - Verify Apache/Nginx configuration
   - Check file paths

3. **Database Connection Error**
   - Verify database credentials
   - Check MySQL service status
   - Test connection manually

4. **Upload Issues**
   - Check upload directory permissions
   - Verify PHP upload settings
   - Check file size limits

### Debug Mode

```php
// Enable debug mode temporarily
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Add debug logging
error_log("Debug: " . print_r($variable, true));
```

## 📈 Scaling Considerations

### Horizontal Scaling

- Use load balancer (HAProxy, Nginx)
- Implement session sharing (Redis)
- Use CDN for static assets
- Database replication

### Vertical Scaling

- Increase server resources
- Optimize database queries
- Implement caching layers
- Use SSD storage

---

**Laporin Lingkungan siap untuk production deployment! 🚀** 