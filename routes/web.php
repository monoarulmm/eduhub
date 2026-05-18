<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use Illuminate\Support\Facades\Artisan;
// Controller base paths
$controller_path = 'App\Http\Controllers';
$controller_path_admin = 'App\Http\Controllers\Admin';
// Home page search route (AJAX)
Route::get('/search', [\App\Http\Controllers\UserController::class, 'search'])->name('home.search');
// ----------------------
// Guest Exam Routes
// ----------------------
use App\Http\Controllers\BkashController;



Route::get('/payment-page', [BkashController::class, 'index'])
    ->name('payment.page');

Route::post('/bkash/create', [BkashController::class, 'create'])->name('bkash.create');
Route::get('/bkash/callback', [BkashController::class, 'callback'])->name('bkash.callback');
Route::get('/bkash/success', [BkashController::class, 'success'])->name('bkash.success');

Route::get('/payment-failed', [BkashController::class, 'failed'])
    ->name('payment.failed');


use App\Http\Controllers\GuestExamController;

use App\Http\Controllers\GuestOfflineExamController;
use App\Http\Controllers\StudentDashboardController;
use App\Models\GuestExam;

// Admin offline exam enroll
Route::get('/admin/offline-exam/enroll', [GuestOfflineExamController::class, 'adminEnrollForm'])->name('admin.offline.enroll.form');
Route::post('/admin/offline-exam/enroll', [GuestOfflineExamController::class, 'adminEnroll'])->name('admin.offline.enroll');


Route::get('/guest/exams', [GuestOfflineExamController::class, 'index'])->name('guest.exams');
Route::post('/guest/enroll', [GuestOfflineExamController::class, 'enroll'])->name('guest.enroll');

// student
Route::post('/offline-enroll', [StudentDashboardController::class, 'offlineEnroll'])->name('student.offline.enroll');

Route::get('/student/admit/{code}', [StudentDashboardController::class, 'admit'])->name('student.admit');
Route::get('/payment/{id}', [StudentDashboardController::class, 'paymentPage'])->name('student.payment');
Route::post('/payment/submit/{id}', [StudentDashboardController::class, 'submitPayment'])->name('student.payment.submit');
Route::get('/student/admit/{code}/pdf', [StudentDashboardController::class, 'admitPdf'])->name('student.admit.pdf');


Route::get('/guest/admit/{code}', [GuestOfflineExamController::class, 'admit'])->name('guest.admit');
Route::get('/guest/admit/{code}/pdf', [GuestOfflineExamController::class, 'admitPdf'])->name('guest.admit.pdf');
Route::post('/guest/{id}/confirm-payment', [GuestOfflineExamController::class, 'confirmPayment'])->name('guest.confirm.payment');
// Show list of pending payments (submitted but not verified)
Route::get('/admin/exam-payments', [GuestOfflineExamController::class, 'adminPaymentList'])->name('admin.payments.admitlist');

// Mark payment as verified / paid
Route::post('/admin/payments/{id}/mark-paid', [GuestOfflineExamController::class, 'markAsPaid'])->name('admin.payments.mark');

// Handle admit code submission & PDF download
Route::post('/guest/admit/download', [GuestOfflineExamController::class, 'downloadByCode'])->name('guest.admit.download');

Route::get('/result-pdf/{code}', [GuestOfflineExamController::class, 'resultPdf']);
Route::get('/result-pdf', function (\Illuminate\Http\Request $request) {
    if (!$request->admit_code) {
        return redirect()->back()->with('error', 'Please enter admit code');
    }
    return redirect('/result-pdf/' . $request->admit_code);
})->name('result.pdf');
// Route::get(uri: '/result/search', action: [$controller_path . '\UserController',  'OfflineResultSearchForm'])->name('result.pdf');
Route::get('/result-search', [GuestOfflineExamController::class, 'showSearchForm'])
    ->name('result.search.form');

// Route::get('/result-search', function () {
//     return view('content.user.exams.offline_exam_result_find');
// });


// Guest exam form
Route::get('/guest/exam/online', [\App\Http\Controllers\UserController::class, 'guestexam'])
    ->name('guest.exam.online');



Route::post('/exam/{id}/confirm', [$controller_path . '\UserController', 'confirmPayment'])->name('exam.confirmPayment');

use App\Http\Controllers\ExamResultController;
// Show search form
Route::get('/exam/result/search', [ExamResultController::class, 'findResultForm'])->name('exam.result.search.form');

// Search by result code
Route::post('/exam/result/search', [ExamResultController::class, 'findResult'])->name('exam.result.search');
Route::get('exam/result/{attemptId}', [ExamResultController::class, 'mcqresult'])->name('guest.exam.result');

// Download PDF
Route::get('/exam/result/{id}/pdf', [ExamResultController::class, 'downloadPdf'])->name('exam.result.pdf');


Route::prefix('guest')->group(function () {
    Route::get('exam/{examId}', [GuestExamController::class, 'takeExam'])->name('guest.exam.take');
    Route::post('exam/{examId}/submit', [GuestExamController::class, 'submitExam'])->name('guest.exam.submit');



    Route::get('guest/exam/result/id', [GuestExamController::class, 'findResultByIdForm'])->name('guest.exam.find.id');


    Route::get('/guest/exam/payment/{exam}', [GuestExamController::class, 'paymentPage'])->name('exam.payment.page');
    Route::post('/guest/exam/confirm-payment/{exam}', [GuestExamController::class, 'confirmPayment'])->name('confirm.payment');
});





/*
|--------------------------------------------------------------------------
| User Routes (Public + Auth)
|--------------------------------------------------------------------------
*/

$controller_path = 'App\Http\Controllers';
Route::get('courses/{course}', [$controller_path . '\Admin\CourseController', 'show'])->name('courses.show');

Route::get('/admission/contact', [$controller_path . '\UserController', 'contactadmission'])->name('admission.contact');
Route::get('/teacher/hea', [$controller_path . '\UserController', 'teacher'])->name('course.teacher');
Route::get('/hea/gallery', [$controller_path . '\UserController', 'gallery'])->name('gallery.hea');
Route::get('/hea/about', [$controller_path . '\UserController', 'about'])->name('about.hea');
Route::get('/hea/reviews', [$controller_path . '\UserController', 'reviews'])->name('review.hea');

Route::get('/admit/search', action: [$controller_path . '\UserController',  'showAdmitSearchForm'])->name('admit.search');


// Route::post('/send-registercontact', [App\Http\Controllers\OrderController::class, 'send_registercontact'])
//     ->name('send.registercontact');

Route::post('/send-admission/contact', [$controller_path . '\Admin\RegisterContactController', 'sendEmailadmission'])
    ->name('send.contact.admission');
// Public pages
Route::get('/', [$controller_path . '\UserController', 'index'])->name('home.index');
// Route::get('/home', [$controller_path . '\UserController', 'index']);
Route::get('/contact', [$controller_path . '\UserController', 'contact']);
Route::get('/category/{id}', [$controller_path_admin . '\CategoryController', 'show'])->name('category.show');
Route::get('/batch/{id}', [$controller_path_admin . '\StudentadmitController', 'show'])->name('batch.show');
Route::get('/course/{id}', [$controller_path_admin . '\StudentadmitController', 'course_show'])->name('course.show');

// Contact / Register forms
Route::post('/send-contact', [$controller_path_admin . '\ContactController', 'sendEmail'])->name('send.contact');
Route::post('/send-message', [$controller_path_admin . '\ContactController', 'sendEmail'])->name('contact.send');
// Route::post('/register-send-contact', [$controller_path_admin . '\RegisterContactController', 'sendEmail'])->name('send.registercontact');
Route::post('/register-send-message', [$controller_path_admin . '\RegisterContactController', 'sendEmail'])->name('registercontact.send');

// Notices
Route::get('/user/notices', [$controller_path . '\UserController', 'publicnotices'])->name('user.notices');
Route::get('/notices/{notice}/download', [$controller_path_admin . '\NoticeController', 'download'])->name('notices.download');
Route::get('/notice/{id}', [$controller_path . '\UserController', 'show'])->name('notice.show');
// Reviews
Route::post('/courses/{course}/reviews', [$controller_path . '\ReviewController', 'store'])
    ->middleware('auth')->name('reviews.store');



Route::get('/products/{product}', [$controller_path . '\ProductController', 'show'])->name('products.show');
Route::post('/products/{product}/comments', [$controller_path . '\CommentController', 'store'])->name('comments.store');

Route::resource('replies', $controller_path . '\Admin\ReplyController');

use App\Http\Controllers\CommentController;

Route::post('products/{product}/comments', [CommentController::class, 'store'])->name('comments.store');
// Product comments


