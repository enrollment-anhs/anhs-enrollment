<?php

use App\Http\Controllers\Guidance\GuidanceDashboardController;
use App\Http\Controllers\Guidance\GuidanceEnrollmentController;
use App\Http\Controllers\AcademicRecordsController;
use Illuminate\Support\Facades\Route;

Route::get('/students', [AcademicRecordsController::class, 'students'])
    ->name('students');
Route::get('/students/{student}', [AcademicRecordsController::class, 'show'])
    ->name('students.show');
Route::get('/students/{student}/documents/{document}/view', [AcademicRecordsController::class, 'viewDocument'])
    ->name('students.documents.view');
Route::get('/enrollments', [GuidanceDashboardController::class, 'enrollments'])
    ->name('enrollments.index');
Route::get('/enrollments/create', [GuidanceEnrollmentController::class, 'create'])
    ->name('enrollments.create');
Route::post('/enrollments', [GuidanceEnrollmentController::class, 'store'])
    ->name('enrollments.store');
Route::get('/enrollments/check-lrn', [GuidanceEnrollmentController::class, 'checkLrn'])
    ->name('enrollments.check-lrn');
Route::get('/enrollments/check-email', [GuidanceEnrollmentController::class, 'checkEmail'])
    ->name('enrollments.check-email');
Route::get('/enrollments/{enrollment}/edit', [GuidanceEnrollmentController::class, 'edit'])
    ->name('enrollments.edit');
Route::put('/enrollments/{enrollment}', [GuidanceEnrollmentController::class, 'update'])
    ->name('enrollments.update');
Route::get('/enrollments/{enrollment}', [GuidanceDashboardController::class, 'show'])
    ->name('enrollments.show');
Route::patch('/enrollments/{enrollment}/placement-test', [GuidanceDashboardController::class, 'updatePlacementTestRecommendation'])
    ->name('enrollments.placement-test');
Route::post('/enrollments/{enrollment}/approve', [GuidanceDashboardController::class, 'approve'])
    ->name('enrollments.approve');
Route::post('/enrollments/{enrollment}/confirm', [GuidanceDashboardController::class, 'confirmEnrollment'])
    ->name('enrollments.confirm');
Route::patch('/enrollments/{enrollment}/status', [GuidanceDashboardController::class, 'updateStatus'])
    ->name('enrollments.status');
Route::post('/enrollments/bulk-approve', [GuidanceDashboardController::class, 'bulkApprove'])
    ->name('enrollments.bulk-approve');
Route::get('/enrollments/{enrollment}/print', [GuidanceDashboardController::class, 'print'])
    ->name('enrollments.print');
Route::post('/enrollments/print', [GuidanceDashboardController::class, 'printMultiple'])
    ->name('enrollments.print-multiple');
Route::get('/documents', [GuidanceDashboardController::class, 'documentChecklistIndex'])
    ->name('documents.index');
Route::post('/documents/bulk-verify', [GuidanceDashboardController::class, 'bulkVerifyDocuments'])
    ->name('documents.bulk-verify');
Route::post('/documents/{document}/verify', [GuidanceDashboardController::class, 'verifyDocument'])
    ->name('documents.verify');
Route::post('/documents/{document}/unverify', [GuidanceDashboardController::class, 'unverifyDocument'])
    ->name('documents.unverify');
Route::post('/documents/{document}/status', [GuidanceDashboardController::class, 'updateDocumentChecklistStatus'])
    ->name('documents.status.update');
Route::post('/documents/status/bulk', [GuidanceDashboardController::class, 'bulkUpdateDocumentChecklistStatus'])
    ->name('documents.status.bulk-update');
Route::post('/documents/{document}/reject', [GuidanceDashboardController::class, 'rejectDocument'])
    ->name('documents.reject');
Route::get('/documents/{document}/view', [GuidanceDashboardController::class, 'viewDocument'])
    ->name('documents.view');
Route::get('/reports/enrollment', [\App\Http\Controllers\Guidance\EnrollmentReportController::class, 'index'])->name('reports.enrollment');
Route::get('/reports/promotion', [\App\Http\Controllers\Guidance\PromotionReportController::class, 'index'])->name('reports.promotion');

Route::get('/sections', [GuidanceDashboardController::class, 'sectionsIndex'])->name('sections.index');
Route::post('/sections', [GuidanceDashboardController::class, 'storeSection'])->name('sections.store');
Route::get('/sections/master-list', [GuidanceDashboardController::class, 'sectionsMasterList'])->name('sections.master-list');
Route::get('/sections/{section}', [GuidanceDashboardController::class, 'sectionsShow'])->name('sections.show');
Route::patch('/sections/{section}/capacity', [GuidanceDashboardController::class, 'updateSectionCapacity'])->name('sections.capacity.update');
Route::patch('/sections/{section}', [GuidanceDashboardController::class, 'updateSection'])->name('sections.update');
Route::post('/sections/{section}/transfer', [GuidanceDashboardController::class, 'transferSectionStudents'])->name('sections.transfer');
Route::get('/sections/{section}/class-list', [GuidanceDashboardController::class, 'sectionsClassList'])->name('sections.class-list');
Route::get('/sections/{section}/class-list/pdf', [GuidanceDashboardController::class, 'sectionsClassList'])->name('sections.class-list.pdf');
Route::get('/sections/master-list/pdf', [GuidanceDashboardController::class, 'sectionsMasterList'])->name('sections.master-list.pdf');
