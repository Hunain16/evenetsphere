# 🔄 SQLite to MySQL Migration Guide

## Prerequisites

1. **Install MySQL Server**
   - Download from: https://dev.mysql.com/downloads/mysql/
   - Or use XAMPP/WAMP/MAMP which includes MySQL

2. **Start MySQL Service**
   - Windows: Start MySQL service from Services panel
   - Or start XAMPP/WAMP MySQL service

## Step-by-Step Migration Process

### 1. 🗄️ Create MySQL Database

**Option A: Using MySQL Command Line**
```sql
mysql -u root -p
CREATE DATABASE eventsphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Option B: Using phpMyAdmin (if using XAMPP/WAMP)**
1. Open phpMyAdmin (usually http://localhost/phpmyadmin)
2. Click "New" to create database
3. Name: `eventsphere`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### 2. ⚙️ Update Environment Configuration

✅ **Already Done**: `.env` file updated to use MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventsphere
DB_USERNAME=root
DB_PASSWORD=
```

**Note**: Update `DB_PASSWORD` if your MySQL root user has a password.

### 3. 🔄 Run Database Migration

Execute these commands in order:

```bash
# Clear any cached config
php artisan config:clear

# Test database connection
php artisan db:show

# Run fresh migrations (creates all tables)
php artisan migrate:fresh

# Seed the database with sample data
php artisan db:seed
```

### 4. 🔧 Verify Migration

Check if everything works:

```bash
# List all tables
php artisan db:table --show

# Check specific tables
php artisan tinker
>>> \App\Models\User::count()
>>> \App\Models\Event::count()
>>> exit
```

### 5. 🎯 Test Application

1. **Start Laravel Server**
   ```bash
   php artisan serve
   ```

2. **Test Login**
   - URL: http://127.0.0.1:8000/login
   - Email: `organizer@eventsphere.com`
   - Password: `password123`

3. **Verify Features**
   - Dashboard loads correctly
   - Can create events
   - Database operations work

## 🚨 Troubleshooting

### Connection Issues

**Error**: `SQLSTATE[HY000] [2002] No connection could be made`
**Solution**: 
- Ensure MySQL service is running
- Check DB_HOST, DB_PORT in .env
- Verify database exists

**Error**: `Access denied for user 'root'@'localhost'`
**Solution**:
- Check DB_USERNAME and DB_PASSWORD in .env
- Reset MySQL root password if needed

### Migration Issues

**Error**: `Base table or view not found`
**Solution**:
```bash
php artisan migrate:fresh --seed
```

**Error**: `Database does not exist`
**Solution**:
- Create database manually in MySQL
- Ensure database name matches .env DB_DATABASE

### Performance Optimization

After migration, optimize MySQL:

```sql
-- Connect to MySQL and run:
USE eventsphere;

-- Add indexes for better performance
ALTER TABLE events ADD INDEX idx_organizer_date (organizer_id, event_date);
ALTER TABLE registrations ADD INDEX idx_event_user (event_id, user_id);
ALTER TABLE attendance ADD INDEX idx_event_attended (event_id, attended);

-- Optimize tables
OPTIMIZE TABLE users, events, registrations, attendance;
```

## 📊 Data Verification Queries

After migration, verify data integrity:

```sql
-- Check user counts by role
SELECT role, COUNT(*) as count FROM users GROUP BY role;

-- Check event status distribution
SELECT status, COUNT(*) as count FROM events GROUP BY status;

-- Check registration statistics
SELECT 
    e.title,
    COUNT(r.id) as registrations,
    e.max_participants
FROM events e 
LEFT JOIN registrations r ON e.id = r.event_id 
GROUP BY e.id;
```

## ✅ Success Indicators

Migration is successful when:
- ✅ All tables created without errors
- ✅ Sample data seeded correctly
- ✅ Login works with organizer account
- ✅ Dashboard displays properly
- ✅ Can create/edit events
- ✅ No database connection errors

## 🔄 Rollback (if needed)

To rollback to SQLite:

1. Update `.env`:
   ```env
   DB_CONNECTION=sqlite
   ```

2. Restore SQLite file:
   ```bash
   cp database/database.sqlite.backup database/database.sqlite
   ```

3. Clear config:
   ```bash
   php artisan config:clear
   ```

## 📞 Support

If you encounter issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check MySQL error logs
3. Verify all prerequisites are met
4. Ensure proper file permissions
