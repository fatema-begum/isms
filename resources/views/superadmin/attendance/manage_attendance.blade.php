@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Attendance System</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Take Daily Attendance')}}</h2>
    </div>
</div>

<!-- Selection Filter Card -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8">
    <div class="p-5">
        <form method="post" action="{{ route('superadmin.manage.attendance') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Date')}} <span class="text-error">*</span></label>
                    <input type="date" name="date" required value="{{ isset($request) ? $request->date : date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Session')}} <span class="text-error">*</span></label>
                    <select required name="session_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Select Session--</option>
                        @foreach($acSession as $session)
                        <option value="{{$session->id}}" {{ isset($request) && $request->session_id == $session->id ? 'selected' : '' }}>{{$session->session_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class')}} <span class="text-error">*</span></label>
                    <select required name="class_id" id="class_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Class--</option>
                        @foreach($acClass as $class)
                        <option value="{{$class->id}}" {{ isset($request) && $request->class_id == $class->id ? 'selected' : '' }}>{{$class->class_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Section')}}</label>
                    <select name="section_id" id="section_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        @if(isset($request) && $request->section_id)
                            <option value="{{$request->section_id}}">{{\App\Models\AcademicSection::find($request->section_id)->section_name ?? 'Selected'}}</option>
                        @else
                            <option value="">--Section--</option>
                        @endif
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined !text-[18px]">search</span> {{__('Get Students')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($students))
    @if(count($students) > 0)
    <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-10">
        <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-primary">fact_check</span>
                <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Record Attendance for ')}} <span class="text-primary">{{ \Carbon\Carbon::parse($date)->format('d M, Y') }}</span></h3>
            </div>
            <!-- Quick Actions -->
            <div class="flex items-center gap-3">
                <button type="button" onclick="markAll('Present')" class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded border border-emerald-200 hover:bg-emerald-100 transition-colors">Mark All Present</button>
                <button type="button" onclick="markAll('Absent')" class="text-xs font-bold text-error bg-error/10 px-3 py-1 rounded border border-error/20 hover:bg-error/20 transition-colors">Mark All Absent</button>
            </div>
        </div>
        
        <form action="{{ route('superadmin.store.attendance') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="session_id" value="{{ $request->session_id }}">
            <input type="hidden" name="class_id" value="{{ $request->class_id }}">
            <input type="hidden" name="section_id" value="{{ $request->section_id }}">

            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest w-16">SL</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Student Info</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Roll No</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $key => $student)
                        @php 
                            $status = isset($attendances[$student->id]) ? $attendances[$student->id]->attend_status : 'Present'; 
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-3 px-5 text-sm font-bold text-slate-400">{{ $key + 1 }}</td>
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden border border-slate-200 shadow-sm flex-shrink-0">
                                        <img src="{{(!empty($student->student_image) ? url('upload/student_image/'.$student->student_image) : url('upload/default-image.png'))}}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-sm text-slate-800">{{ $student->student_name }}</span>
                                        <span class="text-[11px] font-semibold text-slate-500">ID: {{ $student->student_id }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-5 text-sm font-bold text-slate-600">{{ $student->student_roll ?? '-' }}</td>
                            <td class="py-3 px-5">
                                <div class="flex flex-wrap items-center justify-center gap-4">
                                    <label class="flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" value="Present" name="attendances[{{ $student->id }}]" class="w-4 h-4 text-emerald-600 bg-slate-100 border-slate-300 focus:ring-emerald-500 att-radio" {{ $status == 'Present' ? 'checked' : '' }}>
                                        <span class="text-[13px] font-bold text-slate-700">Present</span>
                                    </label>
                                    <label class="flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" value="Absent" name="attendances[{{ $student->id }}]" class="w-4 h-4 text-error bg-slate-100 border-slate-300 focus:ring-error att-radio" {{ $status == 'Absent' ? 'checked' : '' }}>
                                        <span class="text-[13px] font-bold text-slate-700">Absent</span>
                                    </label>
                                    <label class="flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" value="Late" name="attendances[{{ $student->id }}]" class="w-4 h-4 text-orange-500 bg-slate-100 border-slate-300 focus:ring-orange-500 att-radio" {{ $status == 'Late' ? 'checked' : '' }}>
                                        <span class="text-[13px] font-bold text-slate-700">Late</span>
                                    </label>
                                    <label class="flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" value="Half_Day" name="attendances[{{ $student->id }}]" class="w-4 h-4 text-blue-500 bg-slate-100 border-slate-300 focus:ring-blue-500 att-radio" {{ $status == 'Half_Day' ? 'checked' : '' }}>
                                        <span class="text-[13px] font-bold text-slate-700">Half Day</span>
                                    </label>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white py-3 px-10 rounded-xl text-sm font-bold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 tracking-wide">
                    <span class="material-symbols-outlined !text-[20px]">save</span> {{__('Save Attendance')}}
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-12 text-center">
        <div class="flex flex-col items-center justify-center">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                <span class="material-symbols-outlined !text-4xl text-slate-300">group_off</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">No Students Found</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto">There are no valid students registered in this class/section for the selected academic session.</p>
        </div>
    </div>
    @endif
@endif

<!-- JavaScript to load Class Sections & Mark All -->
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
                        sectionSelect.innerHTML = '<option value="">--Section--</option>';
                        data.forEach(function(section) {
                            sectionSelect.innerHTML += '<option value="'+section.id+'">'+section.section_name+'</option>';
                        });
                    });
                } else {
                    document.getElementById('section_id').innerHTML = '<option value="">--Section--</option>';
                }
            });
        }
    });

    function markAll(status) {
        let radios = document.querySelectorAll('.att-radio');
        radios.forEach(radio => {
            if(radio.value === status) {
                radio.checked = true;
            }
        });
    }
</script>

@endsection