// Checkout & Cart
Route::get('/cart', [$controller_path . '\CartController', 'index'])->name('cart.index');
Route::post('/cart/add', [$controller_path . '\CartController', 'add'])->name('cart.add');
Route::post('/cart/update', [$controller_path . '\CartController', 'update'])->name('cart.update');
Route::post('/cart/remove', [$controller_path . '\CartController', 'remove'])->name('cart.remove');
Route::post('/cart/apply-coupon', [$controller_path . '\CartController', 'applyCoupon'])->name('cart.applyCoupon');

Route::get('/checkout', [$controller_path . '\CheckoutController', 'index'])->name('checkout.index');
Route::get('/checkout/product', [$controller_path . '\CheckoutController', 'productCheckoutPage'])->name('checkout.product.page');

Route::post('/checkout/product', [$controller_path . '\CheckoutController', 'checkoutProduct'])->name('checkout.product');

Route::get('/checkout/product/success/{orderId}', [$controller_path . '\CheckoutController', 'productSuccess'])->name('checkout.product.success');
Route::get('/checkout/course', [$controller_path . '\CheckoutController', 'courseCheckoutPage'])->name('checkout.course.page');
Route::post('/checkout/course', [$controller_path . '\CheckoutController', 'checkoutCourse'])->name('checkout.course');
Route::get('/checkout/course/success/{orderId}', [$controller_path . '\CheckoutController', 'courseSuccess'])->name('checkout.course.success');

Route::get('/my-courses', [$controller_path . '\OrderController', 'myCourses'])->name('my.courses');
Route::post('/my-courses/{course}/submit-payment', [$controller_path . '\OrderController',  'submitPaymentCourse'])->name('courses.submitPayment');
Route::get('/course/{course}/{studentId}/{pass}/access', [$controller_path . '\OrderController',  'access'])->name('course.access');
// web.php
Route::post('/orders/{order}/submit-payment', [$controller_path . '\OrderController',  'submitPayment'])
    ->name('orders.submitPayment');


Route::post('/user-courses/store', [$controller_path . '\OrderController', 'storeUserCourse'])
    ->name('usercourses.store');

Route::get('/my-orders', [$controller_path . '\OrderController', 'myOrders'])->name('my.orders');
Route::get('/orders/{order}', [$controller_path . '\OrderController', 'show'])->name('orders.show');

// Email verification
Route::get('/email/verify', fn() => view('auth.verify-email'))->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/');
})->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
Route::get('/user/admission', action: [$controller_path . '\UserController', 'admission'])->name('student.admission');

Route::post('studentadmits', [$controller_path . '\Admin\StudentAdmitController', 'store'])->name('studentadmits.store');

use App\Http\Controllers\UserController;

Route::get('/course/{course}/students', [UserController::class, 'course_with_stu'])->name('course.students');
Route::get('/batch/{batch}/students', [UserController::class, 'batch_with_stu'])->name('batch.students');


/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
*/
// Route::prefix('payment/rupantor')->group(function () use ($controller_path) {
//     Route::post('/course', [$controller_path . '\Payment\RupantorController', 'payForCourse'])->name('payment.course');
//     Route::post('/product', [$controller_path . '\Payment\RupantorController', 'payForProduct'])->name('payment.product');
//     Route::get('/success', [$controller_path . '\Payment\RupantorController', 'success'])->name('payment.success');
//     Route::get('/cancel', [$controller_path . '\Payment\RupantorController', 'cancel'])->name('payment.cancel');
// });



// সকল ক্যাশ ক্লিয়ার করার জন্য
Route::get('/clear-all', function () {
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');
    Artisan::call('cache:clear');
    return "✅ All Cache Cleared & Optimized!";
});

// স্টোরেজ লিঙ্ক তৈরি করার জন্য (যদি ইমেজ না দেখায়)

Route::get('/storage-link', function () {
    $targetFolder = storage_path('app/public');
    $linkFolder = $_SERVER['DOCUMENT_ROOT'] . '/storage';
    symlink($targetFolder, $linkFolder);
});

// সকল ক্যাশ ক্লিয়ার করার জন্য
Route::get('/clear-all', function () {
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');
    Artisan::call('cache:clear');
    return "✅ All Cache Cleared & Optimized!";
});



