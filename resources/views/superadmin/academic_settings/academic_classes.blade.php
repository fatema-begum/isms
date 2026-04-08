@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Settings</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Class Management')}}</h2>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Panel -->
    <div class="lg:col-span-1">
        @if(Route::currentRouteName() == 'superadmin.academic.class')
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden sticky top-6">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-primary">add_circle</span>
                    <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Add Academic Class')}}</h3>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{route('superadmin.academic.class.store')}}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class Name')}} <span class="text-error">*</span></label>
                            <input name="class_name" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Class Name')}}">
                            @error('class_name')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class Code')}} <span class="text-error">*</span></label>
                            <input name="class_code" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Class Code')}}">
                            @error('class_code')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror   
                        </div>
                        
                        <button type="submit" class="w-full bg-primary hover:bg-[#0F4C81] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">save</span> {{__('Add Class')}}
                        </button>
                    </form>
                </div>
            </div>
        @elseif(Route::currentRouteName() == 'superadmin.academic.class.edit')
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden sticky top-6">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-secondary">edit_square</span>
                        <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Edit Academic Class')}}</h3>
                    </div>
                    <a href="{{ route('superadmin.academic.class') }}" class="text-[11px] font-bold text-slate-400 hover:text-primary transition-colors">Cancel</a>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{route('superadmin.academic.class.update',$aclassEdit->id)}}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class Name')}} <span class="text-error">*</span></label>
                            <input value="{{$aclassEdit->class_name}}" name="class_name" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Class Name')}}">
                            @error('class_name')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class Code')}} <span class="text-error">*</span></label>
                            <input value="{{$aclassEdit->class_code}}" name="class_code" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Class Code')}}">
                            @error('class_code')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">update</span> {{__('Update Class')}}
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
                <span class="material-symbols-outlined !text-lg text-tertiary">school</span>
                <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Academic Class List')}}</h3>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Class Name')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Class Code')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center w-28">{{__('Action')}}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($academic_classes as $class)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-3 px-5 text-[13px] font-bold text-slate-700">{{$class->class_name}}</td>
                            <td class="py-3 px-5 text-[13px] font-medium text-slate-600 font-mono">
                                <span class="bg-slate-100 px-2 py-0.5 rounded">{{$class->class_code}}</span>
                            </td>
                            <td class="py-3 px-5">
                                <div class="flex items-center justify-center gap-2 transition-opacity">
                                    <a href="{{route('superadmin.academic.class.edit',$class->id)}}" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-primary flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm" title="{{__('Edit')}}">
                                        <span class="material-symbols-outlined !text-[16px]">edit</span>
                                    </a>
                                    <form id="delete-form-{{ $class->id }}" action="{{ route('superadmin.academic.class.destroy', $class->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-error flex items-center justify-center hover:bg-error hover:text-white hover:border-error transition-all shadow-sm" onclick="confirmDelete({{ $class->id }})" title="{{__('Delete')}}">
                                        <span class="material-symbols-outlined !text-[16px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if(count($academic_classes) == 0)
                        <tr>
                            <td colspan="3" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                        <span class="material-symbols-outlined !text-3xl text-slate-300">school</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">No Classes Found</h3>
                                    <p class="text-xs text-slate-500 mt-1">Start by adding your first academic class using the form.</p>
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