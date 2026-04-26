<?php

use Spatie\Honeypot\ProtectAgainstSpam;
use App\Http\Controllers\Auth\GoogleLoginController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Admin\AdministratorController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\IndexController as AdminIndexController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\TeacherCalendarController as AdminTeacherCalendarController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\EnrollmentController;


use App\Http\Controllers\Client\BlogController;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\CourseController;
use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\TeacherController;


use App\Http\Controllers\Student\PaymentController;
use App\Http\Controllers\Student\CartController;
use App\Http\Controllers\Student\IndexController as StudentController;

use App\Http\Controllers\Teacher\IndexController as TeacherIndexController;
use App\Http\Controllers\Teacher\CalendarController as TeacherCalendarController;


use App\Http\Controllers\IndexController;
use App\Http\Controllers\Student\OrderController;
use App\Http\Controllers\VideoRoomController;
use App\Livewire\Chat;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;


use App\Models\Blog;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Page;


// Authentication router
require __DIR__ . '/auth.php';
// Google Login
Route::get('auth/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback']);



// Notification routes (chung cho Admin, Teacher, Student)
Route::middleware(['auth:admin,teacher,web'])->prefix('notifications')->group(function () {
    Route::post('/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/read/{id}', [NotificationController::class, 'read'])->name('notifications.read');
});





// Booking (HV + GV dùng chung)
Route::middleware(['auth:web,teacher', 'verified'])->group(function () {
    Route::post('/booking/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/video-room/{meeting_link}', [VideoRoomController::class, 'show'])->name('video.room');
});


// Nhóm các Route yêu cầu Đăng nhập và Xác thực Email

// 1. Nhóm Route cho TEACHER (Sử dụng guard teacher)
Route::middleware(['auth:teacher', 'verified'])->prefix('teacher')->group(function () {
    Route::get('/chat', Chat::class)->name('teacher.chat');
    Route::get('/', [TeacherIndexController::class, 'index'])->name('teacher.index');
    Route::get('/calendar', [TeacherCalendarController::class, 'index'])->name('teacher.calendar');
    Route::post('/calendar/update', [TeacherCalendarController::class, 'update'])->name('teacher.calendar.update');
    Route::post('/calendar/get-schedule', [TeacherCalendarController::class, 'getSchedule'])->name('teacher.calendar.get-schedule');
    Route::get('/calendar/get-events', [TeacherCalendarController::class, 'getEvents'])->name('teacher.calendar.events');

    // Quản lý Profile cho Teacher
    Route::get('/profile', [TeacherIndexController::class, 'profile'])->name('teacher.profile');
    Route::put('/profile', [TeacherIndexController::class, 'update'])->name('teacher.profile.update');
    Route::delete('/profile', [TeacherIndexController::class, 'destroy'])->name('teacher.profile.destroy');


    // Booking
    Route::post('/booking/evaluate', [BookingController::class, 'evaluate'])->name('booking.evaluate');
});

// 2. Nhóm Route cho STUDENT (Sử dụng guard mặc định 'web')
Route::middleware(['auth:web', 'verified'])->group(function () {

    // --- NHÓM 1: QUẢN LÝ HỌC TẬP (Dashboard) ---
    Route::prefix('student')->group(function () {
        Route::get('/chat', Chat::class)->name('student.chat');
        Route::get('/', [StudentController::class, 'index'])->name('student.index');
        // Profile
        Route::controller(StudentController::class)->prefix('profile')->group(function () {
            Route::get('/', 'edit')->name('student.profile.edit');
            Route::patch('/', 'update')->name('student.profile.update');
            Route::delete('/', 'destroy')->name('student.profile.destroy');
        });
    });

    Route::get('/booking', [BookingController::class, 'index'])->name('booking');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/review', [BookingController::class, 'review'])->name('booking.review');

    // --- NHÓM 2: MUA SẮM & THANH TOÁN (E-commerce) ---
    Route::prefix('shop')->group(function () {
        // Cart
        Route::post('cart/add/{course}', [CartController::class, 'add'])->name('cart.add');
        Route::delete('cart/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');

        // Checkout & Payment flow
        Route::get('checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
        Route::get('detail/{order_code}', [OrderController::class, 'detail'])->name('orders.detail');
        Route::post('purchase', [OrderController::class, 'store'])->name('orders.purchase');
    });
    // Cổng thanh toán (Momo, VNPAY, Bank...)
    Route::prefix('payment')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('payment.index');
        Route::match(['get', 'post'], 'callback', [PaymentController::class, 'callback'])->name('payment.callback'); // => Xử lý xác nhận thanh toán
        Route::get('result/{order_code}', [PaymentController::class, 'result'])->name('payment.result');
        Route::get('/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');
    });
});


// 3. Nhóm Route cho ADMIN (Sử dụng guard admin)
Route::middleware(['auth:admin', 'verified', 'auto_permission'])->prefix('admin')->group(function () {

    Route::get('/chat', Chat::class)->name('admin.chat');
    // Dashboard chính của Admin
    Route::get('/', [AdminIndexController::class, 'index'])->name('admin.index');

    // Admin Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('admin.profile');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('admin.profile.update');

    // Cài đặt chung cho Admin
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    // Quản lý Media cho Admin
    Route::get('/media', [MediaController::class, 'index'])->name('admin.media');

    // Quản lý Lịch dạy cho Admin (Đã gộp vào Booking)
    // Quản lý Booking cho Admin
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings');
    Route::get('/bookings/events', [AdminBookingController::class, 'getEvents'])->name('admin.bookings.events');
    Route::patch('/bookings/{booking}/change-status', [AdminBookingController::class, 'changeStatus'])->name('admin.bookings.changeStatus');

    // Quản lý Gói học (Enrollment) cho Admin
    Route::patch('/enrollments/{enrollment}', [EnrollmentController::class, 'update'])->name('admin.enrollments.update');

    // Quản lý Order cho Admin
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{order}', [AdminOrderController::class, 'detail'])->name('admin.orders.detail');
    Route::put('/orders/{order}/update', [AdminOrderController::class, 'update'])->name('admin.orders.update');
    Route::get('/orders/{order}/download', [AdminOrderController::class, 'download'])->name('admin.orders.download');
    Route::post('/orders/{order}/resend', [AdminOrderController::class, 'resendEmail'])->name('admin.orders.resend');

    // Quản lý Payment log cho admin
    Route::get('/payment-logs', [AdminPaymentController::class, 'index'])->name('admin.payments');
    Route::get('/payment-logs/{payment}', [AdminPaymentController::class, 'detail'])->name('admin.payments.detail');

    // Quản lý Transactions cho Admin
    Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'detail'])->name('admin.transactions.detail');

    // Quản lý Voucher cho admin
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('admin.vouchers');
    Route::get('/vouchers/create', [VoucherController::class, 'create'])->name('admin.vouchers.create');
    Route::post('/vouchers', [VoucherController::class, 'store'])->name('admin.vouchers.store');
    Route::get('/vouchers/{voucher}/edit', [VoucherController::class, 'edit'])->name('admin.vouchers.edit');
    Route::put('/vouchers/{voucher}', [VoucherController::class, 'update'])->name('admin.vouchers.update');
    Route::post('/vouchers/{voucher}', [VoucherController::class, 'restore'])->name('admin.vouchers.restore')->withTrashed();
    Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('admin.vouchers.destroy')->withTrashed();

    // Quản lý Học viên
    Route::get('/students', [AdminStudentController::class, 'index'])->name('admin.students');
    Route::get('/students/{student}/detail', [AdminStudentController::class, 'detail'])->name('admin.students.detail');
    Route::get('/students/{student}/edit', [AdminStudentController::class, 'edit'])->name('admin.students.edit');
    Route::put('/students/{student}', [AdminStudentController::class, 'update'])->name('admin.students.update');
    Route::delete('/students/{student}', [AdminStudentController::class, 'destroy'])->name('admin.students.destroy');
    Route::patch('/students/{student}', [AdminStudentController::class, 'submit'])->name('admin.students.submit');
    Route::post('/students/{student}/restore', [AdminStudentController::class, 'restore'])->name('admin.students.restore')->withTrashed();

    // Quản lý Menu
    Route::get('/menu', [MenuController::class, 'index'])->name('admin.menus');
    Route::get('/menu/create', [MenuController::class, 'create'])->name('admin.menus.create');
    Route::post('/menu', [MenuController::class, 'store'])->name('admin.menus.store');
    Route::get('/menu/{menu}/edit', [MenuController::class, 'edit'])->name('admin.menus.edit');
    Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('admin.menus.update');
    Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('admin.menus.destroy');

    // Quản lý giáo viên
    Route::get('/teachers', [AdminTeacherController::class, 'index'])->name('admin.teachers');
    Route::get('/teachers/create', [AdminTeacherController::class, 'create'])->name('admin.teachers.create');
    Route::post('/teachers', [AdminTeacherController::class, 'store'])->name('admin.teachers.store');
    Route::get('/teachers/{teacher}/edit', [AdminTeacherController::class, 'edit'])->name('admin.teachers.edit');
    Route::put('/teachers/{teacher}', [AdminTeacherController::class, 'update'])->name('admin.teachers.update');
    Route::delete('/teachers/{teacher}', [AdminTeacherController::class, 'destroy'])->name('admin.teachers.destroy');
    Route::post('/teachers/{teacher}/restore', [AdminTeacherController::class, 'restore'])->name('admin.teachers.restore')->withTrashed();
    Route::delete('/teachers/{teacher}/force-delete', [AdminTeacherController::class, 'forceDelete'])->name('admin.teachers.force-delete')->withTrashed();
    Route::get('/teachers/{teacher}/calendar', [AdminTeacherCalendarController::class, 'index'])->name('admin.teachers.calendar');
    Route::get('/teachers/{teacher}/calendar/events', [AdminTeacherCalendarController::class, 'events'])->name('admin.teachers.calendar.events');
    Route::post('/teachers/{teacher}/calendar/edit', [AdminTeacherCalendarController::class, 'edit'])->name('admin.teachers.calendar.edit');
    Route::post('/teachers/{teacher}/calendar', [AdminTeacherCalendarController::class, 'update'])->name('admin.teachers.calendar.update');

    // Quản lý Pages cho Admin
    Route::get('/pages', [AdminPageController::class, 'index'])->name('admin.pages');
    Route::get('/pages/create', [AdminPageController::class, 'create'])->name('admin.pages.create');
    Route::post('/pages', [AdminPageController::class, 'store'])->name('admin.pages.store');
    Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('admin.pages.edit');
    Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('admin.pages.update');
    Route::delete('/pages/{page}', [AdminPageController::class, 'destroy'])->name('admin.pages.destroy');
    Route::post('/pages/{page}/restore', [AdminPageController::class, 'restore'])->name('admin.pages.restore')->withTrashed();
    Route::delete('/pages/{page}/force-delete', [AdminPageController::class, 'forceDelete'])->name('admin.pages.force-delete')->withTrashed();

    // Quản lý Leads tiềm năng
    Route::get('/leads', [LeadController::class, 'index'])->name('admin.leads');
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->name('admin.leads.destroy');
    Route::post('/leads/{lead}/restore', [LeadController::class, 'restore'])->name('admin.leads.restore')->withTrashed();
    Route::delete('/leads/{lead}/force-delete', [LeadController::class, 'forceDelete'])->name('admin.leads.force-delete')->withTrashed();

    // Quản lý Khóa học & Lộ trình cho Admin
    Route::get('/courses', [AdminCourseController::class, 'index'])->name('admin.courses');
    Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('admin.courses.create');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('admin.courses.store');
    Route::get('/courses/{course}/edit', [AdminCourseController::class, 'edit'])->name('admin.courses.edit');
    Route::put('/courses/{course}', [AdminCourseController::class, 'update'])->name('admin.courses.update');
    Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])->name('admin.courses.destroy');
    Route::post('/courses/{course}/restore', [AdminCourseController::class, 'restore'])->name('admin.courses.restore')->withTrashed();
    Route::delete('/courses/{course}/force-delete', [AdminCourseController::class, 'forceDelete'])->name('admin.courses.force-delete')->withTrashed();


    // Quản lý Blog cho Admin
    Route::get('/blogs', [AdminBlogController::class, 'index'])->name('admin.blogs');
    Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/blogs', [AdminBlogController::class, 'store'])->name('admin.blogs.store');
    Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('admin.blogs.update');
    Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('admin.blogs.destroy');
    Route::post('/blogs/{blog}/restore', [AdminBlogController::class, 'restore'])->name('admin.blogs.restore')->withTrashed();
    Route::delete('/blogs/{blog}/force-delete', [AdminBlogController::class, 'forceDelete'])->name('admin.blogs.force-delete')->withTrashed();

    // Quản lý Category
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    Route::post('/categories/{category}/restore', [CategoryController::class, 'restore'])->name('admin.categories.restore')->withTrashed();
    Route::delete('/categories/{category}/force-delete', [CategoryController::class, 'forceDelete'])->name('admin.categories.force-delete')->withTrashed();

    // Quản lý administrators
    Route::get('/administrators', [AdministratorController::class, 'index'])->name('admin.administrators');
    Route::post('/administrators', [AdministratorController::class, 'store'])->name('admin.administrators.store');
    Route::get('/administrators/{admin}/edit', [AdministratorController::class, 'edit'])->name('admin.administrators.edit');
    Route::put('/administrators/{admin}', [AdministratorController::class, 'update'])->name('admin.administrators.update');
    Route::delete('/administrators/{admin}', [AdministratorController::class, 'destroy'])->name('admin.administrators.destroy');
    Route::post('/administrators/{admin}/restore', [AdministratorController::class, 'restore'])->name('admin.administrators.restore')->withTrashed();
    Route::delete('/administrators/{admin}/force-delete', [AdministratorController::class, 'forceDelete'])->name('admin.administrators.force-delete')->withTrashed();

    // Quản lý Roles 
    Route::get('/roles', [RoleController::class, 'index'])->name('admin.roles');
    Route::get('/roles/{role}', [RoleController::class, 'show'])->name('admin.roles.show');
    Route::post('/roles', [RoleController::class, 'store'])->name('admin.roles.store');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('admin.roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');
    Route::post('/roles/{role}/restore', [RoleController::class, 'restore'])->name('admin.roles.restore')->withTrashed();
    Route::delete('/roles/{role}/force-delete', [RoleController::class, 'forceDelete'])->name('admin.roles.force-delete')->withTrashed();

    Route::get('/roles/{role}/users/create', [RoleController::class, 'createAddUser'])->name('admin.roles.users.create');
    Route::post('/roles/{role}/users/store', [RoleController::class, 'storeUser'])->name('admin.roles.users.store');
    Route::delete('/roles/{role}/users/{user?}', [RoleController::class, 'revokeUser'])->name('admin.roles.users.revoke');



    // Quản lý Permissions
    Route::get('/permissions', [PermissionController::class, 'index'])->name('admin.permissions');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('admin.permissions.store');
    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])->name('admin.permissions.update');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('admin.permissions.destroy');
});







// phần sẽ được xóa khi deploy
Route::get('/check-session', [IndexController::class, 'check_session'])->name('check.session');
Route::get('language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'vi'])) {
        abort(404);
    }
    Session::put('locale', $locale);
    return redirect()->back();
})->name('change-language');
// phần sẽ được xóa khi deploy





// Cấu hình laravel file manager
Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth:admin']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});

// Gom nhóm cho Menu
Route::menuGroup('System', function () {
    Route::get('/', [IndexController::class, 'index'])->name('home')->forMenu('Trang chủ');
    Route::get('/ve-chung-toi', [IndexController::class, 'about'])->name('about')->forMenu('Về chúng tôi');
});

// Client giáo viên
Route::menuGroup('Teacher', function () {
    Route::get('/giao-vien', [TeacherController::class, 'index'])->name('teachers')->forMenu('Giáo viên');
}, Teacher::class);
Route::get('/giao-vien/{slug}', [TeacherController::class, 'detail'])->name('teachers.detail');

// Client khóa học
Route::menuGroup('Course', function () {
    Route::get('/khoa-hoc', [CourseController::class, 'index'])->name('courses')->forMenu('Khóa học');
}, Course::class);
Route::get('/khoa-hoc/{slug}', [CourseController::class, 'detail'])->name('courses.detail');

// Client tin tức
Route::menuGroup('Blog', function () {
    Route::get('/tin-tuc', [BlogController::class, 'index'])->name('blog')->forMenu('Tin tức');
}, Blog::class);
Route::get('/danh-muc/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/tin-tuc/{slug}', [BlogController::class, 'detail'])->name('blog.detail');

// Client trang
Route::menuGroup('Page', function () {
    Route::get('/{slug}', [PageController::class, 'index'])->name('pages')->forMenu('Trang hệ thống');
}, Page::class, true);
Route::post('/{slug}', [PageController::class, 'store'])->name('pages.store')->middleware(ProtectAgainstSpam::class);