Route::middleware(['auth', StudentMiddleware::class])->group(function () use ($controller_path) {

    // Student Dashboard
    Route::get('/student/dashboard', [$controller_path . '\StudentDashboardController', 'index'])->name('student.dashboard');

    Route::get('exam/{exam}/take', [$controller_path . '\StudentDashboardController', 'takeExam'])->name('student.exam.take');
    Route::post('exam/{exam}/submit', action: [$controller_path . '\StudentDashboardController', 'submitExam'])->name('student.exam.submit');

    // Notice List page
    Route::get('/student/notices', [$controller_path . '\StudentDashboardController',  'notice'])->name('student.notices.index');
    Route::get('/student/class', [$controller_path . '\StudentDashboardController',  'myclass'])->name('student.class.index');
    Route::get('/student/result', [$controller_path . '\StudentDashboardController',  'results'])->name('student.result.index');
    Route::get('/student/attendance', [$controller_path . '\StudentDashboardController',  'attendance'])->name('student.attendance.index');

    // Show single notice (with PDF)
    Route::get('student/notices/{notice}', [$controller_path . '\StudentDashboardController',  'showNotice'])->name('student.notices.show');
    Route::get('/student/profile', [$controller_path . '\StudentDashboardController', 'profile'])->name('student.profile');
    Route::post('/student/profile/update', [$controller_path . '\StudentDashboardController', 'updateProfile'])->name('student.profile.update');
});



use App\Http\Controllers\Teacher\ExamController;
use App\Http\Controllers\Admin\NoticeController;
// 🧑‍🏫 Teacher Exam Routes
$controller_path = 'App\Http\Controllers';

// ✅ Guest attempt search page
Route::get('/exam/attempt/search', [UserController::class, 'attemptSearchPage'])->name('exam.attempt.search');
Route::post('/exam/attempt/search', [UserController::class, 'attemptSearchResult'])->name('exam.attempt.search.result');

