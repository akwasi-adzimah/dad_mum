<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\PatientController;
use App\Http\Controllers\Backend\DrugsController;
use App\Models\Drugs;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\Backend\PurchaseController;
use App\Http\Controllers\Backend\PrescriptionsController;
use App\Http\Controllers\Backend\Reportscontroller;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [AdminController::class, 'Dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
});

Route::middleware('auth')->group(function () {
    Route::post('/profile/store', [AdminController::class, 'StoreProfile'])->name('profile.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/admin/password/update', [AdminController::class, 'PasswordUpdate'])->name('admin.password.update');
});

Route::middleware('auth')->group(function (){
    Route::controller(PatientController::class)->group(function(){
        Route::get('/patients', 'AllPatients')->name('all.patients');
        Route::get('/patients/add', 'AddPatient')->name('add.patient');
        Route::get('/patients/view/{id}', 'ViewPatient')->name('view.patient');
        Route::post('/patients/store', 'StorePatient')->name('store.patient');
        Route::get('/patients/edit/{id}', 'EditPatient')->name('edit.patient');
        Route::post('/patients/update/{id}', 'UpdatePatient')->name('update.patient');
        Route::delete('/patients/{id}', 'DeletePatient')->name('delete.patient');
    });
});

Route::middleware('auth')->group(function (){
    Route::controller(DrugsController::class)->group(function(){
        Route::get('/drugs', 'AllDrugs')->name('all.drugs');
        Route::get('/drugs/add', 'AddDrug')->name('add.drug');
        Route::post('/drugs/store', 'StoreDrug')->name('store.drug');
        Route::get('/drugs/edit/{id}', 'EditDrug')->name('edit.drug');
        Route::post('/drugs/update/{id}', 'UpdateDrug')->name('update.drug');
        Route::delete('/drugs/{id}', 'DeleteDrug')->name('delete.drug');
    });
});

Route::middleware('auth')->group(function (){
    Route::controller(SupplierController::class)->group(function(){
        Route::get('/suppliers', 'AllSuppliers')->name('all.suppliers');
        Route::get('/suppliers/add', 'AddSupplier')->name('add.supplier');
        Route::post('/suppliers/store', 'StoreSupplier')->name('store.supplier');
        Route::get('/suppliers/edit/{id}', 'EditSupplier')->name('edit.supplier');
        Route::post('/suppliers/update/{id}', 'UpdateSupplier')->name('update.supplier');
        Route::delete('/suppliers/{id}', 'DeleteSupplier')->name('delete.supplier');
    });
});
Route::middleware('auth')->group(function (){
    Route::controller(PurchaseController::class)->group(function(){
        Route::get('/purchases', 'AllPurchases')->name('all.purchases');
        Route::get('/purchases/add', 'AddPurchase')->name('add.purchase');
        Route::get('/purchases/view/{id}', 'ViewPurchase')->name('view.purchase');
        Route::post('/purchases/store', 'StorePurchase')->name('store.purchase');
        Route::get('/purchases/edit/{id}', 'EditPurchase')->name('edit.purchase');
        Route::post('/purchases/update/{id}', 'UpdatePurchase')->name('update.purchase');
        Route::delete('/purchases/{id}', 'DeletePurchase')->name('delete.purchase');
    });
});

Route::middleware('auth')->group(function (){
    Route::controller(PrescriptionsController::class)->group(function(){
        Route::get('/prescriptions', 'allPrescriptions')->name('all.prescriptions');
        Route::get('/prescriptions/add', 'addPrescription')->name('add.prescription');
        Route::get('/prescriptions/view/{id}', 'viewPrescription')->name('view.prescription');
        Route::post('/prescriptions/store', 'storePrescription')->name('store.prescription');
        Route::get('/prescriptions/edit/{id}', 'editPrescription')->name('edit.prescription');
        Route::post('/prescriptions/update/{id}', 'updatePrescription')->name('update.prescription');
        Route::delete('/prescriptions/{id}', 'deletePrescription')->name('delete.prescription');

    });

    Route::controller(Reportscontroller::class)->group(function(){
        Route::get('/reports', 'allReports')->name('all.report');
        Route::get('/reports/purchases', 'purchaseReport')->name('reports.purchases');
        Route::get('/reports/prescriptions', 'prescriptionReport')->name('reports.prescriptions');
});

});
