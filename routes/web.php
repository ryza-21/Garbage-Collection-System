
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// Redirect homepage to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.perform');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.perform');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ==========================================
    // ADMIN ROUTES
    // ==========================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            // Collection Areas
            Route::get('/collection-areas', [AdminController::class, 'collectionAreas'])
                ->name('collection-areas');

            Route::post('/collection-areas', [AdminController::class, 'storeCollectionArea'])
                ->name('collection-areas.store');

            Route::put('/collection-areas/{area}', [AdminController::class, 'updateCollectionArea'])
                ->name('collection-areas.update');

            Route::delete('/collection-areas/{area}', [AdminController::class, 'deleteCollectionArea'])
                ->name('collection-areas.delete');

            // Worker Assignments
            Route::get('/worker-assignments', [AdminController::class, 'workerAssignments'])
                ->name('worker-assignments');

            Route::post('/worker-assignments', [AdminController::class, 'storeWorkerAssignment'])
                ->name('worker-assignments.store');

            Route::put('/worker-assignments/{assignment}', [AdminController::class, 'updateWorkerAssignment'])
                ->name('worker-assignments.update');

            Route::delete('/worker-assignments/{assignment}', [AdminController::class, 'deleteWorkerAssignment'])
                ->name('worker-assignments.delete');

            // Collection Monitoring
            Route::get('/collection-monitoring', [AdminController::class, 'collectionMonitoring'])
                ->name('collection-monitoring');

            Route::put('/collection-monitoring/{monitoring}', [AdminController::class, 'updateCollectionMonitoring'])
                ->name('collection-monitoring.update');

            // Collection Alerts
            Route::get('/collection-alerts', [AdminController::class, 'collectionAlerts'])
                ->name('collection-alerts');

            Route::post('/collection-alerts', [AdminController::class, 'storeCollectionAlert'])
                ->name('collection-alerts.store');

            // Problem Reports
            Route::get('/problem-reports', [AdminController::class, 'problemReports'])
                ->name('problem-reports');

             Route::get('/action-resolution', [AdminController::class, 'actionResolution'])
        ->name('action-resolution');

    Route::post('/action-resolution', [AdminController::class, 'storeActionResolution'])
        ->name('action-resolution.store');

    Route::put('/action-resolution/{resolution}', [AdminController::class, 'updateActionResolution'])
        ->name('action-resolution.update'); 

            // Service History
            Route::get('/service-history', [AdminController::class, 'serviceHistory'])
                ->name('service-history');

            // Admin Notifications
            Route::get('/notifications', [AdminController::class, 'notifications'])
                ->name('notifications');

            Route::post('/notifications/{report}/read', [AdminController::class, 'markNotificationRead'])
                ->name('notifications.read');

            Route::post('/notifications/read-all', [AdminController::class, 'markAllNotificationsRead'])
                ->name('notifications.read-all');

            Route::post('/notifications/{report}/clear', [AdminController::class, 'clearNotification'])
                ->name('notifications.clear');

            Route::post('/notifications/clear-read', [AdminController::class, 'clearReadNotifications'])
                ->name('notifications.clear-read');

            // Account Settings
            Route::get('/account-settings', [AdminController::class, 'accountSettings'])
                ->name('account-settings');
                Route::post('/account-settings', [AdminController::class, 'updateAccountSettings'])
    ->name('account-settings.update');

Route::post('/account-settings/password', [AdminController::class, 'updateAccountPassword'])
    ->name('account-settings.password');

        });

    // ==========================================
    // USER / RESIDENT ROUTES
    // ==========================================

    Route::middleware('role:user')
        ->prefix('user')
        ->name('user.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [UserController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/dashboard/data', [UserController::class, 'dashboardData'])
                ->name('dashboard.data');

            // Collection Schedule
            Route::get('/collection', [UserController::class, 'collection'])
                ->name('collection');

            // Report Collection Problem
            Route::get('/report-problem', [UserController::class, 'reportProblem'])
                ->name('report-problem');

            Route::post('/report-problem', [UserController::class, 'submitReportProblem'])
                ->name('report-problem.submit');

            // My Reports
            Route::get('/reports', [UserController::class, 'reports'])
                ->name('reports');

            // Collection Alerts
            Route::get('/collection-alerts', [UserController::class, 'userCollectionAlerts'])
                ->name('collection-alerts');

            Route::get('/collection-alerts/poll', [UserController::class, 'pollCollectionAlerts'])
                ->name('collection-alerts.poll');

            Route::post('/collection-alerts/{alertId}/read', [UserController::class, 'markCollectionAlertAsRead'])
                ->name('collection-alerts.read');

            // Account Settings
            Route::get('/account-settings', [UserController::class, 'accountSettings'])
                ->name('accountsettings');
            Route::post('/account-settings', [UserController::class, 'updateAccountSettings'])
    ->name('user.accountsettings.update');
        });

});
