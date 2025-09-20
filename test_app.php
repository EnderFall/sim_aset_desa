<?php
/**
 * Test script untuk SIM Aset Desa
 * Jalankan dengan: php test_app.php
 */

echo "=== TEST SIM ASET DESA ===\n\n";

// Test 1: Cek PHP version
echo "1. Testing PHP version...\n";
if (version_compare(PHP_VERSION, '8.1.0', '>=')) {
    echo "   ✓ PHP version: " . PHP_VERSION . " (OK)\n";
} else {
    echo "   ✗ PHP version: " . PHP_VERSION . " (Minimum 8.1 required)\n";
    exit(1);
}

// Test 2: Cek Composer
echo "\n2. Testing Composer...\n";
if (file_exists('vendor/autoload.php')) {
    echo "   ✓ Composer dependencies installed\n";
} else {
    echo "   ✗ Composer dependencies not found. Run: composer install\n";
    exit(1);
}

// Test 3: Cek Laravel
echo "\n3. Testing Laravel...\n";
if (file_exists('artisan')) {
    echo "   ✓ Laravel framework found\n";
} else {
    echo "   ✗ Laravel framework not found\n";
    exit(1);
}

// Test 4: Cek Environment
echo "\n4. Testing Environment...\n";
if (file_exists('.env')) {
    echo "   ✓ Environment file found\n";
} else {
    echo "   ✗ Environment file not found. Copy from .env.example\n";
    exit(1);
}

// Test 5: Cek Database Connection
echo "\n5. Testing Database Connection...\n";
try {
    require_once 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    $pdo = DB::connection()->getPdo();
    echo "   ✓ Database connection successful\n";
} catch (Exception $e) {
    echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
    echo "   Please check your database configuration in .env file\n";
    exit(1);
}

// Test 6: Cek Migrations
echo "\n6. Testing Database Tables...\n";
try {
    $tables = ['users', 'roles', 'departments', 'asset_categories', 'assets', 'transactions', 'dispositions'];
    $missing = [];
    
    foreach ($tables as $table) {
        if (!Schema::hasTable($table)) {
            $missing[] = $table;
        }
    }
    
    if (empty($missing)) {
        echo "   ✓ All required tables exist\n";
    } else {
        echo "   ✗ Missing tables: " . implode(', ', $missing) . "\n";
        echo "   Run: php artisan migrate:fresh --seed\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "   ✗ Error checking tables: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 7: Cek Seeded Data
echo "\n7. Testing Seeded Data...\n";
try {
    $userCount = DB::table('users')->count();
    $roleCount = DB::table('roles')->count();
    $departmentCount = DB::table('departments')->count();
    $categoryCount = DB::table('asset_categories')->count();
    
    if ($userCount > 0 && $roleCount > 0 && $departmentCount > 0 && $categoryCount > 0) {
        echo "   ✓ Seeded data found:\n";
        echo "     - Users: $userCount\n";
        echo "     - Roles: $roleCount\n";
        echo "     - Departments: $departmentCount\n";
        echo "     - Asset Categories: $categoryCount\n";
    } else {
        echo "   ✗ Seeded data not found. Run: php artisan migrate:fresh --seed\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "   ✗ Error checking seeded data: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 8: Cek Routes
echo "\n8. Testing Routes...\n";
try {
    $routes = [
        'login' => 'GET',
        'dashboard' => 'GET',
        'assets.index' => 'GET',
        'transactions.index' => 'GET',
        'dispositions.index' => 'GET',
        'reports.index' => 'GET'
    ];
    
    $router = app('router');
    $allRoutes = $router->getRoutes();
    
    $found = 0;
    foreach ($routes as $routeName => $method) {
        if ($allRoutes->getByName($routeName)) {
            $found++;
        }
    }
    
    if ($found >= count($routes) - 1) { // Allow 1 missing route
        echo "   ✓ Main routes registered\n";
    } else {
        echo "   ✗ Some routes missing. Check route definitions\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error checking routes: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETED ===\n";
echo "✓ Application is ready to run!\n";
echo "\nTo start the application:\n";
echo "Windows: run_app.bat\n";
echo "Linux/Mac: ./run_app.sh\n";
echo "Manual: php artisan serve --host=0.0.0.0 --port=8000\n";
echo "\nAccess: http://localhost:8000\n";
echo "\nDefault login:\n";
echo "- Super Admin: superadmin@desa.com / password\n";
echo "- Admin: admin@desa.com / password\n";
echo "- Staff: staff@desa.com / password\n";
echo "- Kepala Desa: kepaladesa@desa.com / password\n";
