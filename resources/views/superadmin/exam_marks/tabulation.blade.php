@extends('superadmin.admin_master')
@section('superadmin')

<!-- Print Styles -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #printable-area, #printable-area * {
            visibility: visible;
        }
        #printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
        /* Make table fit or scroll appropriately when printing */
        @page { size: landscape; margin: 10mm; }
        th, td { 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }
    }
</style>

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 no-print">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Exam Tabulation</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Exam Tabulation Sheet')}}</h2>
    </div>
    
    @if(isset($students) && count($students) > 0)
    <div>
        <button onclick="window.print()" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-6 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined !text-[18px]">print</span> {{__('Print Tabulation Sheet')}}
        </button>
    </div>
    @endif
</div>

<!-- Selection Filter Card (Hidden on Print) -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8 no-print">
    <div class="p-5">
        <form method="post" action="{{ route('superadmin.get.exam.tabulation') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Session')}}</label>
                    <select required name="session_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Select Session--</option>
                        @foreach($acSession as $session)
                        <option value="{{$session->id}}" {{ isset($request) && $request->session_id == $session->id ? 'selected' : '' }}>{{$session->session_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Exam')}}</label>
                    <select required name="exam_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Select Exam--</option>
                        @foreach($allExam as $exam)
                        <option value="{{$exam->id}}" {{ isset($request) && $request->exam_id == $exam->id ? 'selected' : '' }}>{{$exam->exam_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class')}}</label>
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
                        @if(isset($sectionName) && $sectionName != 'All Sections')
                            <option value="{{isset($request) ? $request->section_id : ''}}">{{$sectionName}}</option>
                        @else
                            <option value="">--Section (Optional)--</option>
                        @endif
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined !text-[18px]">view_comfy</span> {{__('Get Tabulation')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabulation Output Area -->
@if(isset($students))
    @if(count($students) > 0)
        <div id="printable-area" class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-5 mb-10 overflow-hidden">
            
            <!-- Tabulation Header -->
            <div class="text-center mb-6 border-b-2 border-slate-800 pb-4">
                <h1 class="text-2xl font-black text-slate-900 uppercase font-headline tracking-widest mb-1">{{__('Consolidated Tabulation Sheet')}}</h1>
                <div class="flex items-center justify-center gap-4 text-sm font-bold text-slate-600">
                    <span><strong class="text-slate-500">Exam:</strong> <span class="text-primary">{{ $examName }}</span></span>
                    <span class="text-slate-300">|</span>
                    <span><strong class="text-slate-500">Class:</strong> {{ $className }}</span>
                    <span class="text-slate-300">|</span>
                    <span><strong class="text-slate-500">Section:</strong> {{ $sectionName }}</span>
                    <span class="text-slate-300">|</span>
                    <span><strong class="text-slate-500">Session:</strong> {{ $sessionName }}</span>
                </div>
            </div>

            <!-- Tabulation Big Table -->
            <div class="w-full overflow-x-auto no-scrollbar pb-4">
                <table class="w-max min-w-full text-left border-collapse border-2 border-slate-800">
                    <thead>
                        <tr class="bg-slate-800 text-white">
                            <th rowspan="2" class="py-2 px-3 border border-slate-700 text-[11px] font-bold text-center w-10">SL</th>
                            <th rowspan="2" class="py-2 px-4 border border-slate-700 text-xs font-bold w-48">Student Info</th>
                            
                            @foreach($subjects as $subject)
                                <th colspan="{{ count($marksDistributions) + 2 }}" class="py-2 px-2 border border-slate-700 border-b-0 text-xs font-extrabold text-center uppercase tracking-wide bg-slate-800">{{ $subject->subject_name }}</th>
                            @endforeach
                            
                            <th rowspan="2" class="py-2 px-3 border border-slate-700 text-xs font-bold text-center bg-indigo-900 border-l-2 border-l-slate-400">Grand Total</th>
                            <th rowspan="2" class="py-2 px-2 border border-slate-700 text-xs font-bold text-center bg-indigo-900">Average</th>
                            <th rowspan="2" class="py-2 px-3 border border-slate-700 text-xs font-bold text-center bg-indigo-900">Final Grade</th>
                        </tr>
                        
                        <tr class="bg-slate-700 text-slate-200">
                            @foreach($subjects as $subject)
                                @foreach($marksDistributions as $dist)
                                    <th class="py-1.5 px-1 border border-slate-600 text-[9px] font-bold text-center w-12">{{ $dist->marks_distributions_name }}</th>
                                @endforeach
                                <th class="py-1.5 px-1 border border-slate-600 text-[10px] font-extrabold text-center text-white w-12 border-l-2 border-l-slate-500">TOT</th>
                                <th class="py-1.5 px-1 border border-slate-600 text-[10px] font-extrabold text-center text-emerald-300 w-12">GRD</th>
                            @endforeach
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-slate-300">
                        @foreach($students as $index => $student)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-2 px-3 border border-slate-300 text-xs font-bold text-slate-500 text-center">{{ $index + 1 }}</td>
                                <td class="py-2 px-4 border border-slate-300 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full overflow-hidden border border-slate-200 shadow-sm flex-shrink-0">
                                        <img src="{{(!empty($student->student_image) ? url('upload/student_image/'.$student->student_image) : url('upload/default-image.png'))}}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-sm text-slate-800 leading-tight whitespace-nowrap">{{ $student->student_name }}</span>
                                        <span class="text-[10px] font-semibold text-slate-500">ID: {{ $student->student_id }}</span>
                                    </div>
                                </td>
                                
                                @foreach($subjects as $subject)
                                    @php 
                                        $s_marks = $student->subject_marks[$subject->id];
                                    @endphp
                                    
                                    @foreach($marksDistributions as $dist)
                                        <td class="py-2 px-1 border border-slate-300 text-[11px] font-medium text-slate-600 text-center">
                                            {{ $s_marks['details'][$dist->id] ?? '-' }}
                                        </td>
                                    @endforeach
                                    
                                    <td class="py-2 px-1 border border-slate-300 border-l-2 border-l-slate-400 text-xs font-black text-primary text-center bg-slate-50">
                                        {{ $s_marks['total'] }}
                                    </td>
                                    
                                    <td class="py-2 px-1 border border-slate-300 text-xs font-bold text-center {{ strtolower($s_marks['grade_name']) == 'f' ? 'text-error bg-error/10' : 'text-emerald-700 bg-emerald-50' }}">
                                        {{ $s_marks['grade_name'] }}
                                    </td>
                                @endforeach
                                
                                <!-- Final Results -->
                                <td class="py-2 px-3 border border-slate-300 border-l-[3px] border-l-slate-800 text-[15px] text-center font-black text-indigo-700 bg-indigo-50/50">
                                    {{ $student->final_total }}
                                </td>
                                <td class="py-2 px-2 border border-slate-300 text-xs text-center font-bold text-slate-600 bg-indigo-50/50">
                                    {{ $student->average_marks }}
                                </td>
                                <td class="py-2 px-3 border border-slate-300 text-[15px] text-center font-black {{ strtolower($student->final_grade) == 'f' ? 'text-error bg-error/10' : 'text-emerald-600 bg-emerald-50' }}">
                                    {{ $student->final_grade }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-between px-10 no-print text-center opacity-50">
                 <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center w-full">-- End of Tabulation Sheet --</p>
            </div>
            
            <!-- Signatures for Print Mode -->
            <div class="hidden print:flex justify-between mt-16 px-10">
                <div class="flex flex-col items-center w-48">
                    <div class="w-full border-t border-slate-800 mb-2"></div>
                    <span class="text-xs font-bold text-slate-800 uppercase">Class Teacher</span>
                </div>
                <div class="flex flex-col items-center w-48">
                    <div class="w-full border-t border-slate-800 mb-2"></div>
                    <span class="text-xs font-bold text-slate-800 uppercase">Principal</span>
                </div>
            </div>

        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-12 text-center no-print">
            <div class="flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined !text-4xl text-slate-300">view_comfy</span>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">No Tabulation Data Available</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto">We couldn't generate a tabulation sheet because no students match the selected filters. Please ensure marks have been uploaded.</p>
            </div>
        </div>
    @endif
@endif

<!-- JavaScript to load Class Sections -->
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
                        sectionSelect.innerHTML = '<option value="">--Section (Optional)--</option>';
                        data.forEach(function(section) {
                            sectionSelect.innerHTML += '<option value="'+section.id+'">'+section.section_name+'</option>';
                        });
                    });
                } else {
                    document.getElementById('section_id').innerHTML = '<option value="">--Section (Optional)--</option>';
                }
            });
        }
    });
</script>

@endsection
