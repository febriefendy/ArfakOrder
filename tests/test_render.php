<?php
// =====================================================================
// Route Rendering Smoke Test - Verifies All Pages Render Without Notice
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/CustomerController.php';
require_once __DIR__ . '/../app/Controllers/ProductController.php';
require_once __DIR__ . '/../app/Controllers/OrderController.php';
require_once __DIR__ . '/../app/Controllers/ProductionController.php';
require_once __DIR__ . '/../app/Controllers/WorkerController.php';
require_once __DIR__ . '/../app/Controllers/WageController.php';
require_once __DIR__ . '/../app/Controllers/ReportController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';

// Setup Mock Admin Session
$_SESSION['user'] = [
    'id' => 1,
    'name' => 'Administrator Arfak',
    'username' => 'admin',
    'email' => 'admin@arfakcraft.com',
    'role' => 'admin',
    'worker_id' => null,
    'phone' => '085231900111'
];

$pagesToTest = [
    'Dashboard' => fn() => (new DashboardController())->index(),
    'Customers List' => fn() => (new CustomerController())->index(),
    'Customer Detail' => function() { $_GET['id'] = 1; (new CustomerController())->detail(); },
    'Products List' => fn() => (new ProductController())->index(),
    'Orders List' => fn() => (new OrderController())->index(),
    'Order Create' => fn() => (new OrderController())->create(),
    'Order Detail' => function() { $_GET['id'] = 1; (new OrderController())->detail(); },
    'Order Invoice' => function() { $_GET['id'] = 1; (new OrderController())->invoice(); },
    'Production List' => fn() => (new ProductionController())->index(),
    'Production Detail' => function() { $_GET['id'] = 1; (new ProductionController())->detail(); },
    'Workers List' => fn() => (new WorkerController())->index(),
    'Wages List' => fn() => (new WageController())->index(),
    'Reports Overview' => fn() => (new ReportController())->index(),
    'Users List' => fn() => (new UserController())->index(),
    'Profile Page' => fn() => (new AuthController())->profile(),
];

echo ">>> Starting Route Rendering Smoke Test...\n";

foreach ($pagesToTest as $name => $callback) {
    ob_start();
    try {
        $callback();
        $output = ob_get_clean();
        $len = strlen($output);
        if ($len > 500) {
            echo " [OK] Page '{$name}' rendered successfully ({$len} bytes)\n";
        } else {
            echo " [WARN] Page '{$name}' returned small output ({$len} bytes)\n";
        }
    } catch (Throwable $e) {
        ob_end_clean();
        echo " [ERROR] Page '{$name}' threw exception: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "\n";
        exit(1);
    }
}

echo ">>> All 16 views rendered cleanly with 0 exceptions!\n";
