<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EmployesController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route; 


Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/', [AuthController::class, 'handlelogin'])->name('handlelogin');

Route::get('/validate-account/{email}', [AdminController::class, 'defineAccess']);
Route::post('/validate-account/{email}', [AdminController::class, 'submitDefineAccess'])->name('submitDefineAccess');


//Route Sécurisé

Route::middleware('auth')->group(function () {

  Route::get('dashboard', [AppController::class, 'index'])->name('dashboard');



  Route::prefix('departements')->group(function () {
    Route::get('/', [DepartementController::class, 'index'])->name('departement.index');
    Route::get('/create', [DepartementController::class, 'create'])->name('departement.create');
    Route::post('/create', [DepartementController::class, 'store'])->name('departement.store');
    Route::get('/edit/{departement}', [DepartementController::class, 'edit'])->name('departement.edit');
    Route::put('/update/{departement}', [DepartementController::class, 'update'])->name('departement.update');

    Route::get('/{departement}', [DepartementController::class, 'delete'])->name('departement.delete');
  });
 

  Route::prefix('employes')->group(function () {
    Route::get('/', [EmployesController::class, 'index'])->name('employes.index');
    Route::get('/create', [EmployesController::class, 'create'])->name('employes.create');
    Route::get('/edit/{employes}', [EmployesController::class, 'edit'])->name('employes.edit');

    //Route d'actions

    Route::post('/store', [EmployesController::class, 'store'])->name('employe.store');
    Route::put('/update/{employes}', [EmployesController::class, 'update'])->name('employe.update');
    Route::get('/delete/{employes}', [EmployesController::class, 'delete'])->name('employes.delete');
  });


  Route::prefix('configurations')->group(function () {

    Route::get('/', [ConfigurationController::class, 'index'])->name('configurations');
    Route::get('/create', [ConfigurationController::class, 'create'])->name('configurations.create');


    //Route d'actions
    Route::post('/store', [ConfigurationController::class, 'store'])->name('configurations.store');

    Route::get('/delete/{configuration}', [ConfigurationController::class, 'delete'])->name('configurations.delete');
  });

  Route::prefix('administrateurs')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('administrateurs');

    Route::get('/create', [AdminController::class, 'create'])->name('administrateurs.create');

    Route::post('/create', [AdminController::class, 'store'])->name('administrateurs.store');
    Route::get('/delete/{user}', [AdminController::class, 'delete'])->name('administrateurs.delete');
  });

  Route::prefix('payment')->group(function () {
    Route::get('/', [PaymentController::class, 'index'])->name('payments');
    Route::get('/make', [PaymentController::class, 'initPayment'])->name('payment.init');
    Route::get('/print/{payment}', [PaymentController::class, 'download'])->name('payment.download');
  });
});
