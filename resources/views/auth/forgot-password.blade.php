<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ISMS') }} - {{ __('Recover Account') }}</title>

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

<body class="min-h-full flex flex-col items-center justify-center py-12 lg:py-0 font-sans text-slate-900 overflow-x-hidden overflow-y-auto selection:bg-primary/10 selection:text-primary leading-normal">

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

    <div class="w-full max-w-[500px] px-6 relative z-10 py-10 lg:py-20 animate-in fade-in slide-in-from-bottom-8 duration-1000">
        
        <!-- Logo Section -->
        <div class="flex flex-col items-center mb-10">
            @if($settings && $settings->logo)
                <img src="{{ url('upload/logo/'.$settings->logo) }}" alt="Logo" class="h-16 w-auto drop-shadow-2xl mb-6">
            @else
                <div class="h-16 w-16 rounded-[2rem] bg-primary flex items-center justify-center shadow-2xl mb-6 transform hover:rotate-6 transition-transform">
                    <span class="material-symbols-outlined !text-4xl text-white">school</span>
                </div>
            @endif
            <h1 class="text-2xl font-black font-headline tracking-tighter text-primary leading-none uppercase">
                {{ $settings->institution_name ?? 'ISMS' }}
            </h1>
            <p class="text-[9px] font-bold tracking-[0.3em] text-slate-400 uppercase mt-2">Account Recovery Portal</p>
        </div>

        <div class="glass border border-white/60 shadow-[0_20px_60px_rgba(0,0,0,0.12)] rounded-[3rem] overflow-hidden">
            <div class="p-8 sm:p-12">
                
                <div class="mb-10 text-center">
                    <h3 class="text-3xl font-black font-headline text-slate-900 tracking-tight mb-4 uppercase">{{ __('Reset Password') }}</h3>
                    <p class="text-sm font-medium text-slate-400 leading-relaxed">
                        {{ __('No problem. Enter your email and we will send a reset link to your inbox.') }}
                    </p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-700 animate-in fade-in zoom-in duration-500">
                        <span class="material-symbols-outlined !text-xl text-emerald-500">check_circle</span>
                        <p class="text-xs font-bold uppercase tracking-tight">{{ session('status') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-8">
                    @csrf
                    
                    <!-- Email Address -->
                    <div class="space-y-1.5 group">
                        <label for="email" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 transition-colors group-focus-within:text-primary">
                            {{ __('Registered Email Address') }}
                        </label>
                        <div class="relative">
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full bg-slate-100 border-3 border-transparent rounded-[1.5rem] py-4.5 pl-14 pr-4 text-sm font-semibold text-slate-700 outline-none transition-all focus:bg-white focus:border-primary/10 focus:ring-8 focus:ring-primary/5 placeholder:text-slate-300"
                                placeholder="name@institution.com">
                            <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 !text-2xl text-slate-300 transition-colors group-focus-within:text-primary">
                                mark_email_read
                            </span>
                        </div>
                        @error('email')
                            <p class="text-[10px] font-bold text-red-500 mt-2 flex items-center gap-1.5 ml-1 uppercase tracking-tight">
                                <span class="material-symbols-outlined !text-xs font-black">error</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-primary hover:bg-slate-900 text-white py-4.5 px-8 rounded-[1.5rem] text-[11px] font-black uppercase tracking-[0.2em] transition-all shadow-[0_15px_35px_rgba(15,76,129,0.3)] hover:shadow-2xl hover:shadow-black/20 hover:-translate-y-1 active:translate-y-px active:shadow-none flex items-center justify-center gap-3 group">
                            <span>{{ __('Send Recovery Link') }}</span>
                            <span class="material-symbols-outlined !text-lg transition-transform group-hover:translate-x-1">rocket_launch</span>
                        </button>
                    </div>
                </form>

                <div class="mt-10 flex flex-col items-center gap-6">
                    <div class="w-full h-px bg-slate-100 relative">
                        <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-4 text-[10px] font-black text-slate-300 uppercase tracking-[0.3em]">OR</span>
                    </div>
                    
                    <a href="{{ route('login') }}" class="text-[11px] font-black text-slate-400 uppercase tracking-widest hover:text-primary transition-colors flex items-center gap-2 group">
                         <span class="material-symbols-outlined !text-lg transition-transform group-hover:-translate-x-1">keyboard_backspace</span>
                         {{ __('Return to Sign In') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mt-12 text-center text-[10px] font-bold text-slate-300 uppercase tracking-[0.3em] animate-in fade-in slide-in-from-top-4 duration-1000 delay-700">
            &copy; {{ date('Y') }} {{ $settings->institution_name ?? 'ISMS' }} • {{ __('Secure Access Management') }}
        </div>
    </div>

    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
