@php
    $student = \App\Models\Student::where('user_auth_id', auth()->user()->id)->first();
@endphp

<header class="h-14 bg-white/80 backdrop-blur-md border-b border-slate-200 fixed top-0 right-0 left-0 lg:left-56 z-40 px-4 md:px-6 flex items-center justify-between transition-all duration-300">
    <div class="flex items-center gap-4">
        <!-- Mobile Toggle -->
        <button @click="sidebarOpen = true" class="lg:hidden w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-500 hover:text-primary hover:bg-slate-100 transition-all active:scale-90 shadow-sm border border-slate-100">
            <span class="material-symbols-outlined !text-2xl">menu</span>
        </button>

        <!-- Breadcrumbs / Title -->
        <h2 class="text-[10px] md:text-sm font-bold text-slate-800 font-headline uppercase tracking-widest flex items-center gap-2">
            ISMS Hub 
            <span class="w-1 md:w-1.5 h-1 md:h-1.5 rounded-full bg-primary/30"></span>
            <span class="text-slate-400 font-medium tracking-tight normal-case truncate max-w-[100px] md:max-w-none">Student Portal</span>
        </h2>
    </div>

    <!-- Actions -->
    <div class="flex items-center gap-5">
        
        <!-- Notifications (Mockup) -->
        <button class="relative w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors group">
            <span class="material-symbols-outlined text-slate-500 group-hover:text-primary !text-xl">notifications</span>
            <span class="absolute top-2 right-2.5 w-1.5 h-1.5 bg-error rounded-full border border-white"></span>
        </button>

        <!-- User Profile Dropdown (Simplified) -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-3 pl-1 pr-3 py-1 hover:bg-slate-50 rounded-2xl transition-colors">
                <div class="w-8 h-8 rounded-xl bg-primary-fixed flex items-center justify-center text-[10px] font-black text-on-primary-fixed overflow-hidden border border-slate-100 shadow-sm transition-transform active:scale-95">
                    @if($student && $student->student_image)
                        <img src="{{ asset('upload/student_image/' . $student->student_image) }}" class="w-full h-full object-cover">
                    @else
                        {{ substr(auth()->user()->name, 0, 1) }}
                    @endif
                </div>
                <div class="text-left hidden md:block">
                    <p class="text-[11px] font-black text-slate-800 leading-none uppercase tracking-tight">{{ auth()->user()->name }}</p>
                    <p class="text-[9px] font-bold text-slate-400 mt-0.5 uppercase tracking-widest leading-none">ID: {{ $student->student_id ?? 'N/A' }}</p>
                </div>
                <span class="material-symbols-outlined !text-sm text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" 
                 @click.away="open = false" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 p-1.5">
                
                <div class="px-3 py-2 border-b border-slate-100 mb-1">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Academic Status</p>
                    <span class="text-[10px] font-black text-secondary-fixed-variant bg-secondary-fixed/30 px-2 py-0.5 rounded-full uppercase tracking-tighter decoration-0">Active Student</span>
                </div>

                <a href="{{ route('student.profile.view') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 rounded-xl transition-colors">
                    <span class="material-symbols-outlined !text-base text-slate-400">person_search</span>
                    My Profile
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-error hover:bg-error/5 rounded-xl transition-colors">
                        <span class="material-symbols-outlined !text-base">logout</span>
                        Logout Account
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
