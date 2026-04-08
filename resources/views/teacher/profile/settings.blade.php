@extends('teacher.admin_master')
@section('teacher')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Account Management</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Profile Settings')}}</h2>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8 animate-in slide-in-from-bottom-8 duration-1000 delay-300">
    
    <!-- Profile Info Update -->
    <div class="xl:col-span-2 space-y-8">
        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                <h3 class="text-sm font-black font-headline text-slate-800 uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined !text-xl text-primary">badge</span>
                    Profile Information
                </h3>
                <p class="text-[11px] font-bold text-slate-400 mt-1 uppercase tracking-tight">Update your account's profile alias and system email address.</p>
            </div>
            
            <form method="post" action="{{ route('profile.update') }}" class="p-6 font-body space-y-6">
                @csrf
                @method('patch')
                
                @if (session('status') === 'profile-updated')
                <div class="bg-emerald-50 text-emerald-600 px-4 py-3 rounded-lg text-xs font-black uppercase tracking-widest border border-emerald-100 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg">check_circle</span>
                    Profile Updated Successfully.
                </div>
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest mb-1.5 italic">Display Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                        @error('name') <span class="text-error text-[10px] font-bold uppercase mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest mb-1.5 italic">System Email (Login ID)</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                        @error('email') <span class="text-error text-[10px] font-bold uppercase mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white px-6 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                        <span class="material-symbols-outlined !text-base">save</span> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Update -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                <h3 class="text-sm font-black font-headline text-slate-800 uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined !text-xl text-secondary">password</span>
                    Update Password
                </h3>
                <p class="text-[11px] font-bold text-slate-400 mt-1 uppercase tracking-tight">Ensure your account is using a long, random password to stay secure.</p>
            </div>
            
            <form method="post" action="{{ route('password.update') }}" class="p-6 font-body space-y-6">
                @csrf
                @method('put')

                @if (session('status') === 'password-updated')
                <div class="bg-emerald-50 text-emerald-600 px-4 py-3 rounded-lg text-xs font-black uppercase tracking-widest border border-emerald-100 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg">check_circle</span>
                    Password Updated Successfully.
                </div>
                @endif
                
                <div class="space-y-5">
                    <div>
                        <label for="current_password" class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest mb-1.5 italic">Current Password</label>
                        <input id="current_password" name="current_password" type="password" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                        @error('current_password', 'updatePassword') <span class="text-error text-[10px] font-bold uppercase mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest mb-1.5 italic">New Password</label>
                            <input id="password" name="password" type="password" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                            @error('password', 'updatePassword') <span class="text-error text-[10px] font-bold uppercase mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest mb-1.5 italic">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                            @error('password_confirmation', 'updatePassword') <span class="text-error text-[10px] font-bold uppercase mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="bg-secondary hover:bg-slate-800 text-white px-6 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                        <span class="material-symbols-outlined !text-base">lock_reset</span> Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Info Column -->
    <div class="xl:col-span-1 space-y-6">
        <div class="bg-gradient-to-br from-[#0F4C81] to-slate-900 rounded-xl shadow-lg p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 text-white/5 group-hover:scale-110 transition-transform duration-700">
                <span class="material-symbols-outlined !text-9xl">admin_panel_settings</span>
            </div>
            
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-24 h-24 rounded-full border-4 border-white/20 shadow-xl overflow-hidden bg-white mb-4">
                    <img src="{{ (!empty($teacher) && !empty($teacher->emp_image)) ? asset('upload/emp_image/'.$teacher->emp_image) : asset('upload/default-image.png') }}" class="w-full h-full object-cover">
                </div>
                
                <h3 class="text-lg font-black font-headline text-white uppercase tracking-tight">{{ $user->name }}</h3>
                <p class="text-[11px] font-bold text-primary-100 uppercase tracking-widest bg-white/10 px-3 py-1 rounded-full mt-2">Faculty Account</p>
                
                <div class="mt-6 w-full space-y-3">
                    <div class="bg-white/10 p-3 rounded-lg border border-white/5 backdrop-blur-sm">
                        <p class="text-[9px] font-extrabold text-slate-300 uppercase tracking-widest mb-1 italic">Role</p>
                        <p class="text-[12px] font-black text-white uppercase tracking-tight">{{ $user->role }}</p>
                    </div>
                    <div class="bg-white/10 p-3 rounded-lg border border-white/5 backdrop-blur-sm">
                        <p class="text-[9px] font-extrabold text-slate-300 uppercase tracking-widest mb-1 italic">Registered Email</p>
                        <p class="text-[12px] font-black text-white font-mono">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