Route::prefix('teacher')->middleware(['auth', TeacherMiddleware::class])->group(function () {
    // Exams CRUD
    $controller_path_admin = 'App\Http\Controllers\Admin';

    $controller_path = 'App\Http\Controllers';

    Route::get('profile', [$controller_path . '\TeacherDashboardController', 'profile'])->name('teacher.profile');
    Route::post('profile/update', [$controller_path . '\TeacherDashboardController', 'updateProfile'])->name('teacher.profile.update');
    Route::get('exams/teacher', [ExamController::class, 'index'])->name('teacher.exams.index');  //teacher exam all
    Route::get('exams/create/', [ExamController::class, 'create'])->name('teacher.exams.create'); //teacher create exam
    Route::post('exams', [ExamController::class, 'store'])->name('teacher.exams.store'); //teacher exam store
    Route::get('exams/{exam}/edit', [ExamController::class, 'edit'])->name('teacher.exams.edit'); //teacher exam edit
    Route::put('exams/{exam}', [ExamController::class, 'update'])->name('teacher.exams.update'); //teacher exam update
    Route::delete('exams/{exam}', [ExamController::class, 'destroy'])->name('teacher.exams.destroy'); //exam teacher delete
    Route::get('exams/{exam}', [ExamController::class, 'show'])->name('teacher.exams.show');

    // Exam Questions
    Route::post('exams/{exam}/questions', [ExamController::class, 'addQuestion'])->name('teacher.exams.addQuestion');
    Route::delete('exams/{exam}/questions/{question}', [ExamController::class, 'deleteQuestion'])->name('teacher.exams.deleteQuestion');
    // Exam Attempts & Results
    Route::get('exams/{exam}/attempts', [ExamController::class, 'attempts'])->name('teacher.exams.attempts');
    Route::get('exams/{exam}/results', [ExamController::class, 'results'])->name('teacher.exams.results');
    Route::post('/exams/{exam}/generate-results', [ExamController::class, 'generateResults'])
        ->name('teacher.exams.generateResults');
    // Show written questions for grading
    Route::get('/attempt/{attempt}/grade-written', [ExamController::class, 'gradeWrittenPage'])
        ->name('teacher.exams.gradeWritten');


    // Route::post('/attempt/{attempt}/grade-written/submit', [ExamController::class, 'gradeWrittenSubmit'])
    //     ->name('teacher.exams.gradeWrittenSubmit');

    // Show written grading page
    Route::get('/exam/attempt/{attempt}/grade-written', [ExamController::class, 'gradeWrittenPage'])
        ->name('teacher.exams.gradeWrittenPage');

    // Submit written marks
    Route::post('/exam/attempt/{attempt}/grade-written', [ExamController::class, 'gradeWrittenSubmit'])
        ->name('teacher.exams.gradeWrittenSubmit');
    // Delete attempt
    Route::delete('/teacher/exams/attempt/{attempt}', [ExamController::class, 'deleteAttempt'])
        ->name('teacher.exams.deleteAttempt');

    Route::get('exams/get-batches/{course}', action: [ExamController::class, 'getBatchesByCourse'])->name('exams.getBatches');
    // Education
    Route::get('education_pages', [$controller_path . '\Teacher\EducationController', 'index'])->name('education.index');
    Route::get('education/create', [$controller_path . '\Teacher\EducationController', 'create'])->name('education.create');
    Route::post('education', [$controller_path . '\Teacher\EducationController', 'store'])->name('education.store');
    Route::get('education/{education}/edit', [$controller_path . '\Teacher\EducationController', 'edit'])->name('education.edit');
    Route::put('education/{education}', [$controller_path . '\Teacher\EducationController', 'update'])->name('education.update');
    Route::delete('education/{education}', [$controller_path . '\Teacher\EducationController', 'destroy'])->name('education.destroy');

    Route::get('education/get-batches/{course}', [$controller_path . '\Teacher\EducationController', 'getBatchesByCourse'])->name('teacher.education.batches');



    // Attendance // Admin Attendance Show Route
    Route::get('/attendance/students/{batch}', [$controller_path_admin . '\AttendanceController', 'getBatchStudents'])->name('attendance.students');
    Route::get('/attendance', [$controller_path_admin . '\AttendanceController', 'index'])->name('admin.attendance.index');
    Route::get('/attendance/create', [$controller_path_admin . '\AttendanceController', 'create'])->name('admin.attendance.create');
    Route::post('/attendance/store', [$controller_path_admin . '\AttendanceController', 'store'])->name('attendance.store');
    Route::post('attendance/{batch_id}/{date}/update', [$controller_path_admin . '\AttendanceController', 'update'])->name('admin.attendance.update');





    Route::get('attendance/get-batches/{course}', [$controller_path_admin . '\AttendanceController',  'getBatchesByCourse'])
        ->name('attendance.getBatches');
    // routes/web.php
    Route::get('notice/get-batches/{course}', [NoticeController::class, 'getBatchesByCourse'])->name('teacher.notice.batches');




    Route::get('/admin/attendance/{batch_id}/{date}', [App\Http\Controllers\Admin\AttendanceController::class, 'show'])
        ->name('admin.attendance.show');


    // Teacher Dashboard
    Route::get('dashboard', [$controller_path . '\TeacherDashboardController', 'index'])->name('teacher.dashboard');

    Route::resource('notices', controller: $controller_path_admin . '\NoticeController');



    // routes/web.php
    // routes/web.php
    // Route::get('/get-students/{batchId}', [$controller_path . '\TeacherDashboardController', 'getStudents'])
    //     ->name('teacher.getStudents');

    // Route::get('/get-student-exams/{studentId}', [$controller_path . '\TeacherDashboardController', 'getStudentExams'])
    //     ->name('teacher.getStudentExams');
});



use App\Http\Controllers\TeacherDashboardController;
// Exam list dekhar jonno
Route::get('/teacher/student/{id}/exams', [TeacherDashboardController::class, 'studentExamsForTeacher'])->name('teacher.student.exams');

// Student ke enroll korar jonno
Route::get('/teacher/download-admit/{code}', [TeacherDashboardController::class, 'teacherDownloadAdmit'])
    ->name('teacher.download.admit');
Route::post('/teacher/enroll-student', [TeacherDashboardController::class, 'teacherEnrollStudent'])->name('teacher.enroll.student');
// Payment paid mark korar jonno
Route::post('/teacher/mark-paid', [TeacherDashboardController::class, 'markAsPaid'])->name('teacher.mark.paid');
Route::get('/batches/{batch}/students', [TeacherDashboardController::class, 'showStudents'])->name('batches.students');
Route::get('/student/{id}/available-exams', [TeacherDashboardController::class, 'studentExams'])->name('student.exams');
/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by Middleware)
|--------------------------------------------------------------------------
*/






// Route::resource('users', \App\Http\Controllers\Admin\UserController::class);


Route::resource('products', $controller_path . '\ProductController');

use App\Http\Controllers\AdminController;


use App\Http\Controllers\Admin\OfflineExamController;






