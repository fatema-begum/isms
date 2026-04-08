@extends('superadmin.admin_master')
@section('superadmin')

<!-- Print Styles -->
<style>
    @media print {
        body * { visibility: hidden; }
        #printable-area, #printable-area * { visibility: visible; }
        #printable-area { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
        @page { size: landscape; margin: 5mm; }
        th, td { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4 no-print">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Attendance System</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Monthly Attendance Report')}}</h2>
    </div>
    @if(isset($students) && count($students) > 0)
    <div>
        <button onclick="window.print()" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-6 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined !text-[18px]">print</span> {{__('Print Report')}}
        </button>
    </div>
    @endif
</div>

<!-- Selection Filter -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8 no-print">
    <div class="p-5">
        <form method="post" action="{{ route('superadmin.monthly.attendance.report') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Month')}} <span class="text-error">*</span></label>
                    <input type="month" name="month" required value="{{ isset($request) ? $request->month : date('Y-m') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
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
                        <span class="material-symbols-outlined !text-[18px]">calendar_month</span> {{__('Generate Report')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($students))
    @if(count($students) > 0)
    <div id="printable-area" class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-5 mb-10 overflow-hidden">
        
        <!-- Header -->
        <div class="text-center mb-6 border-b-2 border-slate-800 pb-4">
            <h1 class="text-2xl font-black text-slate-900 uppercase font-headline tracking-widest mb-1">{{__('Monthly Attendance Report')}}</h1>
            <div class="flex items-center justify-center gap-4 text-sm font-bold text-slate-600">
                <span><strong class="text-slate-500">Month:</strong> <span class="text-primary">{{ date('F Y', strtotime($month)) }}</span></span>
                <span class="text-slate-300">|</span>
                <span><strong class="text-slate-500">Class:</strong> {{ \App\Models\AcademicClass::find($request->class_id)->class_name ?? '' }}</span>
                <span class="text-slate-300">|</span>
                <span><strong class="text-slate-500">Section:</strong> {{ \App\Models\AcademicSection::find($request->section_id)->section_name ?? 'All Sections' }}</span>
            </div>
            
            <div class="flex justify-center gap-4 mt-3 no-print">
                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">P = Present</span>
                <span class="text-[10px] font-bold text-error bg-error/10 px-2 py-0.5 rounded border border-error/20">A = Absent</span>
                <span class="text-[10px] font-bold text-orange-500 bg-orange-50 px-2 py-0.5 rounded border border-orange-200">L = Late</span>
                <span class="text-[10px] font-bold text-blue-500 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">HD = Half Day</span>
                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">H = Holiday</span>
            </div>
        </div>

        <!-- Grid -->
        <div class="w-full overflow-x-auto no-scrollbar pb-4">
            <table class="w-max min-w-full text-left border-collapse border-2 border-slate-800">
                <thead>
                    <tr class="bg-slate-800 text-white">
                        <th rowspan="2" class="py-2 px-2 border border-slate-700 text-[10px] font-bold text-center">SL</th>
                        <th rowspan="2" class="py-2 px-3 border border-slate-700 text-[11px] font-bold w-40">Student Name</th>
                        <th colspan="{{ $daysInMonth }}" class="py-1.5 px-1 border border-slate-700 text-[11px] font-extrabold text-center uppercase tracking-widest">{{__('Days of Month')}}</th>
                        <th colspan="4" class="py-1.5 px-1 border border-slate-700 text-[11px] font-extrabold text-center bg-indigo-900 border-l-2 border-l-slate-400">{{__('Summary')}}</th>
                    </tr>
                    <tr class="bg-slate-700 text-slate-200">
                        @for($i=1; $i<=$daysInMonth; $i++)
                            <th class="py-1 px-1 border border-slate-600 text-[9px] font-bold text-center w-6">{{ $i }}</th>
                        @endfor
                        <th class="py-1 px-1 border border-slate-600 text-[9px] font-bold text-center w-8 text-emerald-300 border-l-2 border-l-slate-500">P</th>
                        <th class="py-1 px-1 border border-slate-600 text-[9px] font-bold text-center w-8 text-red-300">A</th>
                        <th class="py-1 px-1 border border-slate-600 text-[9px] font-bold text-center w-8 text-orange-300">L</th>
                        <th class="py-1 px-1 border border-slate-600 text-[9px] font-bold text-center w-8 text-blue-300">H</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300">
                    @foreach($students as $index => $student)
                        @php 
                            $present_c = 0; $absent_c = 0; $late_c = 0; $half_c = 0;
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-1 px-2 border border-slate-300 text-[10px] font-bold text-slate-500 text-center">{{ $index + 1 }}</td>
                            <td class="py-1 px-3 border border-slate-300">
                                <div class="font-bold text-[11px] text-slate-800 leading-tight whitespace-nowrap">{{ $student->student_name }}</div>
                            </td>
                            
                            @for($i=1; $i<=$daysInMonth; $i++)
                                @php
                                    $status = isset($attendances[$student->id][$i]) ? $attendances[$student->id][$i] : '';
                                    $isHoliday = isset($holidayDates[$i]) ? $holidayDates[$i] : false;
                                    $display = '';
                                    $class = '';
                                    if($status == 'Present') { $display = 'P'; $class = 'text-emerald-600 bg-emerald-50'; $present_c++; }
                                    elseif($status == 'Absent') { $display = 'A'; $class = 'text-error bg-error/10'; $absent_c++; }
                                    elseif($status == 'Late') { $display = 'L'; $class = 'text-orange-500 bg-orange-50'; $late_c++; }
                                    elseif($status == 'Half_Day') { $display = 'HD'; $class = 'text-blue-600 bg-blue-50'; $half_c++; }
                                    elseif($isHoliday) { $display = 'H'; $class = 'text-indigo-600 bg-indigo-50'; }
                                @endphp
                                <td title="{{ $isHoliday ? 'Holiday: '.$isHoliday : '' }}" class="py-1 px-0 border border-slate-300 text-[9px] font-bold text-center {{ $class }}">
                                    {{ $display }}
                                </td>
                            @endfor

                            <!-- Summary -->
                            <td class="py-1 px-1 border border-slate-300 border-l-2 border-l-slate-400 text-[10px] text-center font-black text-emerald-700 bg-emerald-50/50 uppercase">{{ $present_c }}</td>
                            <td class="py-1 px-1 border border-slate-300 text-[10px] text-center font-black text-error bg-error/10">{{ $absent_c }}</td>
                            <td class="py-1 px-1 border border-slate-300 text-[10px] text-center font-black text-orange-600 bg-orange-50">{{ $late_c }}</td>
                            <td class="py-1 px-1 border border-slate-300 text-[10px] text-center font-black text-blue-600 bg-blue-50">{{ $half_c }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-12 text-center no-print">
        <div class="flex flex-col items-center justify-center">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                <span class="material-symbols-outlined !text-4xl text-slate-300">event_busy</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">No Attendance Data</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto">There are no students for the selected criteria to generate a report.</p>
        </div>
    </div>
    @endif
@endif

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
</script>
@endsection
