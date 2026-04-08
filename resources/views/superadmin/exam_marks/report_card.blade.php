@extends('superadmin.admin_master')
@section('superadmin')

<!-- Print Styles & Hide Elements on Print -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #printable-area, #printable-area * {
            visibility: visible;
            box-shadow: none !important;
        }
        #printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .page-break {
            page-break-after: always;
        }
        .no-print {
            display: none !important;
        }
        /* Ensure table prints nicely without massive borders */
        th, td { 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }
    }
</style>

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 no-print">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Exam Reports</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Generate Report Card')}}</h2>
    </div>
    
    @if(isset($students) && count($students) > 0)
    <div>
        <button onclick="window.print()" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-6 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined !text-[18px]">print</span> {{__('Print All Report Cards')}}
        </button>
    </div>
    @endif
</div>

<!-- Selection Filter Card (Hidden on Print) -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8 no-print">
    <div class="p-5">
        <form method="post" action="{{ route('superadmin.get.students.and.exam.reportcard') }}">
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
                        <span class="material-symbols-outlined !text-[18px]">article</span> {{__('Get Report')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Report Cards Output Area -->
@if(isset($students))
    @if(count($students) > 0)
        <div id="printable-area">
            @php $setting = App\Models\SiteSetting::first(); @endphp
            @foreach($students as $student)
            
            <!-- Individual Report Card -->
            <div class="bg-white mx-auto border-[3px] border-slate-800 rounded-xl max-w-4xl shadow-md overflow-hidden page-break mb-10 p-8 m-5">
                
                <!-- 1. Institution Details & Logo -->
                <div class="flex items-center justify-between border-b-2 border-slate-800 pb-6 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center border-2 border-slate-200 shadow-sm p-4">
                            <!-- Load dynamic logo if available -->
                            <img src="{{ (!empty($setting->logo)) ? asset('upload/logo/'.$setting->logo) : asset('backend/images/logo.png') }}" onerror="this.src='{{ asset('upload/default-image.png') }}'" alt="Logo" class="max-w-full max-h-full object-contain">
                        </div>
                        <div>
                            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-1 uppercase font-headline">{{ $setting->institution_name ?? 'School Information System' }}</h1>
                            @if(!empty($setting->establish_year))
                                <p class="text-sm font-bold text-slate-600">Excellence in Education Since {{ $setting->establish_year }}</p>
                            @endif
                            <p class="text-xs text-slate-500">{{ $setting->address ?? '123 Education Lane, Learning City, Country' }} {{ !empty($setting->contact) ? '| '.$setting->contact : '' }}</p>
                            @if(!empty($setting->email))
                                <p class="text-[10px] text-slate-400 font-medium">{{ $setting->email }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="inline-block px-4 py-2 bg-indigo-50 border-2 border-indigo-200 rounded-lg shadow-sm">
                            <h2 class="text-lg font-black text-indigo-800 uppercase tracking-widest font-headline">ACADEMIC REPORT CARD</h2>
                        </div>
                    </div>
                </div>

                <!-- 2. Student & Exam Details -->
                <div class="grid grid-cols-2 gap-8 mb-8 bg-slate-50 rounded-xl p-5 border border-slate-200">
                    <!-- Student Info -->
                    <div class="flex items-start gap-4">
                        <div class="w-24 h-24 rounded-lg overflow-hidden border-2 border-white shadow-md bg-white flex-shrink-0">
                            <img src="{{(!empty($student->student_image) ? url('upload/student_image/'.$student->student_image) : url('upload/default-image.png'))}}" class="w-full h-full object-cover" alt="Student Profile">
                        </div>
                        <div class="flex flex-col gap-1.5 pt-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400 uppercase w-16">Name:</span>
                                <span class="text-[15px] font-extrabold text-slate-800">{{ $student->student_name }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400 uppercase w-16">ID:</span>
                                <span class="text-sm font-bold text-slate-700">{{ $student->student_id }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400 uppercase w-16">Class:</span>
                                <span class="text-sm font-bold text-primary">{{ $className }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400 uppercase w-16">Section:</span>
                                <span class="text-sm font-bold text-slate-700">{{ $sectionName }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Exam Info -->
                    <div class="flex flex-col gap-1.5 pt-1 border-l-2 border-slate-200 pl-8">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase">Exam Name:</span>
                            <span class="text-[15px] font-extrabold text-secondary text-right">{{ $examName }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-400 uppercase">Academic Session:</span>
                            <span class="text-sm font-bold text-slate-700 text-right">{{ $sessionName }}</span>
                        </div>
                        <div class="flex items-center justify-between mt-3 px-3 py-1.5 bg-white border border-slate-200 rounded-md shadow-sm">
                            <span class="text-xs font-bold text-slate-500 uppercase">Result Status:</span>
                            <span class="text-sm font-extrabold {{ strtolower($student->final_grade) == 'f' ? 'text-error' : 'text-emerald-600' }} text-right">{{ strtolower($student->final_grade) == 'f' ? 'Failed' : 'Passed Successfully' }}</span>
                        </div>
                    </div>
                </div>

                <!-- 3. Marks Table -->
                <div class="mb-8 border-2 border-slate-800 rounded-lg overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <!-- Table Header -->
                        <thead>
                            <tr class="bg-slate-800">
                                <th class="py-3 px-4 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest">{{__('Subject')}}</th>
                                
                                <!-- Render dynamic mark distributions -->
                                @foreach($marksDistributions as $dist)
                                    <th class="py-3 px-2 border-b border-r border-slate-700 text-[10px] font-extrabold text-white uppercase tracking-widest text-center w-16">
                                        {{ $dist->marks_distributions_name }}
                                        <div class="text-[9px] text-slate-400">({{ $dist->marks_alloted }})</div>
                                    </th>
                                @endforeach
                                
                                <th class="py-3 px-2 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-16">{{__('Total')}}</th>
                                <th class="py-3 px-2 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-12">{{__('Grade')}}</th>
                                <th class="py-3 px-2 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-12">{{__('Point')}}</th>
                                <th class="py-3 px-3 border-b border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-24">{{__('Note')}}</th>
                            </tr>
                        </thead>
                        <!-- Table Body -->
                        <tbody class="divide-y divide-slate-200">
                            @foreach($subjects as $subject)
                            @php 
                                $s_marks = $student->subject_marks[$subject->id];
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3 px-4 border-r border-slate-200 text-sm font-bold text-slate-800">{{ $subject->subject_name }}</td>
                                
                                @foreach($marksDistributions as $dist)
                                    <td class="py-3 px-2 border-r border-slate-200 text-sm font-semibold text-slate-600 text-center">
                                        {{ $s_marks['details'][$dist->id] ?? '-' }}
                                    </td>
                                @endforeach
                                
                                <td class="py-3 px-2 border-r border-slate-200 text-sm font-extrabold text-primary text-center">
                                    {{ $s_marks['total'] }}
                                </td>
                                
                                <td class="py-3 px-2 border-r border-slate-200 text-sm font-bold {{ strtolower($s_marks['grade_name']) == 'f' ? 'text-error' : 'text-slate-700' }} text-center">
                                    {{ $s_marks['grade_name'] }}
                                </td>

                                <td class="py-3 px-2 border-r border-slate-200 text-sm font-bold {{ strtolower($s_marks['grade_name']) == 'f' ? 'text-error' : 'text-slate-700' }} text-center">
                                    {{ number_format((float)$s_marks['grade_point'], 2) }}
                                </td>
                                
                                <td class="py-3 px-3 text-xs font-semibold {{ strtolower($s_marks['grade_name']) == 'f' ? 'text-error' : 'text-slate-500' }} text-center">
                                    {{ $s_marks['result_note'] }}
                                </td>
                            </tr>
                            @endforeach
                            
                            <!-- Overall Footer Row -->
                            <tr class="bg-indigo-50/80 border-t-[3px] border-slate-800">
                                <td colspan="{{ count($marksDistributions) + 1 }}" class="py-4 px-4 border-r border-indigo-200 text-[15px] font-black text-slate-800 uppercase tracking-wide text-right">
                                    {{__('Final Results :')}}
                                </td>
                                <td class="py-4 px-2 border-r border-indigo-200">
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('Grand Total')}}</span>
                                        <span class="text-base font-black text-indigo-800">{{ $student->final_total }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-2 border-r border-indigo-200">
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('Final Grade')}}</span>
                                        <span class="text-base font-black {{ strtolower($student->final_grade) == 'f' ? 'text-error' : 'text-primary' }}">{{ $student->final_grade }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-2 border-r border-indigo-200">
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('GPA Point')}}</span>
                                        <span class="text-base font-black {{ strtolower($student->final_grade) == 'f' ? 'text-error' : 'text-primary' }}">{{ number_format((float)$student->final_point, 2) }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex flex-col items-center text-center">
                                        <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('Final Comment')}}</span>
                                        <span class="text-sm font-extrabold {{ strtolower($student->final_grade) == 'f' ? 'text-error' : 'text-slate-700' }}">{{ $student->final_comment }}</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 4. Signatures -->
                <div class="mt-20 mb-4 flex justify-between px-10">
                    <div class="flex flex-col items-center w-56">
                        <div class="w-full border-t-2 border-slate-800 mb-2"></div>
                        <span class="text-[13px] font-extrabold text-slate-800 uppercase tracking-widest">Class Teacher</span>
                        <span class="text-[11px] text-slate-500 font-semibold mt-0.5">Signature & Date</span>
                    </div>
                    <div class="flex flex-col items-center w-56">
                        <div class="w-full border-t-2 border-slate-800 mb-2"></div>
                        <span class="text-[13px] font-extrabold text-slate-800 uppercase tracking-widest">Principal</span>
                        <span class="text-[11px] text-slate-500 font-semibold mt-0.5">Signature & Date</span>
                    </div>
                </div>

            </div>
            
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 p-12 text-center no-print">
            <div class="flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined !text-4xl text-slate-300">description</span>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">No Students Found</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto">We couldn't find any student results matching the selected filters. Please verify that marks have been added for the specified session, class, and exam.</p>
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
