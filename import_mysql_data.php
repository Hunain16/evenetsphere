<?php
/**
 * MySQL Data Import Script
 * Run this script to import data into MySQL after migration
 */

require_once 'vendor/autoload.php';

// Load Laravel environment
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    echo "🔄 Starting MySQL data import...\n\n";
    
    // Check if export file exists
    $jsonFile = 'sqlite_data_export.json';
    if (!file_exists($jsonFile)) {
        echo "❌ Export file not found: {$jsonFile}\n";
        echo "Please run: php export_sqlite_data.php first\n";
        exit(1);
    }
    
    // Load exported data
    $exportData = json_decode(file_get_contents($jsonFile), true);
    
    if (empty($exportData)) {
        echo "❌ No data found in export file\n";
        exit(1);
    }
    
    echo "📁 Loaded data from: {$jsonFile}\n";
    echo "📊 Found " . count($exportData) . " tables to import\n\n";
    
    // Disable foreign key checks temporarily
    DB::statement('SET FOREIGN_KEY_CHECKS=0');
    
    $importedTables = 0;
    $totalRecords = 0;
    
    foreach ($exportData as $tableName => $tableData) {
        echo "📊 Importing table: {$tableName}\n";
        
        try {
            // Check if table exists
            if (!Schema::hasTable($tableName)) {
                echo "   ⚠️  Table {$tableName} doesn't exist, skipping...\n";
                continue;
            }
            
            // Clear existing data
            DB::table($tableName)->truncate();
            
            if (!empty($tableData)) {
                // Insert data in chunks to avoid memory issues
                $chunks = array_chunk($tableData, 100);
                $recordCount = 0;
                
                foreach ($chunks as $chunk) {
                    DB::table($tableName)->insert($chunk);
                    $recordCount += count($chunk);
                }
                
                echo "   ✅ Imported {$recordCount} records\n";
                $totalRecords += $recordCount;
            } else {
                echo "   ⚠️  No data to import\n";
            }
            
            $importedTables++;
            
        } catch (Exception $e) {
            echo "   ❌ Error importing {$tableName}: " . $e->getMessage() . "\n";
        }
    }
    
    // Re-enable foreign key checks
    DB::statement('SET FOREIGN_KEY_CHECKS=1');
    
    echo "\n✅ Data import completed!\n";
    echo "📊 Tables imported: {$importedTables}\n";
    echo "📊 Total records: {$totalRecords}\n\n";
    
    // Show final summary
    echo "📋 Import Summary:\n";
    echo "==================\n";
    foreach ($exportData as $table => $data) {
        if (Schema::hasTable($table)) {
            $currentCount = DB::table($table)->count();
            echo sprintf("%-25s: %d records\n", $table, $currentCount);
        }
    }
    
    echo "\n🎉 Migration from SQLite to MySQL completed successfully!\n";
    echo "🔗 Database connection: MySQL\n";
    echo "🗄️  Database name: eventsphere\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}
