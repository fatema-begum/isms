<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ISMS') }} - {{ __('Student Management System Login') }}</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0F4C81', // Classic Blue (Education/Trust)
                        secondary: '#A67C52', // Sophisticated Earth/Gold
                        accent: '#FF7F50', // Vibrant Coral for CTAs
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        headline: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes blob {
            0% { transform: scale(1); }
            33% { transform: scale(1.1) translate(30px, -50px); }
            66% { transform: scale(0.9) translate(-20px, 20px); }
            100% { transform: scale(1); }
        }
    </style>
</head>

<body class="min-h-full flex flex-col items-center justify-center py-12 lg:py-0 font-sans text-slate-900 overflow-x-hidden overflow-y-auto selection:bg-primary/10 selection:text-primary">

    @php
        $settings = \App\Models\SiteSetting::first();
    @endphp

    <!-- Dynamic Background Elements -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-primary/5 blur-[120px] animate-blob"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-secondary/10 blur-[120px] animate-blob animation-delay-2000"></div>
        <div class="absolute top-[30%] right-[10%] w-[30%] h-[30%] rounded-full bg-accent/5 blur-[120px] animate-blob animation-delay-4000"></div>
        
        <!-- Grid Pattern Overlay -->
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 mix-blend-soft-light"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(15, 76, 129, 0.05) 1px, transparent 0); background-size: 24px 24px;"></div>
    </div>

    <div class="w-full max-w-5xl px-6 lg:px-10 flex flex-col lg:flex-row items-center gap-12 lg:gap-20 relative z-10 py-10 lg:py-10 mt-5 lg:mt-0 leading-normal">
        
        <!-- Left Section: Branding & Trust -->
        <div class="hidden lg:flex flex-col flex-1 text-left animate-in fade-in slide-in-from-left-8 duration-1000">
            <div class="flex items-center gap-4 mb-10">
                @if($settings && $settings->logo)
                    <img src="{{ url('upload/logo/'.$settings->logo) }}" alt="Logo" class="h-14 w-auto drop-shadow-xl">
                @else
                    <div class="h-14 w-14 rounded-2xl bg-primary flex items-center justify-center shadow-lg transform rotate-3">
                        <span class="material-symbols-outlined !text-3xl text-white">school</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-black font-headline tracking-tighter text-primary leading-none uppercase">
                        {{ $settings->institution_name ?? 'ISMS' }}
                    </h1>
                    <p class="text-[10px] font-bold tracking-[0.2em] text-slate-400 uppercase mt-1">
                        Est. {{ $settings->establish_year ?? '2023' }} • Quality Education
                    </p>
                </div>
            </div>

            <h2 class="text-5xl font-extrabold font-headline leading-[1.1] mb-6 text-slate-800">
                Manage your <span class="text-primary italic">Education</span> ecosystem with ease.
            </h2>
            
            <p class="text-lg text-slate-500 leading-relaxed max-w-md mb-10 font-medium">
                Welcome back to the world's most intuitive school management platform. Efficiency, accountability, and growth start here.
            </p>

            <div class="grid grid-cols-2 gap-6">
                <div class="flex flex-col gap-1 border-l-2 border-primary/20 pl-4 py-1">
                    <span class="text-2xl font-black text-primary font-headline">99.9%</span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none">Uptime SLA</span>
                </div>
                <div class="flex flex-col gap-1 border-l-2 border-secondary/30 pl-4 py-1">
                    <span class="text-2xl font-black text-secondary font-headline">Secure</span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none">SSL Encrypted</span>
                </div>
            </div>
        </div>

        <!-- Right Section: Login Form Card -->
        <div class="w-full max-w-[440px] flex-shrink-0 animate-in fade-in slide-in-from-right-8 duration-1000 delay-300">
            <div class="glass border border-white/60 shadow-[0_20px_50px_rgba(0,0,0,0.1)] rounded-[2.5rem] overflow-hidden">
                <div class="p-8 sm:p-12">
                    
                    <!-- Mobile Logo (Visible only on small screens) -->
                    <div class="lg:hidden flex justify-center mb-8">
                        @if($settings && $settings->logo)
                            <img src="{{ url('upload/logo/'.$settings->logo) }}" alt="Logo" class="h-16 w-auto drop-shadow-lg">
                        @else
                            <div class="h-16 w-16 rounded-3xl bg-primary flex items-center justify-center shadow-xl">
                                <span class="material-symbols-outlined !text-4xl text-white">school</span>
                            </div>
                        @endif
                    </div>

                    <div class="mb-10 text-center lg:text-left">
                        <h3 class="text-3xl font-black font-headline text-slate-900 tracking-tight mb-2 uppercase">{{ __('Account Login') }}</h3>
                        <p class="text-sm font-medium text-slate-400">{{ __('Please enter your credentials to access the ISMS portal.') }}</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Login field (Email/Username) -->
                        <div class="space-y-1.5 group">
                            <label for="login" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 transition-colors group-focus-within:text-primary">
                                {{ __('Email or Username') }}
                            </label>
                            <div class="relative">
                                <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                                    class="w-full bg-slate-100 border-2 border-transparent rounded-2xl py-4 pl-12 pr-4 text-sm font-semibold text-slate-700 outline-none transition-all focus:bg-white focus:border-primary/20 focus:ring-4 focus:ring-primary/5 placeholder:text-slate-400"
                                    placeholder="your@email.com">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 !text-xl text-slate-400 transition-colors group-focus-within:text-primary">
                                    alternate_email
                                </span>
                            </div>
                            @error('login')
                                <p class="text-[10px] font-bold text-red-500 mt-1.5 flex items-center gap-1 ml-1 uppercase tracking-tight">
                                    <span class="material-symbols-outlined !text-xs font-bold leading-none">error</span>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password field -->
                        <div class="space-y-1.5 group" x-data="{ show: false }">
                            <label for="password" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 transition-colors group-focus-within:text-primary">
                                {{ __('Password') }}
                            </label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                                    class="w-full bg-slate-100 border-2 border-transparent rounded-2xl py-4 pl-12 pr-12 text-sm font-semibold text-slate-700 outline-none transition-all focus:bg-white focus:border-primary/20 focus:ring-4 focus:ring-primary/5 placeholder:text-slate-400"
                                    placeholder="••••••••">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 !text-xl text-slate-400 transition-colors group-focus-within:text-primary">
                                    lock
                                </span>
                                <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center justify-center text-slate-400 hover:text-primary transition-colors outline-none">
                                    <span class="material-symbols-outlined !text-xl" x-text="show ? 'visibility' : 'visibility_off'"></span>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-[10px] font-bold text-red-500 mt-1.5 flex items-center gap-1 ml-1 uppercase tracking-tight">
                                    <span class="material-symbols-outlined !text-xs font-bold">error</span>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between py-1 px-1">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <div class="relative w-5 h-5">
                                    <input type="checkbox" name="remember" id="remember" class="peer appearance-none w-5 h-5 rounded-md border-2 border-slate-200 checked:bg-primary checked:border-primary transition-all cursor-pointer">
                                    <span class="material-symbols-outlined absolute inset-0 !text-[14px] text-white flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none">check</span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider group-hover:text-slate-600 transition-colors">{{ __('Remember') }}</span>
                            </label>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-primary uppercase tracking-widest hover:text-accent transition-colors underline decoration-2 underline-offset-4 decoration-primary/10 hover:decoration-accent/10">
                                    {{ __('Recover Password') }}
                                </a>
                            @endif
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-primary hover:bg-slate-900 text-white py-4 px-8 rounded-2xl text-sm font-bold uppercase tracking-[0.15em] transition-all shadow-[0_15px_30px_rgba(15,76,129,0.25)] hover:shadow-[0_15px_30px_rgba(0,0,0,0.3)] hover:-translate-y-0.5 active:translate-y-px active:shadow-none flex items-center justify-center gap-3 group">
                                <span>{{ __('Sign In Account') }}</span>
                                <span class="material-symbols-outlined !text-[18px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">{{ __('Having trouble?') }}</p>
                        <a href="mailto:{{ $settings->email ?? '#' }}" class="text-[10px] font-black text-secondary hover:text-accent uppercase transition-colors tracking-[0.2em] flex items-center justify-center gap-2">
                             <span class="material-symbols-outlined !text-sm">support_agent</span> 
                             {{ __('Contact System Administrator') }}
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center text-[10px] font-bold text-slate-300 uppercase tracking-[0.25em] animate-in fade-in slide-in-from-bottom-4 duration-1000 delay-700">
                &copy; {{ date('Y') }} {{ $settings->institution_name ?? 'ISMS' }} • {{ __('Secure Institutional Access Portal') }}
            </div>
        </div>
    </div>

    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
