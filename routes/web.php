<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RiskAssessmentController;
use App\Http\Controllers\SWMSTemplateController;
use App\Http\Controllers\SWMSController;
use App\Models\RiskAssessment;
use App\Models\SWMS;
use App\Models\SWMSTemplate;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\TestReportCertificateController;
use App\Http\Controllers\UserController;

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


/*** Riskassessment Start*/ 
    Route::resource('riskassessment', RiskAssessmentController::class);
    Route::get('/risk-assessment/{id}/export', [RiskAssessmentController::class, 'exportToWord'])->name('riskassessment.export');
    Route::get('/riskassessment/{id}/pdf', [RiskAssessmentController::class, 'exportToPdf'])->name('riskassessment.pdf');
    Route::get('/riskassessment/{id}/edit-workers', [RiskAssessmentController::class, 'editWorkers'])->name('riskassessment.edit_workers');
    Route::put('/riskassessment/{id}/update-workers', [RiskAssessmentController::class, 'updateWorkers'])->name('riskassessment.update_workers');
/*** Riskassessment End*/ 

/*** Swms Start*/ 
    Route::resource('swmstemplate', SWMSTemplateController::class);
    Route::resource('swms', SWMSController::class);
    Route::get('/swms/{id}/word', [SWMSController::class, 'exportToWord'])->name('swms.word');
    Route::get('/swms/{id}/pdf', [SWMSController::class, 'exportToPdf'])->name('swms.pdf');
    Route::get('/swms/{id}/edit-workers', [SWMSController::class, 'editWorkers'])->name('swms.edit_workers');
    Route::put('/swms/{id}/update-workers', [SWMSController::class, 'updateWorkers'])->name('swms.update_workers');
/*** Swms End*/ 

    Route::get('/jobs-for-client/{clientId}', [Home::class, 'getJobsForClient']);

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

/*** profile Start*/ 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
/*** profile End*/ 

    Route::get('/my_licenses', [LicenseController::class, 'my_licenses'])->name('licenses.my_licenses');
    Route::get('/my_jobs', [JobController::class, 'my_jobs'])->name('jobs.my_jobs');
    Route::get('/my_jobs/{job}', [JobController::class, 'my_job_show'])->name('jobs.my_jobs_show');

/*** licenses Start*/ 
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/users/{user}/licenses', [LicenseController::class, 'index'])->name('licenses.index');
    Route::get('api/users/{id}/licenses', [UserController::class, 'get_licenses']);
    Route::get('/users/{user}/licenses/create', [LicenseController::class, 'create'])->name('licenses.create');
    Route::post('/users/{user}/licenses', [LicenseController::class, 'store'])->name('licenses.store');
    Route::get('/licenses/{license}/edit', [LicenseController::class, 'edit'])->name('licenses.edit');
    Route::put('/licenses/{license}', [LicenseController::class, 'update'])->name('licenses.update');
    Route::delete('/licenses/{license}', [LicenseController::class, 'destroy'])->name('licenses.destroy');
/*** licenses End*/ 

/*** licenses Start*/ 
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::get('/clients/{client}/addresses', [AddressController::class, 'index'])->name('clients.addresses.index');
    Route::get('/clients/{client}/addresses/create', [AddressController::class, 'create'])->name('clients.addresses.create');
    Route::post('/clients/{client}/addresses', [AddressController::class, 'store'])->name('clients.addresses.store');
    Route::get('/clients/{client}/addresses/{address}/edit', [AddressController::class, 'edit'])->name('clients.addresses.edit');
    Route::put('/clients/{client}/addresses/{address}', [AddressController::class, 'update'])->name('clients.addresses.update');
    Route::delete('/clients/{client}/addresses/{address}', [AddressController::class, 'destroy'])->name('clients.addresses.destroy');
    Route::get('/api/clients/{client}/addresses', [AddressController::class, 'get_client_addresses']);
/*** licenses End*/ 

/*** Jobs Start*/ 
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    Route::put('/jobs/{job}/change_status', [JobController::class, 'change_status'])->name('jobs.change_status');
/*** Jobs Start*/ 

/*** Riskassessment Start*/ 
    Route::get('riskassessment', [RiskAssessmentController::class, 'index'])->name('riskassessment.index');
    Route::get('riskassessment/create', [RiskAssessmentController::class, 'create'])->name('riskassessment.create');
    Route::post('riskassessment', [RiskAssessmentController::class, 'store'])->name('riskassessment.store');
/*** Riskassessment End*/ 

/*** Swms Start*/ 
    Route::get('swms', [SWMSController::class, 'index'])->name('swms.index');
    Route::get('swms/create', [SWMSController::class, 'create'])->name('swms.create');
    Route::post('swms', [SWMSController::class, 'store'])->name('swms.store');
    Route::get('swmstemplate', [SWMSTemplateController::class, 'index'])->name('swmstemplate.index');
    Route::get('swmstemplate/create', [SWMSTemplateController::class, 'create'])->name('swmstemplate.create');
/*** Swms End*/ 

/*** Trcs Start*/ 
    Route::get('/trcs', [TestReportCertificateController::class, 'index'])->name('trc.index');
    Route::get('/my_trcs', [TestReportCertificateController::class, 'my_trcs'])->name('trc.my_trcs');
    Route::get('/trc/create', [TestReportCertificateController::class, 'create'])->name('trc.create');
    Route::get('/trc/preview', [TestReportCertificateController::class, 'preview'])->name('trc.preview');
    Route::post('/trc', [TestReportCertificateController::class, 'store'])->name('trc.store');
    Route::get('/trc/{id}', [TestReportCertificateController::class, 'show'])->name('trc.show');
    Route::get('/my_trc/{id}', [TestReportCertificateController::class, 'my_trc_show'])->name('trc.my_trc_show');
    Route::post('/trc/{id}/sign', [TestReportCertificateController::class, 'sign'])->name('trc.sign');
    Route::post('/trc/{id}/reject', [TestReportCertificateController::class, 'reject'])->name('trc.reject');
    Route::post('/trc/{id}/pending', [TestReportCertificateController::class, 'pending'])->name('trc.pending');
    Route::post('/trc/{id}/pdf', [TestReportCertificateController::class, 'view_pdf'])->name('trc.pdf');
    Route::post('/trc/{id}/pdf/download', [TestReportCertificateController::class, 'download_pdf'])->name('trc.pdf_download');
/*** Trcs End*/ 



});




require __DIR__.'/auth.php';