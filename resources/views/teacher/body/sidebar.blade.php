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
            <div class="w-8 h-8 bg-secondary-container rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-on-secondary-container !text-lg"
                    style="font-variation-settings: 'FILL' 1;">history_edu</span>
            </div>
            <div>
                <h1 class="text-base font-bold text-[#0F4C81] dark:text-blue-300 font-headline leading-tight">ISMS Faculty</h1>
                <p class="text-[10px] text-slate-500 font-medium uppercase tracking-tight">Teacher Portal</p>
            </div>
        </div>
        <!-- Mobile Close Button -->
        <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-lg bg-slate-200/50 flex items-center justify-center text-slate-500 hover:text-error transition-colors">
            <span class="material-symbols-outlined !text-xl">close</span>
        </button>
    </div>

    <nav class="flex-1 space-y-1 pb-4">

        <!-- Dashboard -->
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'teacher.dashboard' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('teacher.dashboard') }}">
            <span class="material-symbols-outlined !text-xl">dashboard_customize</span>
            <span>Dashboard</span>
        </a>

        <!-- Students -->
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'teacher.all.student' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('teacher.all.student') }}">
            <span class="material-symbols-outlined !text-xl">group</span>
            <span>My Students</span>
        </a>

        <!-- Class Routine -->
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'teacher.class.routine' ? 'text-[#0F4C81] dark:text-blue-300 font-semibold bg-slate-200/50' : 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('teacher.class.routine') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'teacher.class.routine' ? 'text-primary' : ''">event_note</span>
            <span>Class Routine</span>
        </a>

        <!-- Attendance -->
        <div
            x-data="{ open: {{ in_array($route, ['teacher.manage.attendance', 'teacher.monthly.attendance.report']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined !text-xl"
                        :class="open ? 'text-primary' : ''">fact_check</span>
                    <span class="font-body">Attendance</span>
                </div>
                <span class="material-symbols-outlined !text-sm transition-transform"
                    :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
                <a href="{{ route('teacher.manage.attendance') }}"
                    class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'teacher.manage.attendance' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }} uppercase tracking-tighter decoration-0">Take
                    Attendance</a>
                <a href="{{ route('teacher.monthly.attendance.report') }}"
                    class="block px-2 py-1.5 text-xs rounded transition-colors {{ $route == 'teacher.monthly.attendance.report' ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }} uppercase tracking-tighter">Monthly
                    Report</a>
            </div>
        </div>

        <!-- Exam Marks -->
        <div
            x-data="{ open: {{ in_array($route, ['teacher.add.exam.marks', 'teacher.get.students.for.add.exam.marks']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center justify-between px-3 py-2 text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-200/50 transition-colors text-sm rounded-lg">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined !text-xl" :class="open ? 'text-primary' : ''">grading</span>
                    <span class="font-body">Exam Marks</span>
                </div>
                <span class="material-symbols-outlined !text-sm transition-transform"
                    :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-collapse x-cloak class="pl-9 pr-3 space-y-1 py-1">
                <a href="{{ route('teacher.add.exam.marks') }}"
                    class="block px-2 py-1.5 text-xs rounded transition-colors {{ in_array($route, ['teacher.add.exam.marks', 'teacher.get.students.for.add.exam.marks']) ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }} uppercase tracking-tighter decoration-0">Enter
                    Marks</a>
                <a href="{{ route('teacher.exam.reportcard') }}"
                    class="block px-2 py-1.5 text-xs rounded transition-colors {{ in_array($route, ['teacher.exam.reportcard', 'teacher.get.exam.reportcard']) ? 'text-[#0F4C81] font-semibold bg-slate-100' : 'text-slate-500 hover:text-[#0F4C81] hover:bg-slate-100' }} uppercase tracking-tighter">Exam
                    Report</a>
            </div>
        </div>

        <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Internal
        </div>

        <!-- Calendar -->
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'teacher.academic.calendar' ? 'text-[#0F4C81] font-semibold bg-slate-200/50' : 'text-slate-600 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('teacher.academic.calendar') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'teacher.academic.calendar' ? 'text-primary' : ''">calendar_month</span>
            <span>Academic Calendar</span>
        </a>

        <!-- Settings -->
        <a class="flex items-center gap-2.5 px-3 py-2 font-body transition-colors text-sm rounded-lg {{ $route == 'teacher.profile.settings' ? 'text-[#0F4C81] font-semibold bg-slate-200/50' : 'text-slate-600 font-medium hover:bg-slate-200/50' }}"
            href="{{ route('teacher.profile.settings') }}">
            <span class="material-symbols-outlined !text-xl"
                :class="$route == 'teacher.profile.settings' ? 'text-primary' : ''">settings</span>
            <span>Profile Settings</span>
        </a>

    </nav>

    <!-- Support/Footer -->
    <div class="mt-auto pt-4 px-2">
        <div class="bg-[#0a6c44]/5 rounded-xl p-3 border border-[#0a6c44]/10">
            <p class="text-[9px] font-bold text-[#0a6c44] uppercase tracking-wide mb-1">Support Portal</p>
            <p class="text-[10px] text-slate-500 mb-2 leading-tight">Need help with academic modules?</p>
            <a href="#"
                class="block text-center py-1.5 bg-[#0a6c44] text-white text-[10px] font-black uppercase rounded-lg hover:bg-emerald-800 transition-colors">Open
                Ticket</a>
        </div>
    </div>

</aside>