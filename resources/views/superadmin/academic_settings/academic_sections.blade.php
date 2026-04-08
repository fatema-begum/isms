@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Settings</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Section Management')}}</h2>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Panel -->
    <div class="lg:col-span-1">
        @if(Route::currentRouteName() == 'superadmin.academic.section')
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden sticky top-6">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-primary">add_circle</span>
                    <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Add Academic Section')}}</h3>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{route('superadmin.academic.section.store')}}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Section Name')}} <span class="text-error">*</span></label>
                            <input name="section_name" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Section Name')}}">
                            @error('section_name')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class Name')}} <span class="text-error">*</span></label>
                            <div class="relative">
                                <select name="class_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                                    <option value="">{{__('Select Class')}}</option>
                                    @foreach($academic_classes as $class)
                                        <option value="{{$class->id}}">{{$class->class_name}}</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                    <span class="material-symbols-outlined !text-lg">arrow_drop_down</span>
                                </div>
                            </div>
                            @error('class_id')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror   
                        </div>
                        
                        <button type="submit" class="w-full bg-primary hover:bg-[#0F4C81] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">save</span> {{__('Add Section')}}
                        </button>
                    </form>
                </div>
            </div>
        @elseif(Route::currentRouteName() == 'superadmin.academic.section.edit')
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden sticky top-6">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-secondary">edit_square</span>
                        <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Edit Academic Section')}}</h3>
                    </div>
                    <a href="{{ route('superadmin.academic.section') }}" class="text-[11px] font-bold text-slate-400 hover:text-primary transition-colors">Cancel</a>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{route('superadmin.academic.section.update',$sectionEdit->id)}}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Section Name')}} <span class="text-error">*</span></label>
                            <input value="{{$sectionEdit->section_name}}" name="section_name" type="text" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="{{__('Enter Section Name')}}">
                            @error('section_name')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class Name')}} <span class="text-error">*</span></label>
                            <div class="relative">
                                <select name="class_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                                    <option value="">{{__('Select Class')}}</option>
                                    @foreach($academic_classes as $class)
                                        <option value="{{$class->id}}" {{ $class->id == $sectionEdit->class_id ? 'selected' : '' }}>{{$class->class_name}}</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                    <span class="material-symbols-outlined !text-lg">arrow_drop_down</span>
                                </div>
                            </div>
                            @error('class_id')
                                <span class="text-[11px] text-error font-medium mt-1 block">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">update</span> {{__('Update Section')}}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- List Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-tertiary">category</span>
                    <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Academic Section List')}}</h3>
                </div>
                <form method="GET" action="{{ route('superadmin.academic.section') }}" class="flex items-center gap-2">
                    <select name="class_id" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-lg py-1.5 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer pr-8 bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:16px_16px] bg-[position:right_8px_center] bg-no-repeat w-48">
                        <option value="">{{__('All Classes')}}</option>
                        @foreach($academic_classes as $class)
                            <option value="{{$class->id}}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{$class->class_name}}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Section Name')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{__('Class Name')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center w-28">{{__('Action')}}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($academic_sections as $section)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-3 px-5 text-[13px] font-bold text-slate-700">{{$section->section_name}}</td>
                            <td class="py-3 px-5 text-[13px] font-medium text-slate-600">
                                <span class="bg-slate-50 border border-slate-100 px-2.5 py-0.5 rounded shadow-sm">{{$section->academicSectionToClass->class_name}}</span>
                            </td>
                            <td class="py-3 px-5">
                                <div class="flex items-center justify-center gap-2 transition-opacity">
                                    <a href="{{route('superadmin.academic.section.edit',$section->id)}}" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-primary flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm" title="{{__('Edit')}}">
                                        <span class="material-symbols-outlined !text-[16px]">edit</span>
                                    </a>
                                    <form id="delete-form-{{ $section->id }}" action="{{ route('superadmin.academic.section.destroy', $section->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-error flex items-center justify-center hover:bg-error hover:text-white hover:border-error transition-all shadow-sm" onclick="confirmDelete({{ $section->id }})" title="{{__('Delete')}}">
                                        <span class="material-symbols-outlined !text-[16px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if(count($academic_sections) == 0)
                        <tr>
                            <td colspan="3" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                        <span class="material-symbols-outlined !text-3xl text-slate-300">category</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">No Sections Found</h3>
                                    <p class="text-xs text-slate-500 mt-1">Start by adding your first academic section using the form.</p>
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