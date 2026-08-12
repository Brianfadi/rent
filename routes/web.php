<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('tenant.dashboard');
    })->name('dashboard');

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('properties', \App\Http\Controllers\Admin\PropertyController::class);
        Route::resource('units', \App\Http\Controllers\Admin\UnitController::class);
        Route::get('units/vacant/list', [\App\Http\Controllers\Admin\UnitController::class, 'vacant'])->name('units.vacant');
        Route::get('units/occupied/list', [\App\Http\Controllers\Admin\UnitController::class, 'occupied'])->name('units.occupied');

        Route::resource('tenants', \App\Http\Controllers\Admin\TenantController::class);

        Route::resource('leases', \App\Http\Controllers\Admin\LeaseController::class);
        Route::get('leases/active/list', [\App\Http\Controllers\Admin\LeaseController::class, 'active'])->name('leases.active');
        Route::get('leases/expired/list', [\App\Http\Controllers\Admin\LeaseController::class, 'expired'])->name('leases.expired');

        Route::resource('invoices', \App\Http\Controllers\Admin\InvoiceController::class);
        Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class);

        Route::resource('property-categories', \App\Http\Controllers\Admin\PropertyCategoryController::class);
        Route::resource('inspections', \App\Http\Controllers\Admin\InspectionController::class);

        Route::resource('maintenance', \App\Http\Controllers\Admin\MaintenanceController::class);
        Route::get('maintenance/pending/list', [\App\Http\Controllers\Admin\MaintenanceController::class, 'pending'])->name('maintenance.pending');
        Route::get('maintenance/completed/list', [\App\Http\Controllers\Admin\MaintenanceController::class, 'completed'])->name('maintenance.completed');

        Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/financial', [\App\Http\Controllers\Admin\ReportController::class, 'financial'])->name('reports.financial');
        Route::get('reports/occupancy', [\App\Http\Controllers\Admin\ReportController::class, 'occupancy'])->name('reports.occupancy');
        Route::get('reports/tenants', [\App\Http\Controllers\Admin\ReportController::class, 'tenants'])->name('reports.tenants');
        Route::get('reports/payments', [\App\Http\Controllers\Admin\ReportController::class, 'payments'])->name('reports.payments');

        Route::resource('support-tickets', \App\Http\Controllers\Admin\SupportTicketController::class)->except(['create', 'store']);
        Route::resource('utilities', \App\Http\Controllers\Admin\UtilityController::class);

        Route::resource('documents', \App\Http\Controllers\Admin\DocumentController::class);
        Route::get('documents/{document}/download', [\App\Http\Controllers\Admin\DocumentController::class, 'download'])->name('documents.download');

        Route::get('activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('lease-renewals', [\App\Http\Controllers\Admin\LeaseRenewalController::class, 'index'])->name('lease-renewals.index');
        Route::get('lease-renewals/{renewal}', [\App\Http\Controllers\Admin\LeaseRenewalController::class, 'show'])->name('lease-renewals.show');
        Route::post('lease-renewals/{renewal}/approve', [\App\Http\Controllers\Admin\LeaseRenewalController::class, 'approve'])->name('lease-renewals.approve');
        Route::post('lease-renewals/{renewal}/reject', [\App\Http\Controllers\Admin\LeaseRenewalController::class, 'reject'])->name('lease-renewals.reject');
        Route::get('reports/expenses', [\App\Http\Controllers\Admin\ExpenseReportController::class, 'index'])->name('reports.expenses');

        Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::get('settings/general', [\App\Http\Controllers\Admin\SettingsController::class, 'general'])->name('settings.general');
        Route::post('settings/general', [\App\Http\Controllers\Admin\SettingsController::class, 'updateGeneral'])->name('settings.update-general');
        Route::get('settings/payment', [\App\Http\Controllers\Admin\SettingsController::class, 'payment'])->name('settings.payment');
        Route::post('settings/payment', [\App\Http\Controllers\Admin\SettingsController::class, 'updatePayment'])->name('settings.update-payment');
        Route::get('settings/email', [\App\Http\Controllers\Admin\SettingsController::class, 'email'])->name('settings.email');
        Route::post('settings/email', [\App\Http\Controllers\Admin\SettingsController::class, 'updateEmail'])->name('settings.update-email');
        Route::get('settings/sms', [\App\Http\Controllers\Admin\SettingsController::class, 'sms'])->name('settings.sms');
        Route::post('settings/sms', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSms'])->name('settings.update-sms');
        Route::get('settings/security', [\App\Http\Controllers\Admin\SettingsController::class, 'security'])->name('settings.security');
        Route::post('settings/security', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSecurity'])->name('settings.update-security');
        Route::post('settings/staff', [\App\Http\Controllers\Admin\SettingsController::class, 'createStaff'])->name('settings.staff.create');
        Route::put('settings/users/{user}/toggle', [\App\Http\Controllers\Admin\SettingsController::class, 'toggleUser'])->name('settings.users.toggle');
    });

    Route::prefix('tenant')->name('tenant.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Tenant\DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile', [\App\Http\Controllers\Tenant\ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [\App\Http\Controllers\Tenant\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [\App\Http\Controllers\Tenant\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [\App\Http\Controllers\Tenant\ProfileController::class, 'updatePassword'])->name('profile.update-password');
        Route::post('/profile/photo', [\App\Http\Controllers\Tenant\ProfileController::class, 'uploadPhoto'])->name('profile.update-photo');

        // Property
        Route::get('/property', [\App\Http\Controllers\Tenant\PropertyController::class, 'show'])->name('property.show');

        // Leases
        Route::get('/leases', [\App\Http\Controllers\Tenant\LeaseController::class, 'index'])->name('leases.index');
        Route::get('/leases/{lease}', [\App\Http\Controllers\Tenant\LeaseController::class, 'show'])->name('leases.show');
        Route::get('/leases/renew', [\App\Http\Controllers\Tenant\LeaseController::class, 'renew'])->name('leases.renew');
        Route::post('/leases/renew', [\App\Http\Controllers\Tenant\LeaseController::class, 'submitRenewal'])->name('leases.renew.submit');

        // Payments
        Route::get('/payments/make', [\App\Http\Controllers\Tenant\PaymentController::class, 'makePayment'])->name('payments.make');
        Route::post('/payments/process', [\App\Http\Controllers\Tenant\PaymentController::class, 'processPayment'])->name('payments.process');
        Route::get('/payments/history', [\App\Http\Controllers\Tenant\PaymentController::class, 'history'])->name('payments.history');
        Route::get('/payments/receipt/{payment}', [\App\Http\Controllers\Tenant\PaymentController::class, 'showReceipt'])->name('payments.receipt');
        Route::get('/payments/outstanding', [\App\Http\Controllers\Tenant\PaymentController::class, 'outstanding'])->name('payments.outstanding');

        // Maintenance
        Route::get('/maintenance/create', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'create'])->name('maintenance.create');
        Route::post('/maintenance', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'store'])->name('maintenance.store');
        Route::get('/maintenance', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'index'])->name('maintenance.index');
        Route::get('/maintenance/{maintenance}', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'show'])->name('maintenance.show');
        Route::post('/maintenance/{maintenance}/comment', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'addComment'])->name('maintenance.comment');

        // Documents
        Route::get('/documents', [\App\Http\Controllers\Tenant\DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/lease/{lease}/download', [\App\Http\Controllers\Tenant\DocumentController::class, 'downloadLease'])->name('documents.download.lease');

        // Messages
        Route::get('/messages', [\App\Http\Controllers\Tenant\MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/create', [\App\Http\Controllers\Tenant\MessageController::class, 'create'])->name('messages.create');
        Route::post('/messages', [\App\Http\Controllers\Tenant\MessageController::class, 'store'])->name('messages.store');
        Route::get('/messages/{message}', [\App\Http\Controllers\Tenant\MessageController::class, 'show'])->name('messages.show');

        // Support Tickets
        Route::get('/tickets', [\App\Http\Controllers\Tenant\SupportTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [\App\Http\Controllers\Tenant\SupportTicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [\App\Http\Controllers\Tenant\SupportTicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [\App\Http\Controllers\Tenant\SupportTicketController::class, 'show'])->name('tickets.show');

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\Tenant\NotificationController::class, 'index'])->name('notifications.index');

        // Utilities
        Route::get('/utilities', [\App\Http\Controllers\Tenant\UtilityController::class, 'index'])->name('utilities.index');

        // Visitors
        Route::get('/visitors', [\App\Http\Controllers\Tenant\VisitorController::class, 'index'])->name('visitors.index');
        Route::get('/visitors/create', [\App\Http\Controllers\Tenant\VisitorController::class, 'create'])->name('visitors.create');
        Route::post('/visitors', [\App\Http\Controllers\Tenant\VisitorController::class, 'store'])->name('visitors.store');

        // Complaints
        Route::get('/complaints', [\App\Http\Controllers\Tenant\ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [\App\Http\Controllers\Tenant\ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [\App\Http\Controllers\Tenant\ComplaintController::class, 'store'])->name('complaints.store');

        // Move-Out
        Route::get('/move-out', [\App\Http\Controllers\Tenant\MoveOutController::class, 'create'])->name('moveout.create');
        Route::post('/move-out', [\App\Http\Controllers\Tenant\MoveOutController::class, 'store'])->name('moveout.store');
        Route::get('/move-out/status', [\App\Http\Controllers\Tenant\MoveOutController::class, 'status'])->name('moveout.status');

    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
