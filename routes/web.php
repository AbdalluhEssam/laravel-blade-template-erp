<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchasingController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\OperationsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\AuditLogsController;
use App\Http\Controllers\IntegrationsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Language Switching
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function ($locale) {
    $supported = ['en', 'ar'];
    if (in_array($locale, $supported)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,    'index'])->name('login');
    Route::post('/login',   [LoginController::class,    'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register',[RegisterController::class, 'store'])->name('register.store');
    Route::get('/forgot-password', [LoginController::class, 'forgotPassword'])->name('password.forgot');
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'sg.locale'])->group(function () {

    // Root redirect
    Route::get('/', fn() => redirect()->route('dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRM
    Route::get('/crm', [CrmController::class, 'index'])->name('crm.index');

    // Sales
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

    // Purchasing
    Route::get('/purchasing', [PurchasingController::class, 'index'])->name('purchasing.index');

    // Accounting
    Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');

    // HR
    Route::get('/hr', [HrController::class, 'index'])->name('hr.index');

    // Projects
    Route::get('/projects', [ProjectsController::class, 'index'])->name('projects.index');

    // Operations
    Route::get('/operations', [OperationsController::class, 'index'])->name('operations.index');

    // Reports
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // Companies
    Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');

    // Users
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');

    // Roles
    Route::get('/settings/roles', [RolesController::class, 'index'])->name('roles.index');

    // Audit Logs
    Route::get('/audit-logs', [AuditLogsController::class, 'index'])->name('audit-logs.index');

    // Integrations
    Route::get('/integrations', [IntegrationsController::class, 'index'])->name('integrations.index');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

});

/*
|--------------------------------------------------------------------------
| DEMO MODE: Allow viewing pages without authentication
| (Remove this in production)
|--------------------------------------------------------------------------
*/
Route::middleware(['sg.locale'])->group(function () {
    Route::get('/demo/dashboard',    [DashboardController::class, 'index'])->name('demo.dashboard');
    Route::get('/demo/crm',          [CrmController::class, 'index'])->name('demo.crm');
    Route::get('/demo/sales',        [SalesController::class, 'index'])->name('demo.sales');
    Route::get('/demo/inventory',    [InventoryController::class, 'index'])->name('demo.inventory');
    Route::get('/demo/purchasing',   [PurchasingController::class, 'index'])->name('demo.purchasing');
    Route::get('/demo/accounting',   [AccountingController::class, 'index'])->name('demo.accounting');
    Route::get('/demo/hr',           [HrController::class, 'index'])->name('demo.hr');
    Route::get('/demo/projects',     [ProjectsController::class, 'index'])->name('demo.projects');
    Route::get('/demo/operations',   [OperationsController::class, 'index'])->name('demo.operations');
    Route::get('/demo/reports',      [ReportsController::class, 'index'])->name('demo.reports');
    Route::get('/demo/analytics',    [AnalyticsController::class, 'index'])->name('demo.analytics');
    Route::get('/demo/companies',    [CompaniesController::class, 'index'])->name('demo.companies');
    Route::get('/demo/users',        [UsersController::class, 'index'])->name('demo.users');
    Route::get('/demo/roles',        [RolesController::class, 'index'])->name('demo.roles');
    Route::get('/demo/audit-logs',   [AuditLogsController::class, 'index'])->name('demo.audit-logs');
    Route::get('/demo/integrations', [IntegrationsController::class, 'index'])->name('demo.integrations');
    Route::get('/demo/settings',     [SettingsController::class, 'index'])->name('demo.settings');
});
