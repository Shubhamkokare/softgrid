<?php
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobFilterController;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\AuthMiddleware;

Route::get('/email/verify', function () {return view('auth.verify-email');})->middleware('auth')->name('verification.notice');    
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('dashboard'); 
})->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
Route::get('/', function () {
    return view('welcome');
});
    Route::get('/', [CareerController::class, 'index'])->name('careers.index');

;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/selected-documents/{application}', [CareerController::class, 'selectedDocumentsForm'])
        ->name('selected.documents');

    Route::post('/selected-documents/{application}', [CareerController::class, 'submitSelectedDocuments'])
        ->name('selected.documents.submit');
});

Route::post('/notifications/mark-all-read', function () {
    Auth::user()->unreadNotifications->markAsRead();

    return back();
})->name('notifications.markAllRead')->middleware('auth');
Route::get('/admin/resume/view/{userId}', [ResumeController::class, 'view'])->name('admin.resume.view');

Route::middleware(['auth:web', 'verified', AuthMiddleware::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/careers/{id}', [CareerController::class, 'show'])->name('careers.show');
    Route::post('/careers/{id}/submit', [CareerController::class, 'submitApplication'])->name('careers.submit');
   Route::get('/careers/{id}/apply', [CareerController::class, 'apply'])->name('careers.apply');

    Route::post('/resume/upload', [ResumeController::class, 'upload'])->name('resume.upload');
    Route::put('/resume/update', [ResumeController::class, 'update'])->name('resume.update'); // NEW
    Route::get('/resume/view', [ResumeController::class, 'view'])->name(name: 'resume.view'); // UPDATED
    Route::get('/resume/download', [ResumeController::class, 'download'])->name('resume.download');
    Route::delete('/resume/delete', [ResumeController::class, 'delete'])->name('resume.delete');
    Route::get('/resume/info', [ResumeController::class, 'getResumeInfo'])->name('resume.info');
    Route::get('/resume/check', [ResumeController::class, 'hasResume'])->name('resume.check'); // NEW
    Route::get('/resume/form', [ResumeController::class, 'form'])->name('resume.form');

    Route::post('/jobs/toggle-save', [JobController::class, 'toggleSave'])->name('jobs.toggle-save');
    Route::get('/jobfilter', action: [JobFilterController::class, 'index'])->name(name: 'jobfilter.index');
    Route::get('/saved-jobs', [JobController::class, 'savedJobs'])->name(name: 'saved.jobs');
     Route::get('/my-applications', [JobController::class, 'myApplications'])->name('my.applications');
     Route::delete('/saved-jobs/{id}', [JobController::class, 'destroy'])->name('savedJobs.destroy');

    Route::get('user/profile', [MyProfileController::class, 'index'])->name('profile.show');
    Route::put('user/profile/account', [MyProfileController::class, 'update'])->name(name: 'profile.account.update');
    Route::post('user/profile/professional', [MyProfileController::class, 'store'])->name('profile.professional.store');
 Route::delete('user/profile', [MyProfileController::class, 'destroy'])->name('profile.destroy');

});

    