Route::post('studentadmits', [$controller_path . '\Admin\StudentadmitController', 'store'])->name('studentadmits.store');


Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    $controller_path = 'App\Http\Controllers';
    $controller_path_admin = 'App\Http\Controllers\Admin';

    Route::post('/Course/{order}/update-status/Course', [$controller_path . '\OrderController',  'updateStatusCourse'])->name('admin.orders.updateStatusCourse');
    Route::delete('/admin/orders/delete-course/{id}', [$controller_path . '\OrderController',  'deleteCourse'])->name('admin.orders.deleteCourse');


    Route::get('/offline-exams', [OfflineExamController::class, 'index'])->name('admin.offline_exam.index');
    Route::post('/offline-exams/{id}/update-fee', [OfflineExamController::class, 'updateFee'])->name('admin.offline_exam.updateFee');
    Route::post('/offline-exams/discount', [OfflineExamController::class, 'updateDiscount'])->name('admin.offline_exam.discount');




    // multiple delete all geust exam

    Route::get('/admin/guest-exams', [OfflineExamController::class, 'list'])->name('admin.guestexam.index');
    Route::delete('/guest-exams/{id}', [OfflineExamController::class, 'destroy'])->name('admin.guestexam.delete');

    Route::get('guest-exam/export', [OfflineExamController::class, 'exportExcel'])->name('admin.guestexam.export');
    Route::patch('guestexam/{guest}/{exam}/marks', [OfflineExamController::class, 'updateMarks'])->name('admin.guestexam.updateMarks');
    Route::delete('/guest-exam/delete-multiple', [OfflineExamController::class, 'deleteMultiple'])
        ->name('admin.guestexam.deleteMultiple');
    Route::get('guest-exam/export', [OfflineExamController::class, 'exportExcel'])->name('admin.guestexam.export');


    Route::post('/orders/{order}/update-status', [$controller_path . '\OrderController',  'updateStatus'])->name('admin.orders.updateStatus');
    Route::delete('/admin/orders/{id}', [$controller_path . '\OrderController',  'destroy'])->name('admin.orders.delete');

    Route::post('/orders/{order}/update-shipping', [$controller_path . '\OrderController',  'updateShipping'])->name('admin.orders.updateShipping');

    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);


    // Orders
    Route::get('/admin/orders', [AdminController::class, 'ordersIndex'])->name('admin.orders');
    Route::post('/admin/orders/{id}/update', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update');

    // User Courses
    Route::get('/admin/user-courses', [AdminController::class, 'onlineCoursesIndex'])->name('admin.user_courses');
    Route::post('/admin/user-courses/{id}/update-payment', [AdminController::class, 'updateUserCoursePayment'])->name('admin.user_courses.update_payment');
    //   Route::resource('notices', $controller_path_admin . '\NoticeController');
    // Other admin resources
    Route::resource('companies', $controller_path_admin . '\CompanyController');
    // Route::resource('courses', $controller_path_admin . '\CourseController');


    Route::resource('coupons', $controller_path_admin . '\CouponController');
    Route::resource('replies', $controller_path_admin . '\ReplyController');
    // Democlass
    Route::get('democlass_pages', [$controller_path_admin . '\DemoClassController', 'index'])->name('democlass.index');
    Route::get('democlass/create', [$controller_path_admin . '\DemoClassController', 'create'])->name('democlass.create');
    Route::post('democlass', [$controller_path_admin . '\DemoClassController', 'store'])->name('democlass.store');
    Route::get('democlass/{democlass}/edit', [$controller_path_admin . '\DemoClassController', 'edit'])->name('democlass.edit');
    Route::put('democlass/{democlass}', [$controller_path_admin . '\DemoClassController', 'update'])->name('democlass.update');
    Route::delete('democlass/{democlass}', [$controller_path_admin . '\DemoClassController', 'destroy'])->name('democlass.destroy');
    // Official Cost
    Route::get('/monthly-report', [$controller_path_admin . '\OfficialCostController', 'monthlyReport'])
        ->name('reports.monthly');

    Route::get('/reports/yearly', [$controller_path_admin . '\OfficialCostController', 'yearlyReport'])
        ->name('reports.yearly');

    Route::resource('official_costs', $controller_path_admin . '\OfficialCostController');

    // Route::resource('comments', $controller_path . '\CommentController');
    // Comments Routes (manual instead of resource)
    Route::get('comments', [CommentController::class, 'index'])->name('comments.index');        // All comments list

    // Route::post('comments', [CommentController::class, 'store'])->name('comments.store');        // Store new comment
    Route::get('comments/{comment}', [CommentController::class, 'show'])->name('comments.show'); // View single comment
    // Route::get('comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit'); // Edit form
    Route::put('comments/{comment}', [CommentController::class, 'update'])->name('comments.update');  // Update existing comment
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy'); // Delete
    Route::get('/studentadmits/export-pdf', [$controller_path_admin . '\StudentadmitController', 'exportPdf'])->name('studentadmits.exportPdf');
    Route::get('/admin/studentadmits/{id}/pdf', [$controller_path_admin . '\StudentadmitController', 'exportSinglePdf'])->name('studentadmits.singlePdf');

    Route::get('/batch/djfds/{batch}', [$controller_path . '\AdminController', 'show_batch'])->name('admin.batch.show');
    Route::get('/dashboard', [$controller_path . '\AdminController', 'index'])->name('admin.dashboard');

    // Reviews management
    Route::get('/reviews', [$controller_path . '\AdminController', 'Reviewindex'])->name('admin.reviews.index');
    Route::patch('/reviews/{review}/approve', [$controller_path . '\AdminController', 'approve'])->name('admin.reviews.approve');
    Route::patch('/reviews/{review}/reject', [$controller_path . '\AdminController', 'reject'])->name('admin.reviews.reject');



    // Student Admits
    Route::get('studentadmits_pages', [$controller_path . '\Admin\StudentadmitController', 'index'])->name('studentadmits.index');
    Route::get('studentadmits/create', [$controller_path . '\Admin\StudentadmitController', 'create'])->name('studentadmits.create');
    Route::get('studentadmits/{studentadmit}/edit', [$controller_path . '\Admin\StudentadmitController', 'edit'])->name('studentadmits.edit');
    Route::put('studentadmits/{studentadmit}', [$controller_path . '\Admin\StudentadmitController', 'update'])->name('studentadmits.update');
    Route::delete('studentadmits/{studentadmit}', [$controller_path . '\Admin\StudentadmitController', 'destroy'])->name('studentadmits.destroy');


    // Offers
    Route::get('offers', [$controller_path . '\Admin\OfferController', 'index'])->name('offers.index');
    Route::post('offers', [$controller_path . '\Admin\OfferController', 'store'])->name('offers.store');
    Route::get('offers/{offer}/edit', [$controller_path . '\Admin\OfferController', 'edit'])->name('offers.edit');
    Route::put('offers/{offer}', [$controller_path . '\Admin\OfferController', 'update'])->name('offers.update');
    Route::delete('offers/{offer}', [$controller_path . '\Admin\OfferController', 'destroy'])->name('offers.destroy');


    // Route::resource('notices', controller: $controller_path_admin . '\NoticeController');
    // Volunteers / Members
    Route::get('members_pages', $controller_path_admin . '\MemberController@index')->name('members.index');
    Route::get('members/create', $controller_path_admin . '\MemberController@create')->name('members.create');
    Route::post('members', $controller_path_admin . '\MemberController@store')->name('members.store');
    Route::get('members/{member}/edit', $controller_path_admin . '\MemberController@edit')->name('members.edit');
    Route::put('members/{member}', $controller_path_admin . '\MemberController@update')->name('members.update');
    Route::delete('members/{member}', $controller_path_admin . '\MemberController@destroy')->name('members.destroy');

    // batches

    Route::get('batches_pages', [$controller_path_admin . '\BatchController', 'index'])->name('batches.index');
    Route::post('batches', [$controller_path_admin . '\BatchController', 'store'])->name('batches.store');
    Route::get('batches/{batch}/edit', [$controller_path_admin . '\BatchController', 'edit'])->name('batches.edit');
    Route::put('batches/{batch}', [$controller_path_admin . '\BatchController', 'update'])->name('batches.update');
    Route::delete('batches/{batch}', [$controller_path_admin . '\BatchController', 'destroy'])->name('batches.destroy');

    // Categories
    Route::get('categories_pages', [$controller_path . '\Admin\CategoryController', 'index'])->name('category.index');
    Route::post('categories', [$controller_path . '\Admin\CategoryController', 'store'])->name('category.store');
    Route::get('categories/{category}/edit', [$controller_path . '\Admin\CategoryController', 'edit'])->name('category.edit');
    Route::put('categories/{category}', [$controller_path . '\Admin\CategoryController', 'update'])->name('category.update');
    Route::delete('categories/{category}', [$controller_path . '\Admin\CategoryController', 'destroy'])->name('category.destroy');
    // Student Admits
    // Route::get('/admin/get-batches-by-course/{course}', [App\Http\Controllers\Admin\StudentadmitController::class, 'getBatchesByCourseFilter'])->name('admin.getBatchesByCourseFilter');

    Route::get('/admin/get-batches-by-course/{course}', [App\Http\Controllers\Admin\StudentadmitController::class, 'getBatchesByCourse']);



    // Student Admits & Receipts
    Route::get('/studentadmits/export-pdf', [$controller_path_admin . '\StudentadmitController', 'exportPdf'])->name('studentadmits.exportPdf');
    Route::get('/admin/studentadmits/{id}/pdf', [$controller_path_admin . '\StudentadmitController', 'exportSinglePdf'])->name('studentadmits.singlePdf');
    // Payments
    Route::get('/students/{student}/receipt/{year}', [$controller_path_admin . '\PaymentController', 'yearlyReceipt'])->name('students.yearly_receipt');
    Route::get('/students/{student}/payments', [$controller_path_admin . '\PaymentController', 'index'])->name('payments.index');
    Route::get('/students/{student}/payments/create', [$controller_path_admin . '\PaymentController', 'create'])->name('payments.create');
    Route::post('/students/{student}/payments', [$controller_path_admin . '\PaymentController', 'store'])->name('payments.store');
    Route::get('/students/{student}/payments/{payment}/receipt', [$controller_path_admin . '\PaymentController', 'receipt'])->name('payments.receipt');


    // Courses
    Route::get('courses_pages', [$controller_path . '\Admin\CourseController', 'index'])->name('courses.index');
    Route::get('courses/create', [$controller_path . '\Admin\CourseController', 'create'])->name('courses.create');
    Route::post('courses', [$controller_path . '\Admin\CourseController', 'store'])->name('courses.store');
    Route::get('courses/{course}/edit', [$controller_path . '\Admin\CourseController', 'edit'])->name('courses.edit');
    Route::put('courses/{course}', [$controller_path . '\Admin\CourseController', 'update'])->name('courses.update');
    Route::delete('courses/{course}', [$controller_path . '\Admin\CourseController', 'destroy'])->name('courses.destroy');
    // Gallery
    Route::get('gallery_pages', [$controller_path . '\Admin\GalleryController', 'index'])->name('gallery.index');
    Route::post('gallery', [$controller_path . '\Admin\GalleryController', 'store'])->name('gallery.store');
    Route::put('gallery/{gallery}', [$controller_path . '\Admin\GalleryController', 'update'])->name('gallery.update');
    Route::delete('gallery/{gallery}', [$controller_path . '\Admin\GalleryController', 'destroy'])->name('gallery.destroy');


    // Student Reviews
    Route::get('studentreviews_pages', [$controller_path . '\Admin\StudentreviewController', 'index'])->name('studentreviews.index');
    // Public user review form



    Route::get('studentreviews/{studentreview}/edit', [$controller_path . '\Admin\StudentreviewController', 'edit'])->name('studentreviews.edit');
    Route::put('studentreviews/{studentreview}', [$controller_path . '\Admin\StudentreviewController', 'update'])->name('studentreviews.update');
    Route::delete('studentreviews/{studentreview}', [$controller_path . '\Admin\StudentreviewController', 'destroy'])->name('studentreviews.destroy');
    // routes relation with course with batch
    Route::get('/admin/get-batches-by-course/{course}', [App\Http\Controllers\Admin\StudentreviewController::class, 'getBatchesByCourse']);

    // 


    // online exam 

    Route::get('/exam-attempts', [OfflineExamController::class, 'indexAttempts'])->name('admin.exam.attempts');
    Route::post('/exam-attempt/{id}/update-status', [OfflineExamController::class, 'updateStatus'])
        ->name('admin.exam.attempt.update-status');
    Route::delete('/exam-attempt/{id}/delete', [OfflineExamController::class, 'destroyAttempts'])
        ->name('admin.exam.attempt.delete');
});





Route::get('/review/hea/', [$controller_path . '\Admin\StudentreviewController', 'createPublic'])
    ->name('studentreviews.public.create');
Route::post('studentreviews', [$controller_path . '\Admin\StudentreviewController', 'store'])->name('studentreviews.store');
