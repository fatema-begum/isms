<header class="fixed top-0 right-0 left-0 lg:left-56 z-40 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md shadow-sm dark:shadow-none flex justify-between items-center h-14 px-4 lg:px-6 transition-all duration-300">
    <div class="flex items-center gap-4 lg:gap-6 flex-1">
        <!-- Mobile Toggle -->
        <button @click="sidebarOpen = true" class="lg:hidden w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-500 hover:text-primary transition-all active:scale-90 border border-slate-100 dark:border-slate-800">
            <span class="material-symbols-outlined !text-2xl">menu</span>
        </button>
<div class="relative w-full max-w-sm">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 !text-lg">search</span>
<input class="w-full bg-surface-container-low border-none rounded-full py-1.5 pl-9 pr-4 text-xs focus:ring-2 focus:ring-primary/20 placeholder:text-slate-400" placeholder="Search data, students, or reports..." type="text"/>
</div>
</div>
<div class="flex items-center gap-3">
<button class="w-8 h-8 flex items-center justify-center text-slate-500 hover:text-[#0F4C81] transition-all">
<span class="material-symbols-outlined !text-lg" data-icon="notifications">notifications</span>
</button>
<button class="w-8 h-8 flex items-center justify-center text-slate-500 hover:text-[#0F4C81] transition-all">
<span class="material-symbols-outlined !text-lg" data-icon="help">help</span>
</button>
<div class="h-6 w-[1px] bg-slate-200 mx-1"></div>

<div class="flex items-center gap-2.5 relative" x-data="{ userOpen: false }">
<button @click="userOpen = !userOpen" class="flex items-center gap-2.5 outline-none">
<img alt="Administrator" class="w-8 h-8 rounded-full bg-slate-100 object-cover" src="{{ asset('upload/default-image.png') }}"/>
<div class="hidden lg:block text-right">
<p class="text-xs font-bold text-[#0F4C81] font-body leading-none">{{ Auth::user()->name ?? 'Administrator' }}</p>
<p class="text-[9px] text-slate-500 font-semibold uppercase tracking-tight">Main Office</p>
</div>
</button>
<div x-show="userOpen" @click.away="userOpen = false" x-transition x-cloak class="absolute right-0 top-full mt-2 w-48 bg-white border border-slate-200 rounded-lg shadow-lg py-1 z-50">
    <a href="{{ route('superadmin.manage.settings') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 flex items-center gap-2">
        <span class="material-symbols-outlined !text-base">account_circle</span> Profile
    </a>
    <hr class="my-1 border-slate-100">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2" onclick="event.preventDefault(); this.closest('form').submit();">
            <span class="material-symbols-outlined !text-base">logout</span> {{ __('Log Out') }}
        </a>
    </form>
</div>
</div>

</div>
</header>