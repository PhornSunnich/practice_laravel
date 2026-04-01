<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Employee;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// ====================== PUBLIC ROUTES ======================
Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store']);

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// ====================== PROTECTED ROUTES ======================
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect('/products');           // After login → go to Products
    });

    Route::resource('jobs', JobController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    // Optional: Add more pages here
    Route::view('/about', 'about')->name('about');
    Route::view('/project', 'project')->name('project');

    
Route::get('/page1', function(){
    return view('page1');
});

Route::get('/employees/create', function () {
    return view('employees.create');
});

Route::post('/employees', function () {
    request()->validate([
        'name'    => 'required',
        'email'   => 'required|email|unique:employees',
    ]);

    Employee::create(request()->only([
        'name', 'gender', 'phone', 'email', 'address', 'note'
    ]));

    return redirect('/employees')->with('success', 'Employee added!');
});

Route::get('/employees', function(){
   $employees = Employee::all();
   return view('employees', ['employees'=>$employees]);
});

Route::get('/employees/{id}', function($id) {
    return view('employeesDetail', ['employee' => Employee::find($id)]);
});



    // Logout
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});