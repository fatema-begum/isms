<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcadamicSessionController;
use App\Http\Controllers\AcademicSettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\HrSettingsController;
use App\Http\Controllers\HumanResourceController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamMarksController;
use App\Http\Controllers\StudentFeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'superadmin') {
            return redirect('/superadmin/dashboard');
        } elseif (auth()->user()->role === 'teacher') {
            return redirect('/teacher/dashboard');
        } else {
            return redirect('/student/dashboard');
        }
    }
    return view('auth.login');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/get-sections/{class_id}', [AcademicSettingsController::class, 'getSections']);
Route::get('/get-subjects/{class_id}', [AcademicSettingsController::class, 'getSubjects']);

Route::middleware(['auth', 'superadmin'])->group(function () {
    Route::get('/superadmin/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('superadmin.dashboard');

    Route::get('superadmin/acadamic/sessions', [AcadamicSessionController::class, 'AcademicSession'])->name('superadmin.academic.sessions');
    Route::post('superadmin/acadamic/sessions', [AcadamicSessionController::class, 'AcademicSessionStore'])->name('superadmin.academic.session.store');
    Route::get('superadmin/acadamic/sessions/edit/{id}', [AcadamicSessionController::class, 'AcademicSessionEdit'])->name('superadmin.academic.session.edit');
    Route::put('superadmin/acadamic/sessions/{id}', [AcadamicSessionController::class, 'AcademicSessionUpdate'])->name('superadmin.academic.session.update');
    Route::delete('superadmin/acadamic/sessions/{id}', [AcadamicSessionController::class, 'AcademicSessionDestroy'])->name('superadmin.academic.session.destroy');

    Route::get('superadmin/acadamic/class', [AcademicSettingsController::class, 'AcademicClass'])->name('superadmin.academic.class');
    Route::post('superadmin/acadamic/class', [AcademicSettingsController::class, 'AcademicClassStore'])->name('superadmin.academic.class.store');
    Route::get('superadmin/acadamic/class/edit/{id}', [AcademicSettingsController::class, 'AcademicClassEdit'])->name('superadmin.academic.class.edit');
    Route::put('superadmin/acadamic/class/{id}', [AcademicSettingsController::class, 'AcademicClassUpdate'])->name('superadmin.academic.class.update');
    Route::delete('superadmin/acadamic/class/{id}', [AcademicSettingsController::class, 'AcademicClassDestroy'])->name('superadmin.academic.class.destroy');

    Route::get('superadmin/acadamic/section', [AcademicSettingsController::class, 'AcademicSection'])->name('superadmin.academic.section');
    Route::post('superadmin/acadamic/section', [AcademicSettingsController::class, 'AcademicSectionStore'])->name('superadmin.academic.section.store');
    Route::get('superadmin/acadamic/section/edit/{id}', [AcademicSettingsController::class, 'AcademicSectionEdit'])->name('superadmin.academic.section.edit');
    Route::put('superadmin/acadamic/section/{id}', [AcademicSettingsController::class, 'AcademicSectionUpdate'])->name('superadmin.academic.section.update');
    Route::delete('superadmin/acadamic/section/{id}', [AcademicSettingsController::class, 'AcademicSectionDestroy'])->name('superadmin.academic.section.destroy');

    Route::get('superadmin/acadamic/subject', [AcademicSettingsController::class, 'AcademicSubject'])->name('superadmin.academic.subject');
    Route::post('superadmin/acadamic/subject', [AcademicSettingsController::class, 'AcademicSubjectStore'])->name('superadmin.academic.subject.store');
    Route::get('superadmin/acadamic/subject/edit/{id}', [AcademicSettingsController::class, 'AcademicSubjectEdit'])->name('superadmin.academic.subject.edit');
    Route::put('superadmin/acadamic/subject/{id}', [AcademicSettingsController::class, 'AcademicSubjectUpdate'])->name('superadmin.academic.subject.update');
    Route::delete('superadmin/acadamic/subject/{id}', [AcademicSettingsController::class, 'AcademicSubjectDestroy'])->name('superadmin.academic.subject.destroy');

    Route::get('superadmin/student/admission', [StudentController::class, 'StudentAdmission'])->name('superadmin.student.admission');
    Route::get('superadmin/all/student', [StudentController::class, 'AllStudent'])->name('superadmin.all.student');
    Route::post('superadmin/student/search', [StudentController::class, 'AllStudent'])->name('superadmin.student.search');
    Route::post('superadmin/student/store', [StudentController::class, 'StudentStore'])->name('superadmin.student.store');
    Route::get('superadmin/student/edit/{id}', [StudentController::class, 'StudentEdit'])->name('superadmin.student.edit');
    Route::put('superadmin/student/update/{id}', [StudentController::class, 'StudentUpdate'])->name('superadmin.student.update');
    Route::delete('superadmin/student/destroy/{id}', [StudentController::class, 'StudentDestroy'])->name('superadmin.student.destroy');
    Route::get('superadmin/student/view/{id}', [StudentController::class, 'StudentView'])->name('superadmin.student.view');

    // HR Departments
    Route::get('superadmin/hr/departments', [HrSettingsController::class, 'Departments'])->name('superadmin.hr.departments');
    Route::post('superadmin/hr/departments', [HrSettingsController::class, 'DepartmentsStore'])->name('superadmin.hr.departments.store');
    Route::get('superadmin/hr/departments/edit/{id}', [HrSettingsController::class, 'DepartmentsEdit'])->name('superadmin.hr.departments.edit');
    Route::put('superadmin/hr/departments/{id}', [HrSettingsController::class, 'DepartmentsUpdate'])->name('superadmin.hr.departments.update');
    Route::delete('superadmin/hr/departments/{id}', [HrSettingsController::class, 'DepartmentsDestroy'])->name('superadmin.hr.departments.destroy');
    
    // HR Designations
    Route::get('superadmin/hr/designations', [HrSettingsController::class, 'Designations'])->name('superadmin.hr.designations');
    Route::post('superadmin/hr/designations', [HrSettingsController::class, 'DesignationsStore'])->name('superadmin.hr.designations.store');
    Route::get('superadmin/hr/designations/edit/{id}', [HrSettingsController::class, 'DesignationsEdit'])->name('superadmin.hr.designations.edit');
    Route::put('superadmin/hr/designations/{id}', [HrSettingsController::class, 'DesignationsUpdate'])->name('superadmin.hr.designations.update');
    Route::delete('superadmin/hr/designations/{id}', [HrSettingsController::class, 'DesignationsDestroy'])->name('superadmin.hr.designations.destroy');
    
    // Human Resource Managemen
    Route::get('superadmin/employee/add', [HumanResourceController::class, 'EmployeeAdd'])->name('superadmin.employee.add');
    Route::get('superadmin/all/employee', [HumanResourceController::class, 'AllEmployee'])->name('superadmin.all.employee');
    Route::post('superadmin/employee/search', [HumanResourceController::class, 'AllEmployee'])->name('superadmin.employee.search');
    Route::post('superadmin/employee/store', [HumanResourceController::class, 'EmployeeStore'])->name('superadmin.employee.store');
    Route::get('superadmin/employee/edit/{id}', [HumanResourceController::class, 'EmployeeEdit'])->name('superadmin.employee.edit');
    Route::put('superadmin/employee/update/{id}', [HumanResourceController::class, 'EmployeeUpdate'])->name('superadmin.employee.update');
    Route::delete('superadmin/employee/destroy/{id}', [HumanResourceController::class, 'EmployeeDestroy'])->name('superadmin.employee.destroy');
    Route::get('superadmin/employee/view/{id}', [HumanResourceController::class, 'EmployeeView'])->name('superadmin.employee.view');

    // Class Routine
    Route::get('superadmin/class/routine', [AcademicSettingsController::class, 'ClassRoutine'])->name('superadmin.class.routine');
    Route::get('superadmin/add/class/routine', [AcademicSettingsController::class, 'AddClassRoutine'])->name('superadmin.add.class.routine');
    Route::post('superadmin/class/routine/store', [AcademicSettingsController::class, 'StoreClassRoutine'])->name('superadmin.class.routine.store');
    Route::get('superadmin/class/routine/edit/{id}', [AcademicSettingsController::class, 'EditClassRoutine'])->name('superadmin.class.routine.edit');
    Route::put('superadmin/class/routine/update/{id}', [AcademicSettingsController::class, 'UpdateClassRoutine'])->name('superadmin.class.routine.update');
    Route::get('superadmin/get/class/routine', [AcademicSettingsController::class, 'GetClassRoutine'])->name('superadmin.get.class.routine');
    Route::delete('superadmin/class/routine/delete/{id}', [AcademicSettingsController::class, 'DeleteClassRoutine'])->name('superadmin.class.routine.delete');

    //Exam Routes
    Route::get('/superadmin/exam/settings', [ExamController::class, 'ExamView'])->name('superadmin.exam.settings');
    Route::post('/superadmin/store/exam/settings', [ExamController::class, 'ExamStore'])->name('superadmin.store.exam.settings');
    Route::get('/superadmin/edit/exam/settings/{id}', [ExamController::class, 'ExamEdit'])->name('superadmin.edit.exam.settings');
    Route::put('/superadmin/update/exam/settings/{id}', [ExamController::class, 'UpdateExam'])->name('superadmin.update.exam.settings');
    Route::delete('/superadmin/delete/exam/settings/{id}', [ExamController::class, 'DeleteExam'])->name('superadmin.delete.exam.settings');
    
    //Exam Marks Distribution Routes
    Route::get('/superadmin/exam/marks/distribution/settings', [ExamController::class, 'ExamMarksDistributionView'])->name('superadmin.exam.marks.distribution.settings');
    Route::post('/superadmin/store/exam/marks/distribution/settings', [ExamController::class, 'ExamMarksDistributionStore'])->name('superadmin.store.exam.marks.distribution.settings');
    Route::get('/superadmin/edit/exam/marks/distribution/settings/{id}', [ExamController::class, 'ExamMarksDistributionEdit'])->name('superadmin.edit.exam.marks.distribution.settings');
    Route::put('/superadmin/update/exam/marks/distribution/settings/{id}', [ExamController::class, 'UpdateExamMarksDistribution'])->name('superadmin.update.exam.marks.distribution.settings');
    Route::delete('/superadmin/delete/exam/marks/distribution/settings/{id}', [ExamController::class, 'DeleteExamMarksDistribution'])->name('superadmin.delete.exam.marks.distribution.settings');
    
    //Exam Grading
    Route::get('/superadmin/exam/grading', [ExamController::class, 'ExamGradingView'])->name('superadmin.exam.grading');
    Route::post('/superadmin/store/exam/grading', [ExamController::class, 'ExamGradingStore'])->name('superadmin.store.exam.grading');
    Route::get('/superadmin/edit/exam/grading/{id}', [ExamController::class, 'ExamGradingEdit'])->name('superadmin.edit.exam.grading');
    Route::put('/superadmin/update/exam/grading/{id}', [ExamController::class, 'UpdateExamGrading'])->name('superadmin.update.exam.grading');
    Route::delete('/superadmin/delete/exam/grading/{id}', [ExamController::class, 'DeleteExamGrading'])->name('superadmin.delete.exam.grading');
    
    //Exam Marks
    Route::get('/superadmin/add/exam/marks', [ExamMarksController::class, 'AddExamMarks'])->name('superadmin.add.exam.marks');
    Route::post('/superadmin/get/students/for/add/exam/marks', [ExamMarksController::class, 'getStudentsForAddExamMarks'])->name('superadmin.get.students.for.add.exam.marks');
    Route::post('/superadmin/store/exam/marks', [ExamMarksController::class, 'StoreExamMarks'])->name('superadmin.store.exam.marks');
    
    //Exam Report Card
    Route::get('/superadmin/exam/reportcard', [ExamMarksController::class, 'ExamReport'])->name('superadmin.exam.reportcard');
    Route::post('/superadmin/get/students/and/exam/reportcard', [ExamMarksController::class, 'getExamReportCard'])->name('superadmin.get.students.and.exam.reportcard');

    //Exam Tabulation
    Route::get('/superadmin/exam/tabulation', [ExamMarksController::class, 'ExamTabulation'])->name('superadmin.exam.tabulation');
    Route::post('/superadmin/get/exam/tabulation', [ExamMarksController::class, 'getExamTabulation'])->name('superadmin.get.exam.tabulation');

    //Academic Calendar
    Route::get('/superadmin/academic/calendar/all/holiday', [\App\Http\Controllers\AcademicCalendarController::class, 'AllHoliday'])->name('superadmin.all.holiday');
    Route::get('/superadmin/academic/calendar/add/holiday', [\App\Http\Controllers\AcademicCalendarController::class, 'AddHoliday'])->name('superadmin.add.holiday');
    Route::post('/superadmin/academic/calendar/store/holiday', [\App\Http\Controllers\AcademicCalendarController::class, 'StoreHoliday'])->name('superadmin.store.holiday');
    Route::get('/superadmin/academic/calendar/edit/holiday/{id}', [\App\Http\Controllers\AcademicCalendarController::class, 'EditHoliday'])->name('superadmin.edit.holiday');
    Route::post('/superadmin/academic/calendar/update/holiday/{id}', [\App\Http\Controllers\AcademicCalendarController::class, 'UpdateHoliday'])->name('superadmin.update.holiday');
    Route::delete('/superadmin/academic/calendar/delete/holiday/{id}', [\App\Http\Controllers\AcademicCalendarController::class, 'DestroyHoliday'])->name('superadmin.delete.holiday');

    // Site Settings
    Route::get('/superadmin/manage/settings', [\App\Http\Controllers\SiteSettingController::class, 'ManageSettings'])->name('superadmin.manage.settings');
    Route::post('/superadmin/update/settings', [\App\Http\Controllers\SiteSettingController::class, 'UpdateSettings'])->name('superadmin.update.settings');
    Route::post('/superadmin/update/admin/profile', [\App\Http\Controllers\SiteSettingController::class, 'UpdateAdminProfile'])->name('superadmin.update.admin.profile');

    // Student Attendance
    Route::match(['get', 'post'], '/superadmin/manage/attendance', [\App\Http\Controllers\StudentAttendanceController::class, 'ManageAttendance'])->name('superadmin.manage.attendance');
    Route::post('/superadmin/store/attendance', [\App\Http\Controllers\StudentAttendanceController::class, 'StoreAttendance'])->name('superadmin.store.attendance');
    Route::match(['get', 'post'], '/superadmin/monthly/attendance/report', [\App\Http\Controllers\StudentAttendanceController::class, 'MonthlyReport'])->name('superadmin.monthly.attendance.report');

    // Student Fees
    Route::get('/superadmin/fee/category/view', [StudentFeeController::class, 'ViewFeeCategory'])->name('superadmin.view.fee.category');
    Route::get('/superadmin/fee/category/add', [StudentFeeController::class, 'AddFeeCategory'])->name('superadmin.add.fee.category');
    Route::post('/superadmin/fee/category/store', [StudentFeeController::class, 'StoreFeeCategory'])->name('superadmin.store.fee.category');
    
    Route::get('/superadmin/fee/amount/view', [StudentFeeController::class, 'ViewFeeAmount'])->name('superadmin.view.fee.amount');
    Route::get('/superadmin/fee/amount/add', [StudentFeeController::class, 'AddFeeAmount'])->name('superadmin.add.fee.amount');
    Route::post('/superadmin/fee/amount/store', [StudentFeeController::class, 'StoreFeeAmount'])->name('superadmin.store.fee.amount');

    Route::match(['get', 'post'], '/superadmin/manage/fees', [StudentFeeController::class, 'ManageFees'])->name('superadmin.manage.fees');
    Route::post('/superadmin/store/student/fee', [StudentFeeController::class, 'StoreStudentFee'])->name('superadmin.store.student.fee');
    Route::match(['get', 'post'], '/superadmin/fees/report', [StudentFeeController::class, 'FeeReport'])->name('superadmin.fees.report');

    // AI ChatBot
    Route::post('/superadmin/chatbot/ask', [\App\Http\Controllers\ChatBotController::class, 'HandleAsk'])->name('superadmin.chatbot.ask');

});

Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/teacher/dashboard', [\App\Http\Controllers\AdminController::class, 'TeacherDashboard'])->name('teacher.dashboard');

    // Teacher Class Routine
    Route::get('/teacher/class/routine', [App\Http\Controllers\AcademicSettingsController::class, 'MyClassRoutine'])->name('teacher.class.routine');

    Route::get('teacher/all/student', [StudentController::class, 'MyTeacherStudents'])->name('teacher.all.student');
    Route::get('teacher/student/profile/{id}', [StudentController::class, 'TeacherStudentProfile'])->name('teacher.student.profile');

    // Teacher Exam Marks
    Route::get('/teacher/add/exam/marks', [ExamMarksController::class, 'AddExamMarksUU'])->name('teacher.add.exam.marks');
    Route::post('/teacher/get/students/for/add/exam/marks', [ExamMarksController::class, 'getStudentsForAddExamMarks'])->name('teacher.get.students.for.add.exam.marks');
    Route::post('/teacher/store/exam/marks', [ExamMarksController::class, 'StoreExamMarks'])->name('teacher.store.exam.marks');

    // Teacher Exam Reports
    Route::get('/teacher/exam/reportcard', [ExamMarksController::class, 'TeacherExamReport'])->name('teacher.exam.reportcard');
    Route::post('/teacher/get/exam/reportcard', [ExamMarksController::class, 'getTeacherExamReportCard'])->name('teacher.get.exam.reportcard');

    // Teacher Attendance
    Route::match(['get', 'post'], '/teacher/manage/attendance', [App\Http\Controllers\StudentAttendanceController::class, 'TeacherManageAttendance'])->name('teacher.manage.attendance');
    Route::post('/teacher/store/attendance', [App\Http\Controllers\StudentAttendanceController::class, 'TeacherStoreAttendance'])->name('teacher.store.attendance');
    Route::match(['get', 'post'], '/teacher/monthly/attendance/report', [App\Http\Controllers\StudentAttendanceController::class, 'TeacherMonthlyReport'])->name('teacher.monthly.attendance.report');
    // Teacher Academic Calendar
    Route::get('/teacher/academic/calendar', [App\Http\Controllers\AcademicCalendarController::class, 'TeacherCalendar'])->name('teacher.academic.calendar');

    // Teacher Profile Settings
    Route::get('/teacher/profile/settings', function() {
        $user = request()->user();
        $teacher = \App\Models\Employee::where('emp_user_id', $user->id)->first();
        return view('teacher.profile.settings', compact('user', 'teacher'));
    })->name('teacher.profile.settings');

    // AI ChatBot
    Route::post('/teacher/chatbot/ask', [\App\Http\Controllers\ChatBotController::class, 'HandleAsk'])->name('teacher.chatbot.ask');

});


Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/dashboard', [\App\Http\Controllers\AdminController::class, 'StudentDashboard'])->name('student.dashboard');
    Route::get('/student/class/routine', [App\Http\Controllers\AcademicSettingsController::class, 'StudentClassRoutine'])->name('student.class.routine');
    Route::get('/student/academic/calendar', [App\Http\Controllers\AcademicCalendarController::class, 'StudentCalendar'])->name('student.academic.calendar');
    Route::get('/student/exam/results', [App\Http\Controllers\ExamMarksController::class, 'StudentExamResults'])->name('student.exam.results');
    Route::post('/student/exam/report-card', [App\Http\Controllers\ExamMarksController::class, 'StudentReportCard'])->name('student.report.card.post');
    Route::get('/student/attendance/report', [App\Http\Controllers\StudentAttendanceController::class, 'StudentAttendanceReport'])->name('student.attendance.report');
    Route::get('/student/fees/view', [App\Http\Controllers\StudentFeeController::class, 'StudentFees'])->name('student.fees.view');
    Route::get('/student/profile/view', [App\Http\Controllers\StudentController::class, 'StudentProfile'])->name('student.profile.view');
    Route::get('/student/profile/edit', [App\Http\Controllers\StudentController::class, 'StudentProfileEdit'])->name('student.profile.edit');
    Route::post('/student/profile/update', [App\Http\Controllers\StudentController::class, 'StudentProfileUpdate'])->name('student.profile.update');
    Route::post('/student/password/update', [App\Http\Controllers\StudentController::class, 'StudentPasswordUpdate'])->name('student.password.update');
    // AI ChatBot
    Route::post('/student/chatbot/ask', [\App\Http\Controllers\ChatBotController::class, 'HandleAsk'])->name('student.chatbot.ask');

});

