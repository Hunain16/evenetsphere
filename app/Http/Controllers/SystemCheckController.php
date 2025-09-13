<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SystemCheckController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    /**
     * Display system requirements check
     */
    public function index()
    {
        $checks = $this->performSystemChecks();
        return view('admin.system-check', compact('checks'));
    }

    /**
     * Perform comprehensive system checks
     */
    private function performSystemChecks()
    {
        $checks = [];

        // PHP Version Check
        $checks['php_version'] = [
            'name' => 'PHP Version',
            'required' => '8.1.0',
            'current' => PHP_VERSION,
            'status' => version_compare(PHP_VERSION, '8.1.0', '>=') ? 'pass' : 'fail',
            'description' => 'Laravel 11 requires PHP 8.1 or higher'
        ];

        // Required PHP Extensions
        $requiredExtensions = [
            'gd' => 'Required for image processing and QR code generation',
            'mbstring' => 'Required for string manipulation',
            'openssl' => 'Required for encryption and security',
            'pdo' => 'Required for database connections',
            'tokenizer' => 'Required for Laravel framework',
            'xml' => 'Required for XML processing',
            'ctype' => 'Required for character type checking',
            'json' => 'Required for JSON processing',
            'bcmath' => 'Required for arbitrary precision mathematics',
            'fileinfo' => 'Required for file type detection',
            'zip' => 'Required for archive handling'
        ];

        foreach ($requiredExtensions as $extension => $description) {
            $checks["ext_{$extension}"] = [
                'name' => "PHP Extension: {$extension}",
                'required' => 'Enabled',
                'current' => extension_loaded($extension) ? 'Enabled' : 'Disabled',
                'status' => extension_loaded($extension) ? 'pass' : 'fail',
                'description' => $description
            ];
        }

        // Storage Permissions
        $storagePaths = [
            'storage/app' => storage_path('app'),
            'storage/framework' => storage_path('framework'),
            'storage/logs' => storage_path('logs'),
            'bootstrap/cache' => base_path('bootstrap/cache'),
            'public/storage' => public_path('storage')
        ];

        foreach ($storagePaths as $name => $path) {
            $writable = is_writable($path);
            $checks["storage_{$name}"] = [
                'name' => "Storage: {$name}",
                'required' => 'Writable',
                'current' => $writable ? 'Writable' : 'Not Writable',
                'status' => $writable ? 'pass' : 'fail',
                'description' => "Directory must be writable: {$path}"
            ];
        }

        // Environment Configuration
        $envChecks = [
            'APP_KEY' => [
                'name' => 'Application Key',
                'value' => config('app.key'),
                'status' => config('app.key') ? 'pass' : 'fail',
                'description' => 'Application encryption key must be set'
            ],
            'DB_CONNECTION' => [
                'name' => 'Database Connection',
                'value' => config('database.default'),
                'status' => config('database.default') ? 'pass' : 'fail',
                'description' => 'Database connection must be configured'
            ]
        ];

        foreach ($envChecks as $key => $check) {
            $checks["env_{$key}"] = [
                'name' => $check['name'],
                'required' => 'Configured',
                'current' => $check['value'] ? 'Configured' : 'Not Configured',
                'status' => $check['status'],
                'description' => $check['description']
            ];
        }

        // Database Connection Test
        try {
            \DB::connection()->getPdo();
            $checks['database_connection'] = [
                'name' => 'Database Connection Test',
                'required' => 'Connected',
                'current' => 'Connected',
                'status' => 'pass',
                'description' => 'Successfully connected to database'
            ];
        } catch (\Exception $e) {
            $checks['database_connection'] = [
                'name' => 'Database Connection Test',
                'required' => 'Connected',
                'current' => 'Failed: ' . $e->getMessage(),
                'status' => 'fail',
                'description' => 'Unable to connect to database'
            ];
        }

        // Image Processing Test
        if (extension_loaded('gd')) {
            try {
                $image = imagecreate(100, 100);
                $checks['image_processing'] = [
                    'name' => 'Image Processing Test',
                    'required' => 'Working',
                    'current' => 'Working',
                    'status' => 'pass',
                    'description' => 'GD extension is working properly'
                ];
                imagedestroy($image);
            } catch (\Exception $e) {
                $checks['image_processing'] = [
                    'name' => 'Image Processing Test',
                    'required' => 'Working',
                    'current' => 'Failed: ' . $e->getMessage(),
                    'status' => 'fail',
                    'description' => 'GD extension has issues'
                ];
            }
        } else {
            $checks['image_processing'] = [
                'name' => 'Image Processing Test',
                'required' => 'Working',
                'current' => 'GD Extension Not Available',
                'status' => 'warning',
                'description' => 'QR codes and image processing will use fallback methods'
            ];
        }

        return $checks;
    }

    /**
     * Get system information as JSON
     */
    public function getSystemInfo()
    {
        $info = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'extensions' => get_loaded_extensions(),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];

        return response()->json($info);
    }
}
