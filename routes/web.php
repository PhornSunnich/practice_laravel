<?php

use App\Models\Employee;
use App\Models\Job;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\RegisterController;

Route::view('/', 'home');
Route::view('/about', 'about');
Route::view('/project', 'project');
Route::view('/product', 'product');

Route::resource('jobs', JobController::class);
Route::get('/login', [SessionController::class, 'create']);
Route::get('/register', [RegisterController::class, 'create']);
// Route::resource('jobs', JobController::class,[
//     'except' => ['index', 'show']
//     'only' => ['index', 'show']
// ]);


// Route::controller(JobController::class)->group(function(){
//     Route::get('/jobs', 'index');
//     Route::get('/jobs/create', 'create');
//     Route::get('/jobs/{job}', 'show');
//     Route::post('/jobs', 'store');
//     Route::get('/jobs/{job}/edit', 'edit');
//     Route::patch('/jobs/{job}', 'update');
//     Route::delete('/jobs/{job}', 'destroy');
// });

// Route::get('/jobs', [JobController::class, 'index']);
// Route::get('/jobs/create', [JobController::class, 'create']);
// Route::get('/jobs/{job}', [JobController::class, 'show']);
// Route::post('/jobs', [JobController::class, 'store']);
// Route::get('/jobs/{job}/edit', [JobController::class, 'edit']);
// Route::patch('/jobs/{job}', [JobController::class, 'update']);
// Route::delete('/jobs/{job}', [JobController::class, 'destroy']);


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





