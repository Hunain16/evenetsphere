-- EventSphere MySQL Database Setup Script
-- Run this script in your MySQL client to create the database

-- Create database
CREATE DATABASE IF NOT EXISTS eventsphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE eventsphere;

-- Grant privileges (adjust username/password as needed)
-- GRANT ALL PRIVILEGES ON eventsphere.* TO 'root'@'localhost';
-- FLUSH PRIVILEGES;

-- Show database info
SELECT 'EventSphere MySQL database created successfully!' as message;
SHOW DATABASES LIKE 'eventsphere';
