<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controllers
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\Payment\WebhookController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\ResidentController;
use App\Models\Announcement;

// ==========================================
// 1. PUBLIC ROUTES (No login required)
// ==========================================

// Automatically redirect the base URL to the login page
Route::get('/', function () { 
    return redirect('/login'); 
});

// Resident Login
Route::get('/login', function () { return view('login'); })->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit'); // Handles manual resident login

// Resident Registration
Route::get('/register', function () { return view('register'); })->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// Shows the Forgot Password Page
Route::get('/forgot-password', function () { 
    return view('forgot-password'); 
})->name('password.request');

// 2. Processes the Verification and Reset
Route::post('/forgot-password/verify', [App\Http\Controllers\Auth\AuthController::class, 'resetPasswordCustom'])->name('password.update.custom');

// Google Auth
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Admin Login Logic
Route::get('/admin/login', function () { return view('admin.login'); })->name('admin.login');
Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        if (Auth::user()->role !== 'admin') {
            Auth::logout();
            return back()->withErrors(['email' => 'Access denied.']);
        }
        $request->session()->regenerate();
        return redirect()->intended('/admin/dashboard');
    }
    return back()->withErrors(['email' => 'Invalid credentials.']);
});

// PayPal Webhook
Route::post('/webhook/paypal', [WebhookController::class, 'handlePayPalWebhook']);


// ==========================================
// 2. ADMIN ROUTES (Protected by auth)
// ==========================================
Route::middleware(['auth'])->group(function () {
    // Main Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin', function() { return redirect('/admin/dashboard'); }); // Cleaner shortcut
    
    // Admin Actions
    Route::post('/admin/incident/{id}/resolve', [AdminController::class, 'resolveIncident']);

    // Admin Status Controls for Blotter & Certificates
    Route::post('/admin/blotter/{id}/status', function (Request $request, $id) {
        $incident = \App\Models\Incident::findOrFail($id);
        $incident->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Incident status updated successfully!');
    })->name('admin.blotter.update-status');

    Route::post('/admin/certificates/{id}/status', function (Request $request, $id) {
        $docRequest = \App\Models\DocumentRequest::findOrFail($id);
        $docRequest->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status updated successfully!');
    })->name('admin.certificates.update-status');

    // Admin Announcement Routes
    Route::get('/admin/announcements', [AnnouncementController::class, 'index'])->name('admin.announcements');
    Route::post('/admin/announcements', [AnnouncementController::class, 'store'])->name('admin.announcements.store');
    Route::delete('/admin/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('admin.announcements.destroy');

    // Admin Barangay Officials Routes
    Route::get('/admin/officials', [OfficialController::class, 'index'])->name('admin.officials');
    Route::post('/admin/officials', [OfficialController::class, 'store'])->name('admin.officials.store');
    Route::delete('/admin/officials/{id}', [OfficialController::class, 'destroy'])->name('admin.officials.destroy');

    // Admin Resident Management Routes (Full CRUD)
    Route::get('/admin/residents', [ResidentController::class, 'index'])->name('admin.residents');
    Route::post('/admin/residents', [ResidentController::class, 'store'])->name('admin.residents.store');
    Route::put('/admin/residents/{id}', [ResidentController::class, 'update'])->name('admin.residents.update');
    Route::delete('/admin/residents/{id}', [ResidentController::class, 'destroy'])->name('admin.residents.destroy');

    // Sidebar Navigation Routes (Remaining)
    Route::get('/admin/blotter', [AdminController::class, 'blotter'])->name('admin.blotter');
    Route::get('/admin/certificates', [AdminController::class, 'certificates'])->name('admin.certificates');
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/complete-profile', function () { return view('profile.setup'); })->name('profile.setup');
    Route::post('/complete-profile', [ProfileController::class, 'saveSetup'])->name('profile.save');
});


Route::middleware(['auth', 'profile.complete'])->group(function () {
    
    Route::get('/dashboard', function () { 
        $user = auth()->user();

      
        $myRequests = \App\Models\DocumentRequest::where('user_id', $user->id)->latest()->take(5)->get();
        $myIncidents = \App\Models\Incident::where('user_id', $user->id)->latest()->take(5)->get();

      
        $announcements = \App\Models\Announcement::latest()->take(3)->get();

        return view('dashboard', compact('myRequests', 'myIncidents', 'announcements')); 
    })->name('dashboard');
    
    
    Route::get('/report-incident', [IncidentController::class, 'create']);
    Route::post('/incidents', [IncidentController::class, 'store']);

    Route::get('/request-document', function() { return view('request-form'); });
    Route::post('/request-document', [DocumentRequestController::class, 'store']); 

    Route::get('/brgy-officials', function () {
        $officials = \App\Models\Official::orderBy('order', 'asc')->latest()->get();
        return view('officials', compact('officials'));
    })->name('resident.officials');

});

Route::get('/announcements', function () {
  
    $announcements = Announcement::latest()->get();
    
    return view('announcements', compact('announcements'));
});