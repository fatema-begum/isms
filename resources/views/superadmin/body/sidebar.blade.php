@php
    $route = Route::current()->getName();
@endphp

<!-- Mobile Overlay -->
<div x-show="sidebarOpen" 
     @click="sidebarOpen = false" 
     x-transition:enter="transition opacity-0 duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition opacity-100 duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="lg:hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[50]" x-cloak></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="h-screen w-56 fixed left-0 top-0 bg-slate-50 dark:bg-slate-900 flex flex-col py-5 px-3 z-[60] overflow-y-auto no-scrollbar border-r border-slate-200 transition-transform duration-300 ease-in-out">
    
    <div class="mb-8 px-2 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-primary-container rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-on-primary !text-lg" style="font-variation-settings: 'FILL' 1;">school</span>
            </div>
            <div>
                <h1 class="text-base font-bold text-[#0F4C81] dark:text-blue-300 font-headline leading-tight">ISMS Admin</h1>
                <p class="text-[10px] text-slate-500 font-medium uppercase tracking-tight">Super User</p>
            </div>
        </div>
        <!-- Mobile Close Button -->
        <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-lg bg-slate-200/50 flex items-center justify-center text-slate-500 hover:text-error transition-colors">
            <span class="material-symbols-outlined !text-xl">close</span>
        </button>
    </div>
<nav class="flex-1 space-y-1 pb-4">

<!-- Dashboard -->
<a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'superadmin.dashboard' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}" href="{{ route('superadmin.dashboard') }}">
<span class="material-symbols-outlined !text-xl" data-icon="dashboard">dashboard</span>
<span>Dashboard</span>
</a>

<!-- Students -->
<div x-data="{ open: {{ in_array($route, ['superadmin.all.student', 'superadmin.student.admission']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">group</span>
            <span class="font-body">Students</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.all.student') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.all.student' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">All Students</a>
        <a href="{{ route('superadmin.student.admission') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.student.admission' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Student Admission</a>
    </div>
</div>

<!-- Class Routine -->
<a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'superadmin.class.routine' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}" href="{{ route('superadmin.class.routine') }}">
<span class="material-symbols-outlined !text-xl" data-icon="event_note">event_note</span>
<span>Class Routine</span>
</a>

<!-- Human Resources -->
<div x-data="{ open: {{ in_array($route, ['superadmin.all.employee', 'superadmin.employee.add']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">badge</span>
            <span class="font-body">Human Resources</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.all.employee') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.all.employee' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">All Employee</a>
        <a href="{{ route('superadmin.employee.add') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.employee.add' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Add Employee</a>
    </div>
</div>

<!-- HR Settings -->
<div x-data="{ open: {{ in_array($route, ['superadmin.hr.departments', 'superadmin.hr.designations']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">corporate_fare</span>
            <span class="font-body">HR Settings</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.hr.departments') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.hr.departments' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Departments</a>
        <a href="{{ route('superadmin.hr.designations') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.hr.designations' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Designations</a>
    </div>
</div>

<!-- Academic Settings -->
<div x-data="{ open: {{ in_array($route, ['superadmin.academic.class', 'superadmin.academic.section', 'superadmin.academic.subject']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">settings_account_box</span>
            <span class="font-body">Academic Settings</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.academic.class') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.academic.class' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Class</a>
        <a href="{{ route('superadmin.academic.section') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.academic.section' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Section</a>
        <a href="{{ route('superadmin.academic.subject') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.academic.subject' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Subject</a>
    </div>
</div>

<!-- Academic Session -->
<a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'superadmin.academic.sessions' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}" href="{{ route('superadmin.academic.sessions') }}">
<span class="material-symbols-outlined !text-xl" data-icon="date_range">date_range</span>
<span>Academic Session</span>
</a>

<!-- Attendance -->
<div x-data="{ open: {{ in_array($route, ['superadmin.manage.attendance', 'superadmin.monthly.attendance.report']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">fact_check</span>
            <span class="font-body">Attendance</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.manage.attendance') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.manage.attendance' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Daily Attendance</a>
        <a href="{{ route('superadmin.monthly.attendance.report') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.monthly.attendance.report' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Attendance Report</a>
    </div>
</div>

<!-- Exam Settings -->
<div x-data="{ open: {{ in_array($route, ['superadmin.exam.settings', 'superadmin.exam.marks.distribution.settings', 'superadmin.exam.grading']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">quiz</span>
            <span class="font-body">Exam Settings</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.exam.settings') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.exam.settings' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Exam</a>
        <a href="{{ route('superadmin.exam.marks.distribution.settings') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.exam.marks.distribution.settings' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Marks Distribution</a>
        <a href="{{ route('superadmin.exam.grading') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.exam.grading' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Grading System</a>
    </div>
</div>

<!-- Exam Marks -->
<div x-data="{ open: {{ in_array($route, ['superadmin.add.exam.marks']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">grading</span>
            <span class="font-body">Exam Marks</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.add.exam.marks') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.add.exam.marks' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Add Exam Marks</a>
    </div>
</div>

<!-- Report -->
<div x-data="{ open: {{ in_array($route, ['superadmin.exam.reportcard', 'superadmin.get.students.and.exam.reportcard', 'superadmin.exam.tabulation', 'superadmin.get.exam.tabulation']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">insert_chart</span>
            <span class="font-body">Report</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.exam.reportcard') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ in_array($route, ['superadmin.exam.reportcard', 'superadmin.get.students.and.exam.reportcard']) ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Exam Report</a>
        <a href="{{ route('superadmin.exam.tabulation') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ in_array($route, ['superadmin.exam.tabulation', 'superadmin.get.exam.tabulation']) ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Exam Tabulation</a>
    </div>
</div>

<!-- Academic Calendar -->
<div x-data="{ open: {{ in_array($route, ['superadmin.all.holiday', 'superadmin.add.holiday', 'superadmin.edit.holiday']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">calendar_month</span>
            <span class="font-body">Academic Calendar</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.all.holiday') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.all.holiday' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">All Holiday</a>
        <a href="{{ route('superadmin.add.holiday') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.add.holiday' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Add Holiday</a>
    </div>
</div>

<!-- Fees -->
<div x-data="{ open: {{ in_array($route, ['superadmin.view.fee.category', 'superadmin.add.fee.category', 'superadmin.view.fee.amount', 'superadmin.add.fee.amount', 'superadmin.manage.fees', 'superadmin.fees.report']) ? 'true' : 'false' }} }">
    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined !text-xl">payments</span>
            <span class="font-body">Fees Management</span>
        </div>
        <span class="material-symbols-outlined !text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>
    <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
        <a href="{{ route('superadmin.view.fee.category') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.view.fee.category' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Fee Categories</a>
        <a href="{{ route('superadmin.view.fee.amount') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.view.fee.amount' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Set Fee Amounts</a>
        <a href="{{ route('superadmin.manage.fees') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.manage.fees' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Fees Collection</a>
        <a href="{{ route('superadmin.fees.report') }}" class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'superadmin.fees.report' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }}">Fees Report</a>
    </div>
</div>

<!-- Settings -->
<a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'superadmin.manage.settings' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}" href="{{ route('superadmin.manage.settings') }}">
    <span class="material-symbols-outlined !text-xl" data-icon="settings">settings</span>
    <span>Settings</span>
</a>

</nav>
</aside>