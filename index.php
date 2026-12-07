<?php
// =====================================================================
// ArfakOrder - Front Controller & Main Router
// Sistem Informasi Manajemen Pesanan & Monitoring Produksi UMKM Arfak Craft
// =====================================================================

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/helpers.php';

// Load Controllers
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/DashboardController.php';
require_once __DIR__ . '/app/Controllers/CustomerController.php';
require_once __DIR__ . '/app/Controllers/ProductController.php';
require_once __DIR__ . '/app/Controllers/OrderController.php';
require_once __DIR__ . '/app/Controllers/ProductionController.php';
require_once __DIR__ . '/app/Controllers/WorkerController.php';
require_once __DIR__ . '/app/Controllers/WageController.php';
require_once __DIR__ . '/app/Controllers/ReportController.php';
require_once __DIR__ . '/app/Controllers/UserController.php';

$page = $_GET['page'] ?? 'dashboard';

// Public Auth Routes
if ($page === 'login') {
    (new AuthController())->showLogin();
    exit;
}
if ($page === 'login_process') {
    (new AuthController())->processLogin();
    exit;
}

// Ensure Authentication for all protected routes
requireAuth();

// Route Dispatcher
match ($page) {
    // Auth & Profile
    'logout' => (new AuthController())->logout(),
    'profile' => (new AuthController())->profile(),
    'profile_update' => (new AuthController())->updateProfile(),
    'password_change' => (new AuthController())->changePassword(),

    // Dashboard
    'dashboard' => (new DashboardController())->index(),

    // Customers
    'customers' => (new CustomerController())->index(),
    'customers_detail' => (new CustomerController())->detail(),
    'customers_store' => (new CustomerController())->store(),
    'customers_update' => (new CustomerController())->update(),
    'customers_delete' => (new CustomerController())->delete(),

    // Products & Categories
    'products' => (new ProductController())->index(),
    'products_store' => (new ProductController())->store(),
    'products_update' => (new ProductController())->update(),
    'products_delete' => (new ProductController())->delete(),
    'categories' => (new ProductController())->categories(),
    'categories_store' => (new ProductController())->categoryStore(),
    'categories_update' => (new ProductController())->categoryUpdate(),
    'categories_delete' => (new ProductController())->categoryDelete(),

    // Orders
    'orders' => (new OrderController())->index(),
    'orders_create' => (new OrderController())->create(),
    'orders_store' => (new OrderController())->store(),
    'orders_detail' => (new OrderController())->detail(),
    'orders_edit' => (new OrderController())->edit(),
    'orders_update' => (new OrderController())->update(),
    'orders_cancel' => (new OrderController())->cancel(),
    'orders_delete' => (new OrderController())->delete(),
    'orders_invoice' => (new OrderController())->invoice(),

    // Production Monitoring & Logs
    'production' => (new ProductionController())->index(),
    'production_detail' => (new ProductionController())->detail(),
    'production_update_progress' => (new ProductionController())->updateProgress(),
    'production_assign_worker' => (new ProductionController())->assignWorker(),
    'production_delete' => (new ProductionController())->delete(),

    // Workers
    'workers' => (new WorkerController())->index(),
    'workers_store' => (new WorkerController())->store(),
    'workers_update' => (new WorkerController())->update(),
    'workers_delete' => (new WorkerController())->delete(),

    // Piece-Rate Wages (Upah Borongan)
    'wages' => (new WageController())->index(),
    'wages_update_status' => (new WageController())->updateStatus(),
    'wages_print' => (new WageController())->printSlip(),

    // Reports
    'reports' => (new ReportController())->index(),
    'reports_print' => (new ReportController())->print(),

    // User Management (Admin Only)
    'users' => (new UserController())->index(),
    'users_store' => (new UserController())->store(),
    'users_update' => (new UserController())->update(),
    'users_delete' => (new UserController())->delete(),

    // 404 Fallback
    default => (new DashboardController())->index()
};
