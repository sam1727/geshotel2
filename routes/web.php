<?php

use App\Models\rooms;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','App\Http\Controllers\UserController@index');
Route::get('/welcome', function () {
    return view('user.welcome');
})->name('user.welcome');
Route::get('user/login', [App\Http\Controllers\UserController::class, 'showLoginForm'])->name('login.form');
Route::post('user/login','App\Http\Controllers\UserController@login')->name('user.login');
Route::get('/role/list','App\Http\Controllers\RoleController@index')->name('role.list');
Route::get('user/register','App\Http\Controllers\UserController@getform')->name('user.register');
Route::post('user/register/save','App\Http\Controllers\UserController@register')->name('register.save');
Route::get('user/list','App\Http\Controllers\UserController@list')->name('user.list');
Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('user.index');

Route::get('/users/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('user.edit');

Route::put('/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('user.update');
Route::delete('user/{id}/delete','App\Http\Controllers\UserController@destroy')->name('user.delete');


Route::get('room/list', [App\Http\Controllers\roomsController::class, 'index'])->name('rooms.listrooms');
Route::get('room/create', [App\Http\Controllers\roomsController::class, 'create'])->name('rooms.roomsregister');
Route::post('room/store', [App\Http\Controllers\roomsController::class, 'store'])->name('rooms.store');
Route::get('room/{id}/edit', [App\Http\Controllers\roomsController::class, 'edit'])->name('rooms.edit');
Route::put('room/{id}/update', [App\Http\Controllers\roomsController::class, 'update'])->name('rooms.update');
Route::delete('room/{id}/delete', [App\Http\Controllers\roomsController::class, 'destroy'])->name('rooms.delete');



Route::get('client/create', [App\Http\Controllers\ClientController::class, 'create'])->name('clients.register');
Route::post('client/store', [App\Http\Controllers\ClientController::class, 'store'])->name('clients.store');
Route::get('client/list', [App\Http\Controllers\ClientController::class, 'index'])->name('clients.list');
Route::get('/clients/{id}/edit', [App\Http\Controllers\ClientController::class, 'edit'])->name('clients.edit');
Route::put('/clients/{id}', [App\Http\Controllers\ClientController::class, 'update'])->name('clients.update');
Route::delete('/clients/{id}', [App\Http\Controllers\ClientController::class, 'destroy'])->name('clients.destroy');


Route::get('paiement/create', [App\Http\Controllers\paiementController::class, 'create'])->name('paiements.register');
Route::post('paiement/store', [App\Http\Controllers\paiementController::class, 'store'])->name('paiements.store');
Route::get('paiement/list', [App\Http\Controllers\paiementController::class, 'index'])->name('paiements.list');
Route::get('/paiements/{id}/edit', [App\Http\Controllers\PaiementController::class, 'edit'])->name('paiements.edit');
Route::put('/paiements/{id}', [App\Http\Controllers\PaiementController::class, 'update'])->name('paiements.update');
Route::delete('/paiements/{id}', [App\Http\Controllers\PaiementController::class, 'destroy'])->name('paiements.destroy');


Route::get('reservation/create', [App\Http\Controllers\reservationController::class, 'create'])->name('reservations.register');
Route::post('reservation/store', [App\Http\Controllers\reservationController::class, 'store'])->name('reservations.store');
Route::get('reservation/list', [App\Http\Controllers\reservationController::class, 'index'])->name('reservations.list');
Route::get('/reservations/{id}/edit', [App\Http\Controllers\ReservationController::class, 'edit'])->name('reservations.edit');
Route::put('/reservations/{id}', [App\Http\Controllers\ReservationController::class, 'update'])->name('reservations.update');
Route::delete('/reservations/{id}', [App\Http\Controllers\ReservationController::class, 'destroy'])->name('reservations.destroy');

Route::get('role/create', [App\Http\Controllers\RoleController::class, 'create'])->name('Role.register');
Route::post('role/store', [App\Http\Controllers\RoleController::class, 'store'])->name('Role.store');
Route::get('Role/listrole', [App\Http\Controllers\RoleController::class, 'index'])->name('Role.listrole');
Route::get('Role/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('Role.edit');
Route::put('Role/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('Role.update');
Route::delete('Role/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('Role.destroy');



Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login.form');
})->name('logout');

Route::get('/dashboard/superadmin', [App\Http\Controllers\DashboardController::class, 'superAdmin'])->name('dashboards.superadmin');
Route::get('/dashboard/admin', [App\Http\Controllers\DashboardController::class, 'admin'])->name('dashboards.admin');
//Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'general'])->name('dashboard.general');
