<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;





Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //department routes
    Route::get('/departments/index', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/add', [DepartmentController::class, 'add'])->name('departments.add');
    Route::post('/departments/store', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/departments/edit/{id}', [DepartmentController::class, 'edit'])->name('departments.edit');
    Route::post('/departments/update/{id}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::get('/departments/delete/{id}', [DepartmentController::class, 'delete'])->name('departments.delete');

    //employees route
    Route::get('/employees/index', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/add', [EmployeeController::class, 'add'])->name('employees.add');
    Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::post('/employees/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::get('/employees/delete/{id}', [EmployeeController::class, 'delete'])->name('employees.delete');
    Route::get('/employees/view/{id}', [EmployeeController::class, 'view'])->name('employees.view');

    //role routes
    Route::get('/roles/index', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/add', [RoleController::class, 'add'])->name('roles.add');
    Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::get('/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::get('/roles/delete/{id}', [RoleController::class, 'delete'])->name('roles.delete');

    //users route
    Route::get('/users/index', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');

    //leaves route
    Route::get('/leaves/index', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/add', [LeaveController::class, 'add'])->name('leaves.add');
    Route::post('/leaves/store', [LeaveController::class, 'store'])->name('leaves.store');
    Route::get('/leaves/edit/{id}', [LeaveController::class, 'edit'])->name('leaves.edit');
    Route::post('/leaves/update/{id}', [LeaveController::class, 'update'])->name('leaves.update');
    Route::get('/leaves/delete/{id}', [LeaveController::class, 'delete'])->name('leaves.delete');
    Route::get('/leaves/approve/{id}', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::get('/leaves/reject/{id}', [LeaveController::class, 'reject'])->name('leaves.reject');

    //Reports
    Route::get('/reports/leavesummary', [LeaveController::class, 'leaveSummary'])->name('reports.leavesummary');
    Route::get('/reports/leaveshistory', [LeaveController::class, 'leaveHistory'])->name('reports.leaveshistory');


});

Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';
