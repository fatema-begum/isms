@extends('teacher.admin_master')
@section('teacher')
<div x-data="{ activeTab: 'list' }" class="animate-in fade-in slide-in-from-left-4 duration-700">
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">My Academic Roster</p>
            <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('My Students')}}</h2>
        </div>
        <div class="flex items-center gap-2 bg-slate-100 p-1 border border-slate-200/50 rounded-lg">
            <button @click="activeTab = 'list'" :class="activeTab === 'list' ? 'bg-white shadow-sm text-[#0F4C81]' : 'text-slate-500 hover:text-[#0F4C81]'" class="px-3 py-1.5 rounded text-sm font-semibold transition-all flex items-center gap-1.5 outline-none font-headline uppercase tracking-tighter">
                <span class="material-symbols-outlined !text-base">list</span> List
            </button>
            <button @click="activeTab = 'grid'" :class="activeTab === 'grid' ? 'bg-white shadow-sm text-[#0F4C81]' : 'text-slate-500 hover:text-[#0F4C81]'" class="px-3 py-1.5 rounded text-sm font-semibold transition-all flex items-center gap-1.5 outline-none font-headline uppercase tracking-tighter">
                <span class="material-symbols-outlined !text-base">grid_view</span> Grid
            </button>
        </div>
    </div>

    <!-- Filter Form (Modern) -->
    <div class="bg-white p-5 rounded-xl border border-slate-200/60 shadow-sm mb-6 animate-in zoom-in-95 duration-500">
        <form action="{{ route('teacher.all.student') }}" method="GET" class="flex flex-wrap items-end gap-4 font-body">
            <div class="flex-1 min-w-[150px]">
                <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Class Filter</label>
                <select name="class_id" id="class_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                    <option value="">- All My Classes -</option>
                    @foreach($acclasses as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex-1 min-w-[150px]">
                <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Section</label>
                <select name="section_id" id="section_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all font-bold">
                    <option value="">- All My Sections -</option>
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

            <div class="flex-[2] min-w-[200px]">
                <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Name or ID Search</label>
                <input type="text" name="query" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-primary/20 outline-none text-slate-700 transition-all placeholder:text-slate-400 font-bold" placeholder="Who are you looking for?..." value="{{ request('query') }}">
            </div>

            <div>
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white px-6 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all flex items-center justify-center gap-2 h-[38px] shadow-md hover:shadow-lg">
                    <span class="material-symbols-outlined !text-base">search</span> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Contents -->
    <div class="animate-in slide-in-from-bottom-4 duration-1000 delay-200">
        <!-- List View -->
        <div x-show="activeTab === 'list'" x-cloak>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-800">
                                <th class="px-5 py-3 text-[10px] font-black text-slate-300 uppercase tracking-widest border-b border-slate-700 w-12 italic text-center">SL</th>
                                <th class="px-5 py-3 text-[10px] font-black text-slate-300 uppercase tracking-widest border-b border-slate-700">{{__('Identity')}}</th>
                                <th class="px-5 py-3 text-[10px] font-black text-slate-300 uppercase tracking-widest border-b border-slate-700">{{__('ID No')}}</th>
                                <th class="px-5 py-3 text-[10px] font-black text-slate-300 uppercase tracking-widest border-b border-slate-700">{{__('Class Allocation')}}</th>
                                <th class="px-5 py-3 text-[10px] font-black text-slate-300 uppercase tracking-widest border-b border-slate-700">{{__('Status')}}</th>
                                <th class="px-5 py-3 text-[10px] font-black text-slate-300 uppercase tracking-widest border-b border-slate-700 text-center">{{__('Quick View')}}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($students as $key => $student)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-5 py-3.5 text-[10px] text-slate-400 font-bold italic text-center">{{ $students->firstItem() + $key }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full overflow-hidden border-2 border-slate-100 group-hover:border-primary/20 transition-colors">
                                            <img src="{{ $student->promotionToStudent?->student_image ? asset('upload/student_image/' . $student->promotionToStudent->student_image) : asset('upload/default-image.png') }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="text-xs font-black text-slate-800 uppercase tracking-tight">{{ $student->promotionToStudent->student_name ?? 'N/A' }}</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ $student->promotionToStudent->gender ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-mono font-black text-[#0F4C81]">{{ $student->promotionToStudent->student_id ?? 'N/A' }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-indigo-50 text-indigo-700 text-[10px] font-black px-2 py-0.5 rounded border border-indigo-100 uppercase tracking-widest">{{ $student->promotionToClass->class_name ?? 'N/A' }}</span>
                                        <span class="text-slate-300 material-symbols-outlined !text-xs">chevron_right</span>
                                        <span class="text-slate-500 text-[10px] font-bold uppercase">{{ $student->promotionToSection->section_name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($student->status == 'active')
                                        <span class="px-2 py-0.5 text-[9px] font-black uppercase rounded bg-emerald-50 text-emerald-600 border border-emerald-100">Active</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[9px] font-black uppercase rounded bg-error/10 text-error border border-error/20">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center">
                                        <a href="{{route('teacher.student.profile', $student->student_id)}}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-all shadow-sm" title="Profile Details">
                                            <span class="material-symbols-outlined !text-[18px]">account_circle</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-6 border-t border-slate-50 flex justify-center bg-slate-50/20">
                    {{ $students->links() }}
                </div>
            </div>
        </div>

        <!-- Grid View -->
        <div x-show="activeTab === 'grid'" x-cloak>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 font-body">
                @foreach($students as $key => $student)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden relative group hover:shadow-xl hover:border-primary/20 transition-all duration-500">
                    <div class="h-16 bg-gradient-to-r from-slate-800 to-slate-900 w-full opacity-10 blur-2xl absolute -top-10"></div>
                    <div class="pt-8 px-6 pb-6 flex flex-col items-center">
                        <div class="relative w-24 h-24 mb-4">
                            <div class="absolute inset-0 bg-primary/10 rounded-full animate-ping opacity-20"></div>
                            <img class="w-24 h-24 rounded-full object-cover bg-white border-4 border-white shadow-xl mx-auto relative z-10" src="{{ $student->promotionToStudent?->student_image ? asset('upload/student_image/' . $student->promotionToStudent->student_image) : asset('upload/default-image.png') }}" alt="">
                        </div>
                        <h3 class="text-sm font-black text-slate-900 text-center uppercase tracking-normal mb-1 truncate w-full">{{ $student->promotionToStudent->student_name ?? 'N/A' }}</h3>
                        <p class="text-[10px] text-primary font-black uppercase tracking-widest mb-6 bg-primary/5 px-3 py-1 rounded-full">{{ $student->promotionToClass->class_name ?? 'N/A' }} • {{ $student->promotionToSection->section_name ?? 'N/A' }}</p>
                        
                        <div class="w-full space-y-3 mb-6 bg-slate-50/50 p-4 rounded-xl border border-slate-100">
                            <div class="flex justify-between items-center text-[10px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter">Roll No</span>
                                <span class="font-black text-slate-800">{{ $student->promotionToStudent->student_roll ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[10px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter">Student ID</span>
                                <span class="font-mono font-black text-[#0F4C81]">{{ $student->promotionToStudent->student_id ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[10px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter">Emergency</span>
                                <span class="font-black text-slate-800">{{ $student->promotionToStudent->father_phone_number ?? '-' }}</span>
                            </div>
                        </div>
                        
                        <a href="{{route('teacher.student.profile', $student->student_id)}}" class="w-full py-3 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-primary transition-all flex items-center justify-center gap-2 shadow-lg shadow-slate-200">
                            PROFILER <span class="material-symbols-outlined !text-[14px]">bolt</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-10 flex justify-center">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        const classSelect = document.getElementById('class_id');
        if(classSelect) {
            classSelect.addEventListener('change', function() {
                var class_id = this.value;
                if(class_id) {
                    fetch('/get-sections/'+class_id)
                    .then(response => response.json())
                    .then(data => {
                        var sectionSelect = document.getElementById('section_id');
                        sectionSelect.innerHTML = '<option value="">- All My Sections -</option>';
                        data.forEach(function(section) {
                            sectionSelect.innerHTML += '<option value="'+section.id+'">'+section.section_name+'</option>';
                        });
                    });
                } else {
                    document.getElementById('section_id').innerHTML = '<option value="">- All My Sections -</option>';
                }
            });
        }
    });
</script>

@endsection
