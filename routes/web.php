<?php

use App\Http\Controllers\DMS\DocumentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DMS\DocumentCategoryController;
use App\Http\Controllers\DMS\DocumentTypeController;
use App\Http\Controllers\DMS\DepartmentController;
use App\Http\Controllers\StampMasterController;
use App\Http\Controllers\DocumentStampController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\DashboardController;




// Training Route Start
use App\Http\Controllers\Training\TrainingTypeController;
use App\Http\Controllers\Training\TrainingActivityLogController;
use App\Http\Controllers\Training\TrainingMasterController;
use App\Http\Controllers\Training\TrainingScheduleController;
use App\Http\Controllers\Training\TrainingAllocationController;
use App\Http\Controllers\Training\TrainingQuestionController;
use App\Http\Controllers\Training\TrainingQuestionnaireController;
use App\Http\Controllers\Training\TrainingExamController;
use App\Http\Controllers\Training\TrainingExamAttemptController;
use App\Http\Controllers\Training\TrainingCertificateController;
use App\Http\Controllers\Training\TrainingMatrixController;
use App\Http\Controllers\Training\TrainingReportController;
use App\Http\Controllers\Training\TrainingReportExportController;








Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth'
])->group(function () {



    Route::resource(
        'roles',
        RoleController::class
    )
        ->middleware(
            'permission:role.manage'
        );



    Route::resource(
        'permissions',
        PermissionController::class
    )
        ->middleware(
            'permission:permission.manage'
        );



    Route::middleware(['auth'])->group(function () {

        Route::resource(
            'roles',
            RoleController::class
        );


        Route::get(
            'roles/{id}/permissions',
            [
                RoleController::class,
                'permissions'
            ]
        )
            ->name('roles.permissions');


        Route::post(
            'roles/{id}/permissions',
            [
                RoleController::class,
                'assignPermissions'
            ]
        )
            ->name('roles.permissions.assign');


        Route::post(
            'roles/{id}/status',
            [
                RoleController::class,
                'status'
            ]
        )
            ->name('roles.status');
    });

    Route::get(
        'user-roles',
        [
            UserRoleController::class,
            'index'
        ]
    )
        ->name('user-roles.index');




    Route::get(
        'user-roles/{id}/assign',
        [
            UserRoleController::class,
            'assign'
        ]
    )
        ->name('user-roles.assign');




    Route::post(
        'user-roles/{id}/assign',
        [
            UserRoleController::class,
            'store'
        ]
    )
        ->name('user-roles.store');




    Route::delete(
        'user-roles/{userId}/role/{roleId}',
        [
            UserRoleController::class,
            'removeRole'
        ]
    )
        ->name('user-roles.remove');





    Route::get(
        'user-roles/{id}/permissions',
        [
            UserRoleController::class,
            'permissions'
        ]
    )
        ->name('user-roles.permissions');
});

Route::get('/test-permission', function () {
    /** @var \App\Models\User|null $user */
    $user = Auth::user();

    dd(
        $user?->hasPermission('role.manage')
    );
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

    Route::get('/test-facade', function () {
        dd(
            class_exists(\Illuminate\Support\Facades\Route::class),
            class_exists(\Illuminate\Support\Facades\Auth::class),
            class_exists(\Illuminate\Support\Facades\DB::class)
        );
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

        Route::prefix('documents')
    ->name('documents.')
    ->middleware('permission:document.view')
    ->group(function () {

        Route::get(
            '/{document}/view',
            [DocumentController::class, 'show']
        )->name('show');


        Route::get(
            '/version/{version}',
            [DocumentController::class, 'viewVersion']
        )->name('view-version');

    });
    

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


    // Training Route Start

    Route::middleware(['auth'])->group(function(){
        
        Route::resource('training-types', TrainingTypeController::class)->middleware(['permission:training-type.view']);
        Route::post('training-types/{id}/status', [TrainingTypeController::class, 'status'])->name('training-types.status')->middleware(['permission:training-type.edit']);

        Route::get('training/activity-logs', [TrainingActivityLogController::class, 'index'])->name('training.activity-logs.index');
        
        Route::resource('training-masters', TrainingMasterController::class)->middleware('permission:training-master.view');
        Route::post('training-masters/{id}/status', [TrainingMasterController::class, 'status'])->name('training-masters.status')->middleware('permission:training-master.edit');

        Route::resource('training-schedules', TrainingScheduleController::class)->middleware('permission:training-schedule.view');

        Route::post('training-schedules/{id}/status', [TrainingScheduleController::class, 'status'])->name('training-schedules.status' )->middleware('permission:training-schedule.edit');

        Route::resource('training-allocations', TrainingAllocationController::class)->middleware('permission:training-allocation.view');

        Route::post('training-allocations/{id}/status', [TrainingAllocationController::class, 'updateStatus'])->name('training-allocations.status')->middleware('permission:training-allocation.edit');

        Route::post('training-allocations/{id}/attendance', [TrainingAllocationController::class, 'attendance'])->name('training-allocations.attendance')->middleware('permission:training-allocation.edit');

        Route::resource('training-questions', TrainingQuestionController::class);

        Route::resource('training-questionnaires', TrainingQuestionnaireController::class);

        Route::post('training-questionnaires/{id}/attach', [TrainingQuestionnaireController::class,'attachQuestions'])->name('training-questionnaires.attach');

        Route::post('training-questionnaires/{id}/new-version', [TrainingQuestionnaireController::class,'newVersion'])->name('training-questionnaires.new-version');

        Route::post('training-questionnaires/{id}/approve', [TrainingQuestionnaireController::class,'approve'])->name('training-questionnaires.approve');

        Route::post('training-questionnaires/{id}/effective', [TrainingQuestionnaireController::class,'effective'])->name('training-questionnaires.effective');

        Route::post('training-questionnaires/{id}/retire', [TrainingQuestionnaireController::class,'retire'])->name('training-questionnaires.retire');
    
        Route::resource('training-exams', TrainingExamController::class);

        Route::post('training-exams/{id}/publish', [TrainingExamController::class,'publish'])->name('training-exams.publish');

        Route::post('training-exams/{id}/close', [TrainingExamController::class,'close'])->name('training-exams.close');
        Route::get('training-exams/{id}/start', [TrainingExamAttemptController::class,'start'])->name('training-exams.start');

        Route::post('training-exams/attempt/{id}/submit', [TrainingExamAttemptController::class,'submit'])->name('training-exams.submit');

        Route::get('training-exams/result/{id}', [TrainingExamAttemptController::class,'result'])->name('training-exam-result');
        
        Route::get('training-certificates',[TrainingCertificateController::class,'index'])->name('training-certificates.index');

        Route::get('training-certificates/{id}',[TrainingCertificateController::class,'show'])->name('training-certificates.show');

        Route::post('training-certificates/generate/{allocationId}',[TrainingCertificateController::class,'generate'])->name('training-certificates.generate');

        Route::post('training-certificates/{id}/revoke',[TrainingCertificateController::class,'revoke'])->name('training-certificates.revoke');
       
        Route::get('training-matrix',[TrainingMatrixController::class,'index'])->name('training-matrix.index');

        Route::get('training-matrix/employee',[TrainingMatrixController::class,'employeeMatrix'])->name('training-matrix.employee');

        Route::get('training-matrix/department',[TrainingMatrixController::class,'departmentCompliance'])->name('training-matrix.department');

        Route::get('training-matrix/pending',[TrainingMatrixController::class,'pending'])->name('training-matrix.pending');

        Route::get('training-matrix/expired',[TrainingMatrixController::class,'expired'])->name('training-matrix.expired');
        
        
        Route::get('/training-reports', [TrainingReportController::class,'index'])->name('training-reports.index');
        Route::get('/training-reports/completion', [TrainingReportController::class,'completion'])->name('training-reports.completion');
        Route::get('/training-reports/compliance', [TrainingReportController::class,'compliance'])->name('training-reports.compliance');
        Route::get('/training-reports/employee-history', [TrainingReportController::class,'employeeHistory'])->name('training-reports.employee-history');
        Route::get('/training-reports/expiry', [TrainingReportController::class,'expiry'])->name('training-reports.expiry');
        Route::get('/training-reports/effectiveness', [TrainingReportController::class,'effectiveness'])->name('training-reports.effectiveness');

        Route::get('/training-reports/export/excel/{type}', [TrainingReportExportController::class,'excel'])->name('training-reports.export.excel');

        Route::get('/training-reports/export/pdf/{type}', [TrainingReportExportController::class,'pdf'])->name('training-reports.export.pdf');
    });

    // Training Route End

    Route::get('/dashboard',[DashboardController::class,'index'])->middleware(['auth'])->name('dashboard');

// Route::middleware(['auth'])->prefix('dms')->name('dms.')->group(function () {

//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     Route::resource('documents', DocumentController::class);

// });

Route::middleware(['auth'])->group(function () {});

require __DIR__ . '/auth.php';