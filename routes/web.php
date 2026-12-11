<?php

use App\Http\Controllers\DMS\DocumentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DMS\DocumentCategoryController;
use App\Http\Controllers\DMS\DocumentTypeController;
use App\Http\Controllers\DMS\DepartmentController;
use App\Http\Controllers\StampMasterController;
use App\Http\Controllers\DocumentStampController;





Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('documents', DocumentController::class);
    Route::resource('department', DepartmentController::class);
    Route::get('document-edit/{id}', [DocumentController::class, 'documentEdit'])->name('document-edit');
    Route::get('document-review/{id}', [DocumentController::class, 'review'])->name('document-review');
    Route::post('update-document', [DocumentController::class, 'updateDocument'])->name('update-document');

    Route::resource('document-category', DocumentCategoryController::class);
    Route::resource('document-type', DocumentTypeController::class);

    Route::post(
        'documents/{document}/approve',
        [DocumentController::class, 'approve']
    )->name('documents.approve');

    Route::post(
        'documents/{document}/reject',
        [DocumentController::class, 'reject']
    )->name('documents.reject');
    Route::post(
        'documents/{document}/submit',
        [DocumentController::class, 'submit']
    )->name('documents.submit');

    Route::get(
        'documents/{id}/pdf',
        [DocumentController::class, 'downloadPdf']
    )->name('documents.pdf');

    Route::get('/phpinfo-test', function () {
        phpinfo();
    });

    Route::get('/check-php', function () {
        return [
            'php_binary' => PHP_BINARY,
            'php_ini' => php_ini_loaded_file(),
            'gd_loaded' => extension_loaded('gd'),
            'loaded_extensions' => get_loaded_extensions(),
        ];
    });


    Route::resource('stamps', StampMasterController::class)
        ->except(['show']);

    Route::prefix('documents/{document}/stamp')
        ->name('documents.stamp.')
        ->controller(DocumentStampController::class)
        ->group(function () {
            Route::get('/', 'create')->name('create');
            Route::post('/preview', 'preview')->name('preview');
            Route::post('/apply', 'store')->name('store');

            Route::get('/{application}/pdf', 'showPdf')->name('pdf');
        });
});

// Route::middleware(['auth'])->prefix('dms')->name('dms.')->group(function () {

//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     Route::resource('documents', DocumentController::class);

// });

Route::middleware(['auth'])->group(function () {});

require __DIR__ . '/auth.php';
