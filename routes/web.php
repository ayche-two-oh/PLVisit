<?php

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SecurityGuardController;
use App\Http\Controllers\AdminVisitationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\GuideController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AdminVisitationSettingsController;
use App\Http\Controllers\SuperAdminController;

// =====================
// HOME REDIRECT
// =====================
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'security_guard' => redirect()->route('security.guard'),
            default => redirect()->route('home'),
        };
    }

    return redirect()->route('login');
});

// =====================
// AUTHENTICATION ROUTES
// =====================

// Login routes
Route::get('/login', [UserController::class, 'loginForm'])->name('login');
Route::post('/login', [UserController::class, 'login']);

// Logout
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth')->name('logout');

// Registration routes
Route::get('/register', [UserController::class, 'registerForm'])->name('register.form');
Route::post('/register', [UserController::class, 'register'])->name('register');

// OTP Verification routes
Route::get('/verify-email', [UserController::class, 'showVerifyForm'])->name('user.verify.show');
Route::post('/verify-otp', [UserController::class, 'verifyOtp'])->name('user.verify.otp');
Route::post('/resend-otp', [UserController::class, 'resendOtp'])->name('user.verify.resend');

// =====================
// AUTHENTICATED USER ROUTES
// =====================
Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        $posts = Post::latest()->paginate(5);
        return view('user.home', ['posts' => $posts]);
    })->name('home');

    Route::get('/announcements', function () {
        $posts = Post::latest()->paginate(5);
        return view('user.home', ['posts' => $posts]);
    })->name('announcements');

    Route::get('/about', function () {
        return view('user.about');
    })->name('about');

    Route::get('/ar', function () {
        return view('user.ar');
    })->name('ar');
    
    Route::get('/emergency-routes', [UserController::class, 'emergencyRoutes'])->name('emergency.routes');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::post('/profile/verify', [ProfileController::class, 'verifyProfileOtp'])->name('profile.verify.submit');

    Route::get('/security', [SecurityController::class, 'view'])->name('security');
    Route::put('/security/password', [SecurityController::class, 'updatePassword'])->name('security.password.update');
    Route::post('/security/check-current-password', [SecurityController::class, 'checkCurrentPassword'])->name('security.password.check');

    Route::get('/visitation', [VisitorController::class, 'showForm'])->name('visitation');
    Route::post('/visitation', [VisitorController::class, 'submitForm'])->name('visitation.submit');

    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::get('/help', [GuideController::class, 'guide'])->name('guide');
});

// =====================
// ADMIN ROUTES
// =====================
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminVisitationController::class, 'index'])->name('admin.dashboard');

    Route::redirect('/admin/visitation', '/admin/dashboard')->name('admin.visitation');

    Route::get('/admin/announcement', [PostController::class, 'index'])->name('admin.announcement');
    Route::post('/create-post', [PostController::class, 'createPost'])->name('post.create');
    Route::get('/edit-post/{post}', [PostController::class, 'ShowEditScreen'])->name('post.edit');
    Route::put('/edit-post/{post}', [PostController::class, 'updatePost'])->name('post.update');
    Route::delete('/delete-post/{post}', [PostController::class, 'deletePost'])->name('post.delete');

    Route::post('/admin/approve/{id}', [VisitorController::class, 'approve'])->name('admin.approve');
    Route::post('/admin/reject/{id}', [VisitorController::class, 'reject'])->name('admin.reject');
    Route::post('/admin/visitation/{id}/status', [AdminVisitationController::class, 'updateStatus'])->name('admin.visitation.status');
    
    Route::get('/admin/visitation-settings', [AdminVisitationSettingsController::class, 'index'])->name('admin.visitation.settings');
    Route::patch('/admin/visitation-settings', [AdminVisitationSettingsController::class, 'update'])->name('admin.visitation.settings.update');
});

// =====================
// CORE ADMIN ROUTES
// =====================
Route::middleware(['auth', \App\Http\Middleware\CheckCoreAdmin::class])->group(function () {
    Route::get('/admin/add-admin', [SuperAdminController::class, 'index'])->name('admin.superadmin');
    Route::post('/admin/add-admin/offices', [SuperAdminController::class, 'storeOffice'])->name('admin.superadmin.offices.store');
    Route::post('/admin/add-admin/admins', [SuperAdminController::class, 'storeAdmin'])->name('admin.superadmin.admins.store');
    Route::patch('/admin/add-admin/admins/{admin}', [SuperAdminController::class, 'updateAdmin'])->name('admin.superadmin.admins.update');
    Route::delete('/admin/add-admin/admins/{admin}', [SuperAdminController::class, 'deleteAdmin'])->name('admin.superadmin.admins.delete');

    Route::get('/superadmin/emergency-routes', [SuperAdminController::class, 'indexEmergencyRoutes'])->name('superadmin.emergency');
    Route::post('/superadmin/emergency-routes/store', [SuperAdminController::class, 'storeEmergencyRoute'])->name('superadmin.emergency.store');
    Route::patch('/superadmin/emergency-routes/{emergencyRoute}', [SuperAdminController::class, 'updateEmergencyRoute'])->name('superadmin.emergency.update');
    Route::delete('/superadmin/emergency-routes/{emergencyRoute}', [SuperAdminController::class, 'deleteEmergencyRoute'])->name('superadmin.emergency.delete');
});
// =====================
// SECURITY GUARD ROUTES
// =====================
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':security_guard'])->group(function () {

    Route::get('/security-guard/visitor/{referenceId}', function ($referenceId) {
        $visitor = \App\Models\Visitor::where('reference_id', $referenceId)
            ->where('status', 'approved')
            ->first();

        if (!$visitor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Visitor not found or visitation not approved.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'visitor' => $visitor
        ]);
    })->name('security.guard.visitor');

    Route::get('/security-guard', [SecurityGuardController::class, 'index'])->name('security.guard');
    Route::get('/security-guard/visitation/{id}', [SecurityGuardController::class, 'show'])->name('security.guard.visitation');
    Route::get('/security-guard/scanner', [SecurityGuardController::class, 'scanner'])->name('security.guard.scanner');

    Route::post('/security-guard/verify-visitor', [VisitorController::class, 'verifyVisitor'])->name('security.guard.verifyVisitor');
    Route::post('/security-guard/check-in', [SecurityGuardController::class, 'checkIn'])->name('security.guard.checkIn');
    Route::post('/security-guard/check-out', [SecurityGuardController::class, 'markExit'])->name('security.guard.checkOut');
    Route::post('/security-guard/mark-exit', [SecurityGuardController::class, 'markExit'])->name('security.markExit');
});

// =====================
// TEST EMAIL (DEV ONLY)
// =====================
Route::get('/test-email', function () {
    try {
        Mail::raw('This is a test email from your Laravel application.', function($message) {
            $message->to(env('MAIL_USERNAME'))
                   ->subject('Test Email');
        });
        return 'Test email sent successfully!';
    } catch (\Exception $e) {
        return 'Error sending email: ' . $e->getMessage();
    }
});