<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Role\RoleController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::controller(RoleController::class)->prefix("/admin/role")
    ->group(function() {
        Route::get('/index', 'index')->name('role.index');
        Route::post('/add', 'add')->name('role.add');
        Route::post('/delete', 'delete')->name('role.delete');
});

