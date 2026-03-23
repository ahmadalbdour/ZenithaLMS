# ZenithaLMS - Installation Guide

## Quick Installation

### Prerequisites
- PHP 8.2+
- MySQL 8.0+ or PostgreSQL 12+
- Composer
- Node.js & NPM
- Web Server (Apache/Nginx)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/AhmadBdour1/ZenithaLMS.git
   cd ZenithaLMS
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

4. **Configure database**
   Edit `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=zenithalms
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run installation**
   ```bash
   php artisan migrate --seed
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Set up storage**
   ```bash
   php artisan storage:link
   ```

8. **Start the application**
   ```bash
   php artisan serve
   ```

### Demo Credentials

After installation, you can login with:

- **Admin**: `admin@demo.com` / `demo123`
- **Instructor**: `instructor@demo.com` / `demo123`
- **Student**: `student@demo.com` / `demo123`

### Access URLs

- **Main Site**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`
- **Dashboard**: `http://localhost:8000/dashboard`

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `.env`
   - Ensure database exists
   - Check database server is running

2. **Permission Issues**
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   ```

3. **Asset Build Issues**
   ```bash
   npm install
   npm run build
   ```

### Support

For installation issues:
1. Check system requirements
2. Verify all steps completed
3. Review error logs in `storage/logs/laravel.log`
