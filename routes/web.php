<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    if ($user->role === 'employee') {
        return redirect()->route('employee.dashboard');
    }
    abort(403);
})->middleware(['auth', 'verified', 'role:admin,employee'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// role-specific dashboards
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::get('/employee/dashboard', function () {
    return view('employee.dashboard');
})->middleware(['auth', 'role:employee'])->name('employee.dashboard');

// api-style route for customer profile
Route::prefix('api')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/profile', function () {
        return response()->json(['user' => auth()->user()]);
    });
});

require __DIR__.'/auth.php';
