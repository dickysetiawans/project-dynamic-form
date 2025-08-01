<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\KasController;


use App\Http\Controllers\MasterBankController;
use App\Http\Controllers\MasterKasController;
use App\Http\Controllers\MasterPemegangSahamController;
use App\Http\Controllers\MasterPengambilanSementaraController;
use App\Http\Controllers\MasterPenjualanController;
use App\Http\Controllers\MasterPiutangKaryawanController;
use App\Http\Controllers\MasterPiutangLainLainController;
use App\Http\Controllers\MasterPiutangUsahaController;
use App\Http\Controllers\MasterSelfLoaderController;
use App\Http\Controllers\MasterTableDynamicController;
use App\Http\Controllers\MasterModuleCategoryController;
use App\Http\Controllers\CustomFormController;
use App\Http\Controllers\MenuDynamicCustomFomController;
use App\Http\Controllers\MenuCustomDynamicFormController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

// url




// admin
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('master-table-dynamics', MasterTableDynamicController::class);

    Route::get('/get-tables', [MasterTableDynamicController::class, 'getTables']);
    Route::get('/get-fields/{tableId}', [MasterTableDynamicController::class, 'getFields']);
    Route::get('/get-tables/{id}', [MasterTableDynamicController::class, 'getTablesData']);
    Route::get('/menucustomdynamic', [MenuCustomDynamicFormController::class, 'indexDynamicMenu'])->name('menucustomdynamic.indexDynamicMenu');
    Route::get('/menucustomdynamic/create', [MenuCustomDynamicFormController::class, 'createDynamicMenu'])->name('menucustomdynamic.create');
    Route::get('/menucustomdynamic/edit/{id}', [MenuCustomDynamicFormController::class, 'editDynamicMenu'])->name('menucustomdynamic.edit');
    Route::get('/menucustomdynamic/show/{id}', [MenuCustomDynamicFormController::class, 'showDynamicMenu'])->name('menucustomdynamic.show');

    Route::delete('/menucustomdynamic/destroy/{id}', [MenuCustomDynamicFormController::class, 'deleteDynamicMenu'])->name('menucustomdynamic.destroy');
    Route::post('/menucustomdynamic/store', [MenuCustomDynamicFormController::class, 'storeDynamicMenu'])->name('menucustomdynamic.store');
    Route::post('/menucustomdynamic/update', [MenuCustomDynamicFormController::class, 'updateDynamicMenu'])->name('menucustomdynamic.update');

    Route::resource('master-module-categorys', MasterModuleCategoryController::class);
    Route::resource('custom-form', CustomFormController::class);
    Route::get('/get-dynamic-fields/{id}', [CustomFormController::class, 'getDynamicFields']);
    
  Route::resource('projects', ProjectController::class);
    Route::resource('master-data', MasterDataController::class);
    Route::resource('kas', KasController::class);
    Route::resource('master-bank', MasterBankController::class);
    Route::resource('master-kas', MasterKasController::class);
    Route::resource('master-pemegang-saham', MasterPemegangSahamController::class);
    Route::resource('master-pengambilan-sementara', MasterPengambilanSementaraController::class);
    Route::resource('master-penjualan', MasterPenjualanController::class);
    Route::resource('master-piutang-karyawan', MasterPiutangKaryawanController::class);
    Route::resource('master-piutang-lain-lain', MasterPiutangLainLainController::class);
    Route::resource('master-piutang-usaha', MasterPiutangUsahaController::class);
    Route::resource('master-self-loader', MasterSelfLoaderController::class);

});

// Auth 
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});



Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
