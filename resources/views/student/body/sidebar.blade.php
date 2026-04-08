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
                <span class="material-symbols-outlined text-white !text-lg"
                    style="font-variation-settings: 'FILL' 1;">school</span>
            </div>
            <div>
                <h1 class="text-base font-bold text-[#17345b] dark:text-blue-300 font-headline leading-tight">ISMS Student</h1>
                <p class="text-[10px] text-slate-500 font-medium uppercase tracking-tight">Student Portal</p>
            </div>
        </div>
        <!-- Mobile Close Button -->
        <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-lg bg-slate-200/50 flex items-center justify-center text-slate-500 hover:text-error transition-colors">
            <span class="material-symbols-outlined !text-xl">close</span>
        </button>
    </div>

    <nav class="flex-1 space-y-1 pb-4">

        <!-- Dashboard -->
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.dashboard' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.dashboard') }}">
            <span class="material-symbols-outlined !text-xl">dashboard_customize</span>
            <span>Dashboard</span>
        </a>

        <!-- Academic Info (Routine, Calendar) -->
        <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Academic</div>
        
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.class.routine' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.class.routine') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'student.class.routine' ? 'text-primary' : ''">event_note</span>
            <span>Class Routine</span>
        </a>

        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.academic.calendar' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.academic.calendar') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'student.academic.calendar' ? 'text-primary' : ''">calendar_month</span>
            <span>Academic Calendar</span>
        </a>

        <!-- Performance -->
        <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Performance</div>

        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.exam.results' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.exam.results') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'student.exam.results' ? 'text-primary' : ''">grading</span>
            <span>Exam Results</span>
        </a>

        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.attendance.report' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.attendance.report') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'student.attendance.report' ? 'text-primary' : ''">fact_check</span>
            <span>Attendance</span>
        </a>

        <!-- Finance -->
        <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Finance</div>

        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.fees.view' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.fees.view') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'student.fees.view' ? 'text-primary' : ''">payments</span>
            <span>Fees & Payments</span>
        </a>

        <!-- Settings -->
        <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">User</div>

        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'student.profile.view' || $route == 'student.profile.edit' ? 'text-[#17345b] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('student.profile.view') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'student.profile.view' || $route == 'student.profile.edit' ? 'text-primary' : ''">settings</span>
            <span>Profile Settings</span>
        </a>

    </nav>

    <!-- Support/Footer -->
    <div class="mt-auto pt-4 px-2">
        <div class="bg-primary/5 rounded-xl p-3 border border-primary/10 text-center">
            <p class="text-[9px] font-bold text-primary uppercase tracking-wide mb-1">Student Support</p>
            <p class="text-[10px] text-slate-500 mb-2 leading-tight">Got questions about your studies?</p>
            <a href="#"
                class="block text-center py-1.5 bg-primary text-white text-[10px] font-black uppercase rounded-lg hover:bg-[#0F4C81] transition-colors">Contact Helpdesk</a>
        </div>
    </div>

</aside>
