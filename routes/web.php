<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ProfileController;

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

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage redirect to login
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Guest routes (only accessible when not logged in)
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    
    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    
    // Password reset routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
        ->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
        ->name('password.email');
    
    // Password reset link handling
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])
        ->name('password.update');
});

// Logout route (accessible when authenticated)
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::post('/photo', [ProfileController::class, 'uploadPhoto'])->name('photo.upload');
        Route::delete('/photo', [ProfileController::class, 'deletePhoto'])->name('photo.destroy');
    });
    
    // Common settings
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
    Route::get('/calendar', [DashboardController::class, 'calendar'])->name('calendar');
    
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Student Management
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [AdminController::class, 'manageStudents'])->name('index');
        Route::get('/create', [AdminController::class, 'createStudent'])->name('create');
        Route::post('/', [AdminController::class, 'storeStudent'])->name('store');
        Route::get('/{id}', [AdminController::class, 'showStudent'])->name('show');
        Route::get('/{id}/edit', [AdminController::class, 'editStudent'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'updateStudent'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'deleteStudent'])->name('destroy');
        Route::get('/{id}/courses', [AdminController::class, 'studentCourses'])->name('courses');
        Route::get('/{id}/results', [AdminController::class, 'studentResults'])->name('results');
    });
    
    // Teacher Management
    Route::prefix('teachers')->name('teachers.')->group(function () {
        Route::get('/', [AdminController::class, 'manageTeachers'])->name('index');
        Route::get('/create', [AdminController::class, 'createTeacher'])->name('create');
        Route::post('/', [AdminController::class, 'storeTeacher'])->name('store');
        Route::get('/{id}', [AdminController::class, 'showTeacher'])->name('show');
        Route::get('/{id}/edit', [AdminController::class, 'editTeacher'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'updateTeacher'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'deleteTeacher'])->name('destroy');
        Route::get('/{id}/courses', [AdminController::class, 'teacherCourses'])->name('courses');
    });
    
    // Course Management
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', [CourseController::class, 'index'])->name('index');
        Route::get('/create', [CourseController::class, 'create'])->name('create');
        Route::post('/', [CourseController::class, 'store'])->name('store');
        Route::get('/{id}', [CourseController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CourseController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CourseController::class, 'update'])->name('update');
        Route::delete('/{id}', [CourseController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/enroll', [CourseController::class, 'enrollStudents'])->name('enroll');
        Route::get('/{id}/students', [CourseController::class, 'courseStudents'])->name('students');
        Route::get('/{id}/attendance', [CourseController::class, 'courseAttendance'])->name('attendance');
    });
    
    // Department Management
    Route::prefix('departments')->name('departments.')->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [DepartmentController::class, 'create'])->name('create');
        Route::post('/', [DepartmentController::class, 'store'])->name('store');
        Route::get('/{id}', [DepartmentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DepartmentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DepartmentController::class, 'update'])->name('update');
        Route::delete('/{id}', [DepartmentController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/courses', [DepartmentController::class, 'departmentCourses'])->name('courses');
        Route::get('/{id}/teachers', [DepartmentController::class, 'departmentTeachers'])->name('teachers');
    });
    
    // Result Management
    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [ResultController::class, 'index'])->name('index');
        Route::get('/create', [ResultController::class, 'create'])->name('create');
        Route::post('/', [ResultController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ResultController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ResultController::class, 'update'])->name('update');
        Route::delete('/{id}', [ResultController::class, 'destroy'])->name('destroy');
        Route::get('/report', [ResultController::class, 'generateReport'])->name('report');
        Route::get('/export', [ResultController::class, 'export'])->name('export');
    });
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminController::class, 'reports'])->name('index');
        Route::get('/students', [AdminController::class, 'studentReport'])->name('students');
        Route::get('/teachers', [AdminController::class, 'teacherReport'])->name('teachers');
        Route::get('/courses', [AdminController::class, 'courseReport'])->name('courses');
        Route::get('/attendance', [AdminController::class, 'attendanceReport'])->name('attendance');
        Route::get('/results', [AdminController::class, 'resultReport'])->name('results');
    });
    
    // System Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [AdminController::class, 'settings'])->name('index');
        Route::put('/general', [AdminController::class, 'updateSettings'])->name('update');
        Route::post('/backup', [AdminController::class, 'backupDatabase'])->name('backup');
    });
});
    
/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    
    // Courses
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', [StudentController::class, 'myCourses'])->name('index');
        Route::get('/{id}', [StudentController::class, 'viewCourse'])->name('show');
        Route::post('/{id}/enroll', [StudentController::class, 'enrollCourse'])->name('enroll');
        Route::post('/{id}/drop', [StudentController::class, 'dropCourse'])->name('drop');
    });
    
    // Results
    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [StudentController::class, 'viewResults'])->name('index');
        Route::get('/{id}', [StudentController::class, 'viewResult'])->name('show');
        Route::get('/download/{id}', [StudentController::class, 'downloadResult'])->name('download');
    });
    
    // Attendance
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [StudentController::class, 'viewAttendance'])->name('index');
        Route::get('/course/{course_id}', [StudentController::class, 'courseAttendance'])->name('course');
        Route::get('/export', [StudentController::class, 'exportAttendance'])->name('export');
    });
    
    // Academic Transcript
    Route::prefix('transcript')->name('transcript.')->group(function () {
        Route::get('/', [StudentController::class, 'academicTranscript'])->name('index');
        Route::get('/download', [StudentController::class, 'downloadTranscript'])->name('download');
        Route::get('/print', [StudentController::class, 'printTranscript'])->name('print');
    });
    
    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [StudentController::class, 'profile'])->name('show');
        Route::put('/', [StudentController::class, 'updateProfile'])->name('update');
        Route::put('/password', [StudentController::class, 'updatePassword'])->name('password');
        Route::post('/photo', [StudentController::class, 'uploadPhoto'])->name('photo.upload');
    });
    
    // Documents
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [StudentController::class, 'documents'])->name('index');
        Route::post('/upload', [StudentController::class, 'uploadDocument'])->name('upload');
        Route::delete('/{id}', [StudentController::class, 'deleteDocument'])->name('delete');
    });
});
    
