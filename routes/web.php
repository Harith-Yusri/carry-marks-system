<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AssessmentController;

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/my-mark', [DashboardController::class, 'marks'])->name('my.mark');
Route::get('/my-mark/report/download', [DashboardController::class, 'downloadReport'])->name('marks.report');
Route::get('/my-mark/{courseId}', [DashboardController::class, 'marksBreakdown'])->name('marks.breakdown');
Route::get('/grades', [GradeController::class, 'index'])->name('grades');
Route::get('/grades/{course}/classes', [GradeController::class, 'classes'])->name('grade.classes');
Route::get('/grades/{course}/classes/{classId}/grade', [GradeController::class, 'gradeClass'])->name('grade.class');
Route::post('/grades/{course}/classes/{classId}/save', [GradeController::class, 'saveMarks'])->name('grade.save');
Route::get('/grades/{course}/classes/{classId}/export', [GradeController::class, 'exportReport'])->name('grade.export');

// Assessment Routes
Route::get('/assessment', [AssessmentController::class, 'index'])->name('assessment');
Route::post('/assessment', [AssessmentController::class, 'store'])->name('assessments.store');
Route::post('/assessment/update', [AssessmentController::class, 'update'])->name('assessments.update');
Route::post('/assessment/delete', [AssessmentController::class, 'destroy'])->name('assessments.destroy');
