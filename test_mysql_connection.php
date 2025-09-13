<?php
/**
 * Test MySQL Connection Script
 */

echo "🔍 Testing MySQL Connection...\n\n";

// Test basic MySQL connection
$host = '127.0.0.1';
$port = 3306;
$username = 'root';
$password = '';

try {
    echo "📡 Testing MySQL server connection...\n";
    $pdo = new PDO("mysql:host={$host};port={$port}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ MySQL server connection successful!\n\n";
    
    // Check if database exists
    echo "🗄️ Checking for 'eventsphere' database...\n";
    $stmt = $pdo->query("SHOW DATABASES LIKE 'eventsphere'");
    $dbExists = $stmt->rowCount() > 0;
    
    if ($dbExists) {
        echo "✅ Database 'eventsphere' exists!\n\n";
    } else {
        echo "⚠️ Database 'eventsphere' does not exist.\n";
        echo "🔧 Creating database...\n";
        
        $pdo->exec("CREATE DATABASE eventsphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "✅ Database 'eventsphere' created successfully!\n\n";
    }
    
    // Test connection to specific database
    echo "🔗 Testing connection to 'eventsphere' database...\n";
    $pdo = new PDO("mysql:host={$host};port={$port};dbname=eventsphere", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connection to 'eventsphere' database successful!\n\n";
    
    echo "🎉 MySQL setup is ready for Laravel migration!\n";
    echo "📋 Next steps:\n";
    echo "1. Run: php artisan migrate:fresh\n";
    echo "2. Run: php artisan db:seed\n";
    echo "3. Test your application\n";
    
} catch (PDOException $e) {
    echo "❌ MySQL Connection Error: " . $e->getMessage() . "\n\n";
    
    echo "🔧 Troubleshooting:\n";
    echo "1. Ensure MySQL server is running\n";
    echo "2. Check if XAMPP/WAMP MySQL service is started\n";
    echo "3. Verify MySQL credentials in .env file\n";
    echo "4. Check if port 3306 is available\n\n";
    
    echo "💡 Common solutions:\n";
    echo "- Start XAMPP Control Panel and start MySQL\n";
    echo "- Or install MySQL Server separately\n";
    echo "- Check Windows Services for MySQL service\n";
}
?>