/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    
    // Courses
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', [TeacherController::class, 'assignedCourses'])->name('index');
        Route::get('/{id}', [TeacherController::class, 'viewCourse'])->name('show');
        Route::get('/{id}/students', [TeacherController::class, 'courseStudents'])->name('students');
        Route::get('/{id}/syllabus', [TeacherController::class, 'courseSyllabus'])->name('syllabus');
        Route::post('/{id}/syllabus', [TeacherController::class, 'updateSyllabus'])->name('syllabus.update');
    });
    
    // Student Management
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [TeacherController::class, 'manageStudents'])->name('index');
        Route::get('/{id}', [TeacherController::class, 'viewStudent'])->name('show');
        Route::get('/{id}/results', [TeacherController::class, 'studentResults'])->name('results');
        Route::get('/{id}/attendance', [TeacherController::class, 'studentAttendance'])->name('attendance');
    });
    
    // Attendance Management
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [TeacherController::class, 'viewAttendance'])->name('index');
        Route::post('/', [TeacherController::class, 'markAttendance'])->name('mark');
        Route::get('/course/{course_id}', [TeacherController::class, 'courseAttendance'])->name('course');
        Route::get('/report', [TeacherController::class, 'attendanceReport'])->name('report');
        Route::get('/export', [TeacherController::class, 'exportAttendance'])->name('export');
    });
    
    // Result Management
    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [TeacherController::class, 'manageResults'])->name('index');
        Route::post('/', [TeacherController::class, 'storeResults'])->name('store');
        Route::get('/create', [TeacherController::class, 'createResult'])->name('create');
        Route::get('/{id}/edit', [TeacherController::class, 'editResult'])->name('edit');
        Route::put('/{id}', [TeacherController::class, 'updateResult'])->name('update');
        Route::delete('/{id}', [TeacherController::class, 'deleteResult'])->name('delete');
        Route::get('/export', [TeacherController::class, 'exportResults'])->name('export');
    });
    
    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [TeacherController::class, 'profile'])->name('show');
        Route::put('/', [TeacherController::class, 'updateProfile'])->name('update');
        Route::put('/password', [TeacherController::class, 'updatePassword'])->name('password');
        Route::post('/photo', [TeacherController::class, 'uploadPhoto'])->name('photo.upload');
    });
    
    // Notices
    Route::prefix('notices')->name('notices.')->group(function () {
        Route::get('/', [TeacherController::class, 'notices'])->name('index');
        Route::post('/', [TeacherController::class, 'createNotice'])->name('store');
        Route::put('/{id}', [TeacherController::class, 'updateNotice'])->name('update');
        Route::delete('/{id}', [TeacherController::class, 'deleteNotice'])->name('delete');
    });
});
    
});

/*
|--------------------------------------------------------------------------
| Common Routes (Accessible by all authenticated users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [DashboardController::class, 'notifications'])->name('index');
        Route::get('/unread', [DashboardController::class, 'unreadNotifications'])->name('unread');
        Route::post('/mark-as-read', [DashboardController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [DashboardController::class, 'markAllAsRead'])->name('mark-all-read');
    });
    
    // Calendar
    Route::prefix('calendar')->name('calendar.')->group(function () {
        Route::get('/', [DashboardController::class, 'calendar'])->name('index');
        Route::get('/events', [DashboardController::class, 'getEvents'])->name('events');
        Route::post('/events', [DashboardController::class, 'createEvent'])->name('events.store');
        Route::put('/events/{id}', [DashboardController::class, 'updateEvent'])->name('events.update');
        Route::delete('/events/{id}', [DashboardController::class, 'deleteEvent'])->name('events.delete');
    });
    
    // Messages
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [DashboardController::class, 'messages'])->name('index');
        Route::get('/compose', [DashboardController::class, 'composeMessage'])->name('compose');
        Route::post('/send', [DashboardController::class, 'sendMessage'])->name('send');
        Route::get('/{id}', [DashboardController::class, 'viewMessage'])->name('view');
        Route::delete('/{id}', [DashboardController::class, 'deleteMessage'])->name('delete');
    });
});

/*
|--------------------------------------------------------------------------
| Error Routes
|--------------------------------------------------------------------------
*/

// 403 Forbidden
Route::get('/403', function () {
    return response()->view('errors.403', [], 403);
})->name('errors.403');

// 404 Not Found
Route::get('/404', function () {
    return response()->view('errors.404', [], 404);
})->name('errors.404');

// 500 Server Error
Route::get('/500', function () {
    return response()->view('errors.500', [], 500);
})->name('errors.500');

// Maintenance Mode
Route::get('/maintenance', function () {
    return response()->view('errors.maintenance', [], 503);
})->name('maintenance');

// Catch-all route for 404 errors
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
