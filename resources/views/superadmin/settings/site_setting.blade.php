@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">System Management</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Global Settings')}}</h2>
    </div>
</div>

<div x-data="{ activeTab: 'institution' }" class="flex flex-col md:flex-row gap-6">
    
    <!-- Sidebar Tabs -->
    <div class="w-full md:w-64 flex-shrink-0">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-2 flex flex-col gap-1">
            <button @click="activeTab = 'institution'" 
                    :class="activeTab === 'institution' ? 'bg-indigo-50/80 text-indigo-700 font-bold border-indigo-200' : 'hover:bg-slate-50 text-slate-600 font-medium border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-all border text-left">
                <span class="material-symbols-outlined !text-xl" :class="activeTab === 'institution' ? 'text-indigo-600' : 'text-slate-400'">domain</span>
                {{__('Institution Settings')}}
            </button>
            <button @click="activeTab = 'admin'" 
                    :class="activeTab === 'admin' ? 'bg-indigo-50/80 text-indigo-700 font-bold border-indigo-200' : 'hover:bg-slate-50 text-slate-600 font-medium border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-all border text-left">
                <span class="material-symbols-outlined !text-xl" :class="activeTab === 'admin' ? 'text-indigo-600' : 'text-slate-400'">admin_panel_settings</span>
                {{__('Admin Profile')}}
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1">
        
        <!-- Tab 1: Institution Settings -->
        <div x-show="activeTab === 'institution'" x-cloak>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-secondary">domain</span>
                    <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Institution Information')}}</h3>
                </div>
                <div class="p-6">
                    <form method="post" action="{{ route('superadmin.update.settings') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Name -->
                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Institution Name')}}</label>
                                <input type="text" name="institution_name" value="{{ $setting->institution_name }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-bold text-slate-800 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Year -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Establish Year')}}</label>
                                <input type="text" name="establish_year" value="{{ $setting->establish_year }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Official Email')}}</label>
                                <input type="email" name="email" value="{{ $setting->email }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Contact -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Contact Number')}}</label>
                                <input type="text" name="contact" value="{{ $setting->contact }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Address -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Address')}}</label>
                                <input type="text" name="address" value="{{ $setting->address }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Logo -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Dark/Main Logo')}}</label>
                                <input type="file" name="logo" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 shadow-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                                @if($setting->logo)
                                    <div class="mt-3 p-2 border border-slate-200 rounded-lg bg-slate-100 inline-block">
                                        <img src="{{ asset('upload/logo/'.$setting->logo) }}" class="h-10 object-contain">
                                    </div>
                                @endif
                            </div>

                            <!-- Avatar -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Favicon / Avatar Icon')}}</label>
                                <input type="file" name="avatar_icon" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-secondary/20 shadow-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                                @if($setting->avatar_icon)
                                    <div class="mt-3 p-2 border border-slate-200 rounded-lg bg-slate-100 inline-block">
                                        <img src="{{ asset('upload/logo/'.$setting->avatar_icon) }}" class="h-10 object-contain">
                                    </div>
                                @endif
                            </div>

                            <!-- Socials Divider -->
                            <div class="md:col-span-2 pt-4 border-t border-slate-100 mt-2">
                                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">{{__('Social Media Links')}}</h4>
                            </div>

                            <!-- Facebook -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Facebook')}}</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined !text-lg text-slate-400">link</span>
                                    <input type="url" name="facebook_link" value="{{ $setting->facebook_link }}" class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                                </div>
                            </div>

                            <!-- Twitter -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('X (Twitter)')}}</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined !text-lg text-slate-400">link</span>
                                    <input type="url" name="twitter_link" value="{{ $setting->twitter_link }}" class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                                </div>
                            </div>

                            <!-- YouTube -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('YouTube')}}</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined !text-lg text-red-400">video_library</span>
                                    <input type="url" name="youtube_link" value="{{ $setting->youtube_link }}" class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-error/20 focus:border-error/50 shadow-sm">
                                </div>
                            </div>

                            <!-- Instagram -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Instagram')}}</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined !text-lg text-pink-500">photo_camera</span>
                                    <input type="url" name="instagram_link" value="{{ $setting->instagram_link }}" class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500/50 shadow-sm">
                                </div>
                            </div>

                        </div>

                        <div class="mt-8 pt-5 border-t border-slate-100 flex justify-end">
                            <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-8 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                                <span class="material-symbols-outlined !text-[18px]">save</span> {{__('Save Institution Settings')}}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 2: Admin Profile -->
        <div x-show="activeTab === 'admin'" x-cloak>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-secondary">admin_panel_settings</span>
                    <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Administrator Account')}}</h3>
                </div>
                <div class="p-6">
                    <form method="post" action="{{ route('superadmin.update.admin.profile') }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Name -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Admin Name')}} <span class="text-error">*</span></label>
                                <input type="text" name="name" value="{{ $admin->name }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Admin Email')}} <span class="text-error">*</span></label>
                                <input type="email" name="email" value="{{ $admin->email }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>

                            <!-- Username (If applicable) -->
                            @if(\Illuminate\Support\Facades\Schema::hasColumn('users', 'username'))
                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Username')}}</label>
                                <input type="text" name="username" value="{{ $admin->username }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            </div>
                            @endif

                            <!-- Security Divider -->
                            <div class="md:col-span-2 pt-4 border-t border-slate-100 mt-2">
                                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">{{__('Security (Password Update)')}}</h4>
                            </div>

                            <!-- New Password -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('New Password')}}</label>
                                <input type="password" name="password" placeholder="Leave blank to keep current password" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-error/20 focus:border-error/50 shadow-sm">
                                @error('password')
                                    <span class="text-xs text-error mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-8 pt-5 border-t border-slate-100 flex justify-end">
                            <button type="submit" class="bg-secondary hover:bg-[#8e6e3c] text-white py-2.5 px-8 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                                <span class="material-symbols-outlined !text-[18px]">security_update_good</span> {{__('Update Admin Account')}}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
