<?php
/**
 * SQLite to MySQL Data Export Script
 * Run this script to export data from SQLite before switching to MySQL
 */

require_once 'vendor/autoload.php';

// Load Laravel environment
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    echo "🔄 Starting SQLite data export...\n\n";
    
    // Get all table names
    $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
    
    $exportData = [];
    
    foreach ($tables as $table) {
        $tableName = $table->name;
        echo "📊 Exporting table: {$tableName}\n";
        
        // Get table data
        $data = DB::table($tableName)->get()->toArray();
        
        if (!empty($data)) {
            $exportData[$tableName] = array_map(function($row) {
                return (array) $row;
            }, $data);
            
            echo "   ✅ Exported " . count($data) . " records\n";
        } else {
            echo "   ⚠️  No data found\n";
        }
    }
    
    // Save to JSON file
    $jsonFile = 'sqlite_data_export.json';
    file_put_contents($jsonFile, json_encode($exportData, JSON_PRETTY_PRINT));
    
    echo "\n✅ Data export completed!\n";
    echo "📁 Data saved to: {$jsonFile}\n";
    echo "📊 Total tables exported: " . count($exportData) . "\n\n";
    
    // Show summary
    echo "📋 Export Summary:\n";
    echo "==================\n";
    foreach ($exportData as $table => $data) {
        echo sprintf("%-25s: %d records\n", $table, count($data));
    }
    
    echo "\n🎯 Next Steps:\n";
    echo "1. Create MySQL database using: database_migration_script.sql\n";
    echo "2. Update .env file to use MySQL (already done)\n";
    echo "3. Run: php artisan migrate:fresh\n";
    echo "4. Run: php import_mysql_data.php\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}
