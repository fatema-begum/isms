@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Settings</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Session Management')}}</h2>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Panel -->
    <div class="lg:col-span-1">
        @if(Route::currentRouteName() == 'superadmin.academic.sessions')
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden sticky top-6">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-primary">add_circle</span>
                    <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Add Academic Session')}}</h3>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{route('superadmin.academic.session.store')}}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Session Name')}} <span class="text-error">*</span></label>
                            <input name="session_name" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Session Name')}}">
                            @error('session_name')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Start Date')}} <span class="text-error">*</span></label>
                                <input name="session_start_date" type="date" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm text-slate-500">
                                @error('session_start_date')
                                    <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                                @enderror   
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('End Date')}} <span class="text-error">*</span></label>
                                <input name="session_end_date" type="date" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm text-slate-500">
                                @error('session_end_date')
                                    <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                                @enderror   
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Active Status')}} <span class="text-error">*</span></label>
                            <div class="relative">
                                <select name="status" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                                    <option value="Active">{{__('Active')}}</option>
                                    <option value="Inactive">{{__('Inactive')}}</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                    <span class="material-symbols-outlined !text-lg">arrow_drop_down</span>
                                </div>
                            </div>
                            @error('status')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full bg-primary hover:bg-[#0F4C81] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">save</span> {{__('Add Session')}}
                        </button>
                    </form>
                </div>
            </div>
        @elseif(Route::currentRouteName() == 'superadmin.academic.session.edit')
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden sticky top-6">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-secondary">edit_square</span>
                        <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Edit Academic Session')}}</h3>
                    </div>
                    <a href="{{ route('superadmin.academic.sessions') }}" class="text-[11px] font-bold text-slate-400 hover:text-primary transition-colors">Cancel</a>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{route('superadmin.academic.session.update',$asessionEdit->id)}}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Session Name')}} <span class="text-error">*</span></label>
                            <input value="{{$asessionEdit->session_name}}" name="session_name" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Session Name')}}">
                            @error('session_name')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Start Date')}} <span class="text-error">*</span></label>
                                <input value="{{$asessionEdit->session_start_date}}" name="session_start_date" type="date" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm text-slate-500">
                                @error('session_start_date')
                                    <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                                @enderror   
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('End Date')}} <span class="text-error">*</span></label>
                                <input value="{{$asessionEdit->session_end_date}}" name="session_end_date" type="date" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm text-slate-500">
                                @error('session_end_date')
                                    <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                                @enderror   
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Active Status')}} <span class="text-error">*</span></label>
                            <div class="relative">
                                <select name="status" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                                    <option value="Active" {{ $asessionEdit->status == 'Active' ? 'selected' : '' }}>{{__('Active')}}</option>
                                    <option value="Inactive" {{ $asessionEdit->status == 'Inactive' ? 'selected' : '' }}>{{__('Inactive')}}</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                    <span class="material-symbols-outlined !text-lg">arrow_drop_down</span>
                                </div>
                            </div>
                            @error('status')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">update</span> {{__('Update Session')}}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- List Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-tertiary">event_note</span>
                <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Academic Sessions List')}}</h3>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Session Name')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Start Date')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('End Date')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Status')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center w-28">{{__('Action')}}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($academic_sessions as $session)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-3 px-5 text-[13px] font-bold text-slate-700">{{$session->session_name}}</td>
                            <td class="py-3 px-5 text-[13px] font-medium text-slate-600">{{ $session->session_start_date }}</td>
                            <td class="py-3 px-5 text-[13px] font-medium text-slate-600">{{ $session->session_end_date }}</td>
                            <td class="py-3 px-5">
                                @if($session->status == 'Active')
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/80 border border-emerald-200">{{__('Active')}}</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider text-rose-700 bg-rose-100/80 border border-rose-200">{{__('Inactive')}}</span>
                                @endif
                            </td>
                            <td class="py-3 px-5">
                                <div class="flex items-center justify-center gap-2 transition-opacity">
                                    <a href="{{route('superadmin.academic.session.edit',$session->id)}}" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-primary flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm" title="{{__('Edit')}}">
                                        <span class="material-symbols-outlined !text-[16px]">edit</span>
                                    </a>
                                    <form id="delete-form-{{ $session->id }}" action="{{ route('superadmin.academic.session.destroy', $session->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-error flex items-center justify-center hover:bg-error hover:text-white hover:border-error transition-all shadow-sm" onclick="confirmDelete({{ $session->id }})" title="{{__('Delete')}}">
                                        <span class="material-symbols-outlined !text-[16px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if(count($academic_sessions) == 0)
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                        <span class="material-symbols-outlined !text-3xl text-slate-300">event_note</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">No Sessions Found</h3>
                                    <p class="text-xs text-slate-500 mt-1">Start by adding your first academic session using the form.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection