<header class="fixed top-0 right-0 left-0 lg:left-56 z-40 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md shadow-sm dark:shadow-none flex justify-between items-center h-14 px-4 lg:px-6 transition-all duration-300">
    <div class="flex items-center gap-4 lg:gap-6 flex-1">
        <!-- Mobile Toggle -->
        <button @click="sidebarOpen = true" class="lg:hidden w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-500 hover:text-primary transition-all active:scale-90 border border-slate-100 dark:border-slate-800">
            <span class="material-symbols-outlined !text-2xl">menu</span>
        </button>
        <div class="relative w-full max-w-sm group">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 !text-lg transition-colors group-focus-within:text-primary">search</span>
            <input class="w-full bg-slate-100 border-none rounded-full py-1.5 pl-9 pr-4 text-xs focus:ring-2 focus:ring-primary/10 placeholder:text-slate-400 transition-all focus:bg-white" placeholder="Search my students, routines, or exams..." type="text"/>
        </div>
    </div>
    
    <div class="flex items-center gap-4">
        <!-- Faculty Indicator -->
        <div class="hidden lg:flex items-center gap-1.5 px-3 py-1 bg-secondary-container/20 rounded-full border border-secondary-container/30">
            <span class="w-1.5 h-1.5 bg-secondary rounded-full animate-pulse shadow-[0_0_8px_rgba(10,108,68,0.5)]"></span>
            <span class="text-[10px] font-bold text-secondary uppercase tracking-widest leading-none">Faculty Active</span>
        </div>

        <button class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-primary transition-all relative">
            <span class="material-symbols-outlined !text-xl">notifications</span>
            <span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full border-2 border-white"></span>
        </button>

        <div class="h-6 w-[1px] bg-slate-200 mx-1"></div>

        <!-- User Profile Dropdown -->
        <div class="flex items-center gap-2.5 relative" x-data="{ userOpen: false }">
            <button @click="userOpen = !userOpen" class="flex items-center gap-2.5 outline-none group">
                <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed text-xs font-black ring-2 ring-white ring-offset-1 transition-all group-hover:ring-primary-fixed">
                    {{ substr(Auth::user()->name ?? 'T', 0, 1) }}
                </div>
                <div class="hidden lg:block text-right">
                    <p class="text-xs font-bold text-[#0F4C81] dark:text-blue-200 leading-none">{{ Auth::user()->name ?? 'Teacher' }}</p>
                    <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-tight mt-0.5">Faculty Member</p>
                </div>
            </button>
            <div x-show="userOpen" @click.away="userOpen = false" x-transition x-cloak class="absolute right-0 top-full mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-[0_10px_35px_rgba(0,0,0,0.1)] py-1.5 z-50">
                <a href="{{ route('teacher.profile.settings') }}" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition-colors uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg">person</span> Profile
                </a>
                <hr class="my-1 border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="#" class="block px-4 py-2 text-[11px] font-black text-red-500 hover:bg-red-50 transition-colors uppercase tracking-widest flex items-center gap-2" onclick="event.preventDefault(); this.closest('form').submit();">
                        <span class="material-symbols-outlined !text-lg">power_settings_new</span> {{ __('Log Out') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</header>