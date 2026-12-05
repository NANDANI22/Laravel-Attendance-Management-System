<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Middleware;

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login' , [App\Http\Controllers\UserController::class , 'login']);

Route::get('/admin' , function(){
    return view('admin');
})->middleware('admin');

Route::post('/admin' , [App\Http\Controllers\UserController::class , 'admin']);
Route::get('/createAdmin' , [App\Http\Controllers\UserController::class, 'createAdmin']);
Route::post('/logout' , [App\Http\Controllers\UserController::class , 'logout']);
Route::get('/logout' , function(){
    return redirect('/login');
});

//yaha normal users url m na jaye directly create k and group dono routes k liye 
Route::middleware(['auth' , 'admin']) -> group(function(){
    Route::get('/create' , [App\Http\Controllers\UserController::class , 'create']);//yaha form create hoga 
Route::post('/create' , [App\Http\Controllers\UserController::class , 'register']);//yaha form submit hoga 
Route::get('/read' , [App\Http\Controllers\UserController::class , 'read']);
Route::get('/update/{id}' , [App\Http\Controllers\UserController::class , 'update']);//edit form show 
Route::put('/update/{id}' , [App\Http\Controllers\UserController::class , 'saveUpdate']);//edit form update 
Route::delete('/delete/{id}' , [App\Http\Controllers\UserController::class , 'userDelete']);
Route::get('/delete-list' , [App\Http\Controllers\UserController::class , 'deleteList']);
Route::get('/settingAdmin' , [UserController::class , 'settingAdmin']);
Route::post('/updateAdminProfile', [UserController::class, 'updateAdminProfile'])
    ->name('updateAdminProfile');
Route::post('/updateAdminPassword'  , [UserController::class , 'updateAdminPassword'])
->name('updateAdminPassword');
}); 
Route::get('/attendance' , [App\Http\Controllers\UserController::class, 'attendance']);
Route::post('/saveAttendance' , [App\Http\Controllers\UserController::class, 'saveAttendance'])->name('saveAttendance');
Route::get('/userRead' , [App\Http\Controllers\UserController::class,'userRead'])->middleware('user');
Route::post('/submitLeave' , [App\Http\Controllers\UserController::class,'submitLeave'])->middleware('auth');
Route::post('/approveLeave/{id}', [UserController::class, 'approveLeave'])->middleware('auth', 'admin');
Route::post('/rejectLeave/{id}', [UserController::class, 'rejectLeave'])->middleware('auth', 'admin');
Route::post('/markLeave' , [UserController::class, 'markLeave'])->middleware(['auth', 'admin'])
    ->name('markHoliday');
Route::post('/yearlyHoliday' , [UserController::class, 'yearlyHoliday'])->middleware(['auth' , 'admin']);
Route::put('/updateHoliday/{id}', [UserController::class, 'updateHoliday'])
    ->middleware(['auth', 'admin']);
    Route::delete('/deleteHoliday/{id}', [UserController::class, 'deleteHoliday'])
    ->middleware(['auth', 'admin']);
    Route::post('/yearlyHolidayUser' , [UserController::class, 'yearlyHolidayUser'])->middleware(['auth' , 'admin']);
    Route::post('/medicalRequest' , [UserController::class, 'medicalRequest'])->middleware(['auth' , 'admin']);
Route::get('/adminYearlyPage', [UserController::class, 'adminYearlyPage'])
    ->middleware(['auth', 'admin'])
    ->name('yearlyHolidays');
   Route::post('/storeYearlyHoliday', [UserController::class, 'storeYearlyHoliday'])
    ->middleware(['auth', 'admin'])
    ->name('storeYearlyHoliday');
    Route::get('/getYearlyHolidays', [UserController::class, 'getYearlyHolidays'])
    ->middleware(['auth', 'admin'])
    ->name('getYearlyHolidays');
    Route::delete('/deleteYearlyHoliday/{id}', [UserController::class, 'deleteYearlyHoliday'])
    ->middleware(['auth', 'admin'])
    ->name('deleteYearlyHoliday');
    Route::get('/userMedicalLeave', [UserController::class, 'userMedicalLeave']);
