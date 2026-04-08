@extends('superadmin.admin_master')
@section('superadmin')
<div x-data="{ activeTab: 'list' }">
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Student Management</p>
            <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('All Students')}}</h2>
        </div>
        <div class="flex items-center gap-2 bg-surface-container-low p-1 border border-slate-200/50 rounded-lg">
            <button @click="activeTab = 'list'" :class="activeTab === 'list' ? 'bg-white shadow-sm text-[#0F4C81]' : 'text-slate-500 hover:text-[#0F4C81]'" class="px-3 py-1.5 rounded text-sm font-semibold transition-all flex items-center gap-1.5 outline-none">
                <span class="material-symbols-outlined !text-base">list</span> List
            </button>
            <button @click="activeTab = 'grid'" :class="activeTab === 'grid' ? 'bg-white shadow-sm text-[#0F4C81]' : 'text-slate-500 hover:text-[#0F4C81]'" class="px-3 py-1.5 rounded text-sm font-semibold transition-all flex items-center gap-1.5 outline-none">
                <span class="material-symbols-outlined !text-base">grid_view</span> Grid
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-5 rounded-xl border border-slate-200/60 shadow-sm mb-6">
        <form action="{{ route('superadmin.student.search') }}" method="POST" class="flex flex-wrap items-end gap-4">
        @csrf
            <!-- Class -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Class</label>
                <select name="class_id" id="class_id" class="w-full bg-surface-container-low border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-600 transition-all font-medium">
                    <option value="">- All Classes -</option>
                    @foreach($acclasses as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Section -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Section</label>
                <select name="section_id" id="section_id" class="w-full bg-surface-container-low border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-600 transition-all font-medium">
                    <option value="">- All Sections -</option>
                    @if(request('class_id'))
                        @php
                            $sections = App\Models\AcademicSection::where('class_id', request('class_id'))->get();
                        @endphp
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->section_name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Status -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Status</label>
                <select name="status" id="status" class="w-full bg-surface-container-low border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-600 transition-all font-medium">
                    <option value="">- Any Status -</option>
                    <option value="active" {{ request('status')=='active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Search -->
            <div class="flex-[2] min-w-[200px]">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Search Keywords</label>
                <input type="text" name="query" class="w-full bg-surface-container-low border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-600 transition-all placeholder:text-slate-400 font-medium" placeholder="Search by name or ID..." value="{{ request('query') }}">
            </div>

            <!-- Button -->
            <div>
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center justify-center gap-1.5 h-[38px] w-full md:w-auto shadow-sm">
                    <span class="material-symbols-outlined !text-base">search</span> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Contents -->
    <div>
        <!-- List View -->
        <div x-show="activeTab === 'list'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('SL')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('Image')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('Student Name')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('ID No')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('Class')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('Section')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">{{__('Status')}}</th>
                                <th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100 text-center">{{__('Actions')}}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50/80">
                            @foreach($students as $key => $student)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-5 py-3.5 text-xs text-slate-600 font-semibold">{{ $key + 1 }}</td>
                                <td class="px-5 py-3.5">
                                    <img class="rounded-full w-8 h-8 object-cover bg-slate-100 border border-slate-200" src="{{ $student->promotionToStudent?->student_image ? asset('upload/student_image/' . $student->promotionToStudent->student_image) : asset('upload/default-image.png') }}" alt="">
                                </td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-slate-800">{{ $student->promotionToStudent->student_name ?? 'N/A' }}</td>
                                <td class="px-5 py-3.5 text-xs font-mono font-medium text-slate-500">{{ $student->promotionToStudent->student_id ?? 'N/A' }}</td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-[#0F4C81]">
                                    <span class="bg-surface-container px-2 py-0.5 rounded">{{ $student->promotionToClass->class_name ?? 'N/A' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-medium text-slate-600">{{ $student->promotionToSection->section_name ?? 'N/A' }}</td>
                                <td class="px-5 py-3.5">
                                    @if($student->status == 'active')
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full bg-secondary-container text-on-secondary-container border border-secondary/20">Active</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full bg-error-container text-on-error-container border border-error/20">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{route('superadmin.student.view', $student->id)}}" class="w-7 h-7 rounded bg-secondary/10 flex items-center justify-center text-secondary hover:bg-secondary hover:text-white transition-colors" title="View Profile">
                                            <span class="material-symbols-outlined !text-[15px]">visibility</span>
                                        </a>
                                        <a href="{{route('superadmin.student.edit', $student->id)}}" class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors" title="Edit">
                                            <span class="material-symbols-outlined !text-[15px]">edit</span>
                                        </a>
                                        <button type="button" onclick="confirmDelete({{ $student->id }})" class="w-7 h-7 rounded bg-error-container/50 flex items-center justify-center text-error hover:bg-error hover:text-white transition-colors" title="Delete">
                                            <span class="material-symbols-outlined !text-[15px]">delete</span>
                                        </button>
                                        <form id="delete-form-{{ $student->id }}" action="{{ route('superadmin.student.destroy', $student->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($students->isEmpty())
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-slate-400 text-sm">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="material-symbols-outlined !text-4xl text-slate-200 mb-2">person_search</span>
                                        <p>No students found matching your criteria.</p>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-50 flex justify-center bg-slate-50/30">
                    <style>
                        .pagination { display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; font-size: 0.75rem; font-weight: 600; margin: 0; padding: 0; list-style: none; }
                        .pagination li a, .pagination li span { display: inline-flex; align-items: center; justify-content: center; min-width: 2rem; height: 2rem; padding: 0 0.5rem; border-radius: 0.375rem; background-color: white; border: 1px solid #e2e8f0; color: #475569; transition: all 0.2s; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
                        .pagination li a:hover { border-color: #0F4C81; color: #0F4C81; background-color: #f8fafc; }
                        .pagination li.active span { background-color: #0F4C81; border-color: #0F4C81; color: white; }
                        .pagination li.disabled span { opacity: 0.5; background-color: #f1f5f9; box-shadow: none; }
                        .pagination .page-item:first-child .page-link, .pagination .page-item:last-child .page-link { border-radius: 0.375rem; }
                    </style>
                    {{ $students->links() }}
                </div>
            </div>
        </div>

        <!-- Grid View -->
        <div x-show="activeTab === 'grid'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($students as $key => $student)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden relative group">
                    <!-- Status Badge -->
                    <div class="absolute top-3 left-3 z-10">
                        @if($student->status == 'active')
                            <span class="w-2.5 h-2.5 rounded-full bg-secondary shadow border-2 border-white block" title="Active"></span>
                        @else
                            <span class="w-2.5 h-2.5 rounded-full bg-error shadow border-2 border-white block" title="Inactive"></span>
                        @endif
                    </div>
                    
                    <!-- Action Menu -->
                    <div class="absolute top-3 right-3 transition-opacity z-10" x-data="{ dropOpen: false }">
                        <button @click="dropOpen = !dropOpen" @click.away="dropOpen = false" class="w-7 h-7 rounded-full bg-white shadow flex items-center justify-center text-slate-600 hover:text-primary outline-none focus:ring-2 focus:ring-primary/20">
                            <span class="material-symbols-outlined !text-sm">more_vert</span>
                        </button>
                        <div x-show="dropOpen" x-transition x-cloak class="absolute right-0 mt-1 w-32 bg-white rounded-lg shadow-lg border border-slate-100 py-1 z-20">
                            <a href="{{route('superadmin.student.edit', $student->id)}}" class="block px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50 hover:text-primary font-medium flex items-center gap-1.5"><span class="material-symbols-outlined !text-[14px]">edit</span> Edit Profile</a>
                            <hr class="my-1 border-slate-50">
                            <button type="button" onclick="confirmDelete({{ $student->id }})" class="w-full text-left px-3 py-1.5 text-xs text-error hover:bg-error/5 font-medium flex items-center gap-1.5"><span class="material-symbols-outlined !text-[14px]">delete</span> Delete</button>
                        </div>
                    </div>
                    
                    <div class="pt-6 px-5 pb-5 flex flex-col items-center">
                        <div class="relative w-22 h-22 mb-3">
                            <img class="w-20 h-20 rounded-full object-cover bg-slate-100 border-4 border-slate-50 shadow-sm mx-auto" src="{{ $student->promotionToStudent?->student_image ? asset('upload/student_image/' . $student->promotionToStudent->student_image) : asset('upload/default-image.png') }}" alt="">
                        </div>
                        <h3 class="text-base font-bold font-headline text-slate-800 text-center leading-tight mb-0.5 truncate w-full">{{ $student->promotionToStudent->student_name ?? 'N/A' }}</h3>
                        <p class="text-[11px] text-slate-500 font-bold tracking-wide uppercase mb-4 bg-surface-container px-2 py-0.5 rounded">{{ $student->promotionToClass->class_name ?? 'N/A' }} <span class="mx-1 text-slate-300">•</span> {{ $student->promotionToSection->section_name ?? 'N/A' }}</p>
                        
                        <div class="w-full space-y-2 mb-5">
                            <div class="flex justify-between items-center pb-2 border-b border-slate-50 text-[11px]">
                                <span class="text-slate-500 font-medium">ID No:</span>
                                <span class="font-bold font-mono text-slate-700 bg-slate-50 px-1.5 py-0.5 rounded">{{ $student->promotionToStudent->student_id ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-2 border-b border-slate-50 text-[11px]">
                                <span class="text-slate-500 font-medium">Blood:</span>
                                <span class="font-bold text-error bg-error/5 px-1.5 py-0.5 rounded">{{ $student->promotionToStudent->blood_group ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-2 border-b border-slate-50 text-[11px]">
                                <span class="text-slate-500 font-medium">Phone:</span>
                                <span class="font-bold text-slate-700">{{ $student->promotionToStudent->emergency_contact_name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-1 text-[11px]">
                                <span class="text-slate-500 font-medium">Father:</span>
                                <span class="font-bold text-slate-700 truncate max-w-[120px]" title="{{ $student->promotionToStudent->father_name ?? 'N/A' }}">{{ $student->promotionToStudent->father_name ?? 'N/A' }}</span>
                            </div>
                        </div>
                        
                        <a href="{{route('superadmin.student.view', $student->id)}}" class="w-full block text-center py-2 text-xs font-bold text-primary bg-primary/5 hover:bg-primary/10 hover:shadow-inner rounded-lg transition-all border border-primary/10 flex items-center justify-center gap-1">
                            View Profile <span class="material-symbols-outlined !text-[14px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($students->isEmpty())
                <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-12 text-center text-slate-400">
                    <span class="material-symbols-outlined !text-5xl text-slate-200 mb-3 block">grid_off</span>
                    <p class="text-sm font-medium">No students to display.</p>
                </div>
            @endif

            <div class="mt-8 flex justify-center">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</div>
@endsection