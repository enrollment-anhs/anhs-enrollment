<?php

use App\Http\Controllers\Admin\AcademicSetupController;
use App\Http\Controllers\Admin\AcademicYearConfigurationController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AttendanceConfigurationController;
use App\Http\Controllers\Admin\DocumentReturnReasonConfigurationController;
use App\Http\Controllers\Admin\GradingTermConfigurationController;
use App\Http\Controllers\Admin\MovementReasonConfigurationController;
use App\Http\Controllers\Admin\RoomConfigurationController;
use App\Http\Controllers\Admin\SectionConfigurationController;
use App\Http\Controllers\Admin\SubjectConfigurationController;
use App\Http\Controllers\Admin\TeacherAssignmentController;
use App\Http\Controllers\Admin\WebsiteCmsController;
use Illuminate\Support\Facades\Route;

Route::get('/audit-trail', [\App\Http\Controllers\AuditTrailController::class, 'index'])->name('audit-trail.index');

Route::get('/school-information', [\App\Http\Controllers\Admin\SchoolInformationController::class, 'edit'])->name('school-information.edit');
Route::put('/school-information', [\App\Http\Controllers\Admin\SchoolInformationController::class, 'update'])->name('school-information.update');

Route::get('/website-cms', [WebsiteCmsController::class, 'edit'])->name('website-cms.edit');
Route::put('/website-cms/content', [WebsiteCmsController::class, 'updateContent'])->name('website-cms.content.update');
Route::post('/website-cms/faqs', [WebsiteCmsController::class, 'storeFaq'])->name('website-cms.faqs.store');
Route::put('/website-cms/faqs/{faq}', [WebsiteCmsController::class, 'updateFaq'])->name('website-cms.faqs.update');
Route::delete('/website-cms/faqs/{faq}', [WebsiteCmsController::class, 'destroyFaq'])->name('website-cms.faqs.delete');
Route::post('/website-cms/faqs/reorder', [WebsiteCmsController::class, 'reorderFaqs'])->name('website-cms.faqs.reorder');
Route::post('/website-cms/contacts', [WebsiteCmsController::class, 'storeContact'])->name('website-cms.contacts.store');
Route::put('/website-cms/contacts/{contact}', [WebsiteCmsController::class, 'updateContact'])->name('website-cms.contacts.update');
Route::delete('/website-cms/contacts/{contact}', [WebsiteCmsController::class, 'destroyContact'])->name('website-cms.contacts.delete');

Route::get('/users', [AdminUserController::class, 'index'])
    ->name('users');
Route::post('/users', [AdminUserController::class, 'store'])
    ->name('users.store');
Route::put('/users/{user}', [AdminUserController::class, 'update'])
    ->name('users.update');
Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
    ->name('users.toggle-status');

Route::get('/academic-year-configuration', [AcademicSetupController::class, 'index'])
    ->name('academic-year-config.index');
Route::post('/academic-year-configuration', [AcademicYearConfigurationController::class, 'store'])
    ->name('academic-year-config.store');
Route::put('/academic-year-configuration/{academicYear}', [AcademicYearConfigurationController::class, 'update'])
    ->name('academic-year-config.update');
Route::patch('/academic-year-configuration/{academicYear}/toggle-status', [AcademicYearConfigurationController::class, 'toggleStatus'])
    ->name('academic-year-config.toggle-status');
Route::get('/attendance-configuration', [AttendanceConfigurationController::class, 'index'])
    ->name('attendance-config.index');
Route::put('/attendance-configuration', [AttendanceConfigurationController::class, 'update'])
    ->name('attendance-config.update');
Route::get('/grading-term-configuration', [AcademicSetupController::class, 'index'])
    ->name('grading-term-config.index');
Route::get('/senior-high-semester-configuration', [AcademicSetupController::class, 'index'])
    ->name('senior-high-semester-config.index');
Route::post('/grading-term-configuration', [GradingTermConfigurationController::class, 'store'])
    ->name('grading-term-config.store');
Route::put('/grading-term-configuration/settings', [GradingTermConfigurationController::class, 'updateSettings'])
    ->name('grading-term-config.settings.update');
Route::put('/grading-term-configuration/open-term', [GradingTermConfigurationController::class, 'updateOpenTerm'])
    ->name('grading-term-config.open-term.update');
Route::put('/grading-term-configuration/junior-high/close-all', [GradingTermConfigurationController::class, 'closeAllJuniorHighTerms'])
    ->name('grading-term-config.junior-high.close-all');
Route::put('/grading-term-configuration/senior-high', [GradingTermConfigurationController::class, 'updateSeniorHigh'])
    ->name('grading-term-config.senior-high.update');
Route::post('/grading-term-configuration/senior-high/terms', [GradingTermConfigurationController::class, 'storeSeniorHigh'])
    ->name('grading-term-config.senior-high.store');
Route::put('/grading-term-configuration/senior-high/settings', [GradingTermConfigurationController::class, 'updateSeniorHighSettings'])
    ->name('grading-term-config.senior-high.settings.update');
Route::put('/grading-term-configuration/senior-high/semester', [GradingTermConfigurationController::class, 'updateSeniorHighSemester'])
    ->name('grading-term-config.senior-high.semester.update');
Route::put('/grading-term-configuration/senior-high/semester/{semester}/close', [GradingTermConfigurationController::class, 'closeSeniorHighSemester'])
    ->name('grading-term-config.senior-high.semester.close');
Route::put('/grading-term-configuration/senior-high/semester/{semester}/status', [GradingTermConfigurationController::class, 'updateSeniorHighSemesterStatus'])
    ->name('grading-term-config.senior-high.semester.status');
Route::put('/grading-term-configuration/senior-high/term', [GradingTermConfigurationController::class, 'updateSeniorHighTerm'])
    ->name('grading-term-config.senior-high.term.update');
Route::put('/grading-term-configuration/{term}/junior-high-status', [GradingTermConfigurationController::class, 'updateJuniorHighStatus'])
    ->name('grading-term-config.junior-high-status.update');
Route::put('/grading-term-configuration/{term}/senior-high-status', [GradingTermConfigurationController::class, 'updateSeniorHighStatus'])
    ->name('grading-term-config.senior-high-status.update');
Route::put('/grading-term-configuration/{term}', [GradingTermConfigurationController::class, 'update'])
    ->name('grading-term-config.update');
Route::get('/section-configuration', [SectionConfigurationController::class, 'index'])
    ->name('section-config.index');
Route::get('/rooms', [RoomConfigurationController::class, 'index'])->name('room-config.index');
Route::post('/rooms', [RoomConfigurationController::class, 'store'])->name('room-config.store');
Route::put('/rooms/{room}', [RoomConfigurationController::class, 'update'])->name('room-config.update');
Route::post('/section-configuration', [SectionConfigurationController::class, 'store'])
    ->name('section-config.store');
Route::post('/section-configuration/copy', [SectionConfigurationController::class, 'copy'])
    ->name('section-config.copy');
Route::put('/section-configuration/{section}', [SectionConfigurationController::class, 'update'])
    ->name('section-config.update');
Route::patch('/section-configuration/{section}/toggle-status', [SectionConfigurationController::class, 'toggleStatus'])
    ->name('section-config.toggle-status');
Route::get('/movement-reason-configuration', [MovementReasonConfigurationController::class, 'index'])
    ->name('movement-reason-config.index');
Route::post('/movement-reason-configuration', [MovementReasonConfigurationController::class, 'store'])
    ->name('movement-reason-config.store');
Route::put('/movement-reason-configuration/{movementReason}', [MovementReasonConfigurationController::class, 'update'])
    ->name('movement-reason-config.update');
Route::delete('/movement-reason-configuration/{movementReason}', [MovementReasonConfigurationController::class, 'destroy'])
    ->name('movement-reason-config.delete');
Route::get('/document-return-reason-configuration', [DocumentReturnReasonConfigurationController::class, 'index'])
    ->name('document-return-reason-config.index');
Route::post('/document-return-reason-configuration', [DocumentReturnReasonConfigurationController::class, 'store'])
    ->name('document-return-reason-config.store');
Route::put('/document-return-reason-configuration/{documentReturnReason}', [DocumentReturnReasonConfigurationController::class, 'update'])
    ->name('document-return-reason-config.update');
Route::delete('/document-return-reason-configuration/{documentReturnReason}', [DocumentReturnReasonConfigurationController::class, 'destroy'])
    ->name('document-return-reason-config.delete');
Route::get('/subject-configuration', [SubjectConfigurationController::class, 'index'])
    ->name('subject-config.index');
Route::post('/subject-configuration/tracks', [SubjectConfigurationController::class, 'storeTrack'])
    ->name('subject-config.tracks.store');
Route::put('/subject-configuration/tracks/{track}', [SubjectConfigurationController::class, 'updateTrack'])
    ->name('subject-config.tracks.update');
Route::post('/subject-configuration/clusters', [SubjectConfigurationController::class, 'storeCluster'])
    ->name('subject-config.clusters.store');
Route::put('/subject-configuration/clusters/{cluster}', [SubjectConfigurationController::class, 'updateCluster'])
    ->name('subject-config.clusters.update');
Route::post('/subject-configuration/grade-levels', [SubjectConfigurationController::class, 'storeGradeLevel'])
    ->name('subject-config.grade-levels.store');
Route::put('/subject-configuration/grade-levels/{gradeLevel}', [SubjectConfigurationController::class, 'updateGradeLevel'])
    ->name('subject-config.grade-levels.update');
Route::post('/subject-configuration', [SubjectConfigurationController::class, 'store'])
    ->name('subject-config.store');
Route::put('/subject-configuration/{subject}', [SubjectConfigurationController::class, 'update'])
    ->name('subject-config.update');
Route::delete('/subject-configuration/{subject}', [SubjectConfigurationController::class, 'destroy'])
    ->name('subject-config.delete');
Route::post('/subject-configuration/preferred-courses', [SubjectConfigurationController::class, 'storePreferredCourse'])
    ->name('subject-config.preferred-courses.store');
Route::put('/subject-configuration/preferred-courses/{preferredCourse}', [SubjectConfigurationController::class, 'updatePreferredCourse'])
    ->name('subject-config.preferred-courses.update');
Route::delete('/subject-configuration/preferred-courses/{preferredCourse}', [SubjectConfigurationController::class, 'destroyPreferredCourse'])
    ->name('subject-config.preferred-courses.delete');

Route::get('/teacher-assignments', [TeacherAssignmentController::class, 'index'])
    ->name('teacher-assignments.index');
Route::post('/teacher-assignments', [TeacherAssignmentController::class, 'store'])
    ->name('teacher-assignments.store');
Route::post('/teacher-assignments/bulk', [TeacherAssignmentController::class, 'bulkAssign'])
    ->name('teacher-assignments.bulk');
Route::post('/teacher-assignments/copy', [TeacherAssignmentController::class, 'copy'])
    ->name('teacher-assignments.copy');
Route::post('/teacher-assignments/advisory', [TeacherAssignmentController::class, 'assignAdvisory'])
    ->name('teacher-assignments.advisory.assign');
Route::put('/teacher-assignments/advisory/{section}', [TeacherAssignmentController::class, 'updateAdvisory'])
    ->name('teacher-assignments.advisory.update');
Route::put('/teacher-assignments/{assignment}', [TeacherAssignmentController::class, 'update'])
    ->name('teacher-assignments.update');
Route::patch('/teacher-assignments/{assignment}/unlock-grades', [TeacherAssignmentController::class, 'unlockGrades'])
    ->name('teacher-assignments.unlock-grades');
Route::delete('/teacher-assignments/{assignment}', [TeacherAssignmentController::class, 'destroy'])
    ->name('teacher-assignments.delete');

Route::get('/section-configuration/{section}/students/sf1', [SectionConfigurationController::class, 'downloadSf1'])
    ->name('section-config.sf1');
Route::post('/section-configuration/{section}/students/import', [SectionConfigurationController::class, 'importStudents'])
    ->name('section-config.import');
Route::get('/section-configuration/{section}/students/import/{import}/status', [SectionConfigurationController::class, 'importStatus'])
    ->name('section-config.import-status');
