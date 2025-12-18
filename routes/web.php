<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MinutesController;
use App\Http\Controllers\ExceptionRequestController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MinuteStudentController;

// الصفحة الرئيسية (متاحة للجميع)
// Route::get('/', fn () => view('dashboard'));

// جميع الصفحات التالية تتطلب تسجيل الدخول
Route::middleware(['auth'])->group(function () {

    // لوحة التحكم
    Route::get('/', fn () => view('dashboard'))->name('dashboard');

    // إدارة المستخدمين والأدوار
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);

    // AJAX: جلب الكليات والبرامج ديناميكيًا
    Route::get('/ajax/faculties/{university}', [AjaxController::class, 'getFaculties']);
    Route::get('/ajax/programs/{faculty}', [AjaxController::class, 'getPrograms']);

    // إدارة الجامعات والكليات والبرامج
    Route::resource('universities', UniversityController::class);
    Route::resource('faculties', FacultyController::class);
    Route::resource('programs', ProgramController::class);

    // إدارة الطلاب
    Route::resource('students', StudentController::class);

    // Route لإنشاء طلاب متعددين
    Route::post('/students/store-multiple', [StudentController::class, 'storeMultiple'])
        ->name('students.store_multiple');

    // Route لإنشاء الطلاب (يمكن الاستغناء عنها إذا أردنا استخدام resource فقط)
    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');

    // إدارة المذكرات
    Route::resource('minutes', MinutesController::class);

    // إسناد الطلاب للمذكرات
    Route::get('minutes/{minute}/students/create', [MinuteStudentController::class, 'create'])
        ->name('minutes.students.create');
    Route::post('minutes/{minute}/students', [MinuteStudentController::class, 'store'])
        ->name('minutes.students.store');

    // إدارة الطلبات الاستثنائية
    Route::resource('exception_requests', ExceptionRequestController::class);

    // إدارة المخالفات
    Route::resource('violations', ViolationController::class);

    // Route لعرض مذكرات الطالب
    Route::get('/student/minutes', [MinutesController::class, 'showStudent'])
        ->name('show.minutes.student');

    Route::post('/minutes/store-temp', [MinutesController::class, 'storeTemp'])
        ->name('minutes.storeTemp');

        Route::prefix('wizard')->group(function () {
    
    Route::get('/', [StudentController::class, 'index'])->name('wizard.index');

    Route::post('/store', [StudentController::class, 'store'])->name('wizard.final.store');

    Route::get('/programs/{faculty}', [StudentController::class, 'getPrograms']);
});

});
