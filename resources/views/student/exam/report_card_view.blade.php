@extends('student.student_master')
@section('student')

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

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 animate-in fade-in slide-in-from-left-4 duration-700 no-print">
    <div>
        <div class="flex items-center gap-2 mb-1.5 pl-0.5">
            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
            <p class="text-[10px] font-black uppercase tracking-[0.25em] text-primary">Academic Record</p>
        </div>
        <h2 class="text-4xl font-black text-slate-800 font-headline tracking-tighter leading-none italic uppercase">Institutional Report Card</h2>
    </div>
    <div class="flex items-center gap-4">
        <button onclick="window.print()" class="px-6 py-3.5 bg-primary text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-primary/20 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center gap-3 active:scale-95 duration-300">
             <span class="material-symbols-outlined !text-xl">print</span>
             <span>Print Report Card</span>
        </button>
        <a href="{{ route('student.exam.results') }}" class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-slate-400 group hover:bg-slate-50 transition-all duration-300">
             <span class="material-symbols-outlined !text-2xl group-hover:-translate-x-1 transition-transform">undo</span>
        </a>
    </div>
</div>

<div id="printable-area">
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
                        <span class="text-[15px] font-extrabold text-slate-800 uppercase tracking-tight">{{ $student->student_name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400 uppercase w-16">ID:</span>
                        <span class="text-sm font-bold text-slate-700 tracking-widest">{{ $student->student_id }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400 uppercase w-16">Class:</span>
                        <span class="text-sm font-bold text-primary uppercase">{{ $class->class_name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400 uppercase w-16">Section:</span>
                        <span class="text-sm font-bold text-slate-700 uppercase">{{ $section->section_name }}</span>
                    </div>
                </div>
            </div>

            <!-- Exam Info -->
            <div class="flex flex-col gap-1.5 pt-1 border-l-2 border-slate-200 pl-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Exam Name:</span>
                    <span class="text-[15px] font-extrabold text-secondary text-right uppercase tracking-tighter">{{ $exam->exam_name }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase">Academic Session:</span>
                    <span class="text-sm font-bold text-slate-700 text-right uppercase">{{ $session->session_name }}</span>
                </div>
                <div class="flex items-center justify-between mt-3 px-3 py-1.5 bg-white border border-slate-200 rounded-md shadow-sm">
                    <span class="text-xs font-bold text-slate-500 uppercase">Result Status:</span>
                    <span class="text-sm font-extrabold {{ strtolower($finalResult['grade']) == 'f' ? 'text-error' : 'text-emerald-600' }} text-right uppercase italic">{{ strtolower($finalResult['grade']) == 'f' ? 'Failed' : 'Passed Successfully' }}</span>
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
                                {{ $dist->name ?? $dist->marks_distributions_name }}
                                <div class="text-[9px] text-slate-400">({{ $dist->marks_alloted ?? '' }})</div>
                            </th>
                        @endforeach
                        
                        <th class="py-3 px-2 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-16">{{__('Total')}}</th>
                        <th class="py-3 px-2 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-12">{{__('Grade')}}</th>
                        <th class="py-3 px-2 border-b border-r border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-12">{{__('Point')}}</th>
                        <th class="py-3 px-3 border-b border-slate-700 text-[11px] font-extrabold text-white uppercase tracking-widest text-center w-24">{{__('Note')}}</th>
                    </tr>
                </thead>
                <!-- Table Body -->
                <tbody class="divide-y divide-slate-200 font-body">
                    @foreach($subjects as $subject)
                    @php 
                        $s_marks = $studentMarks[$subject->id];
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4 border-r border-slate-200 text-sm font-bold text-slate-800 uppercase tracking-tight">{{ $subject->subject_name }}</td>
                        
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
                        
                        <td class="py-3 px-3 text-xs font-semibold {{ strtolower($s_marks['grade_name']) == 'f' ? 'text-error' : 'text-slate-500' }} text-center italic uppercase">
                            {{ $s_marks['result_note'] }}
                        </td>
                    </tr>
                    @endforeach
                    
                    <!-- Overall Footer Row -->
                    <tr class="bg-indigo-50/80 border-t-[3px] border-slate-800">
                        <td colspan="{{ count($marksDistributions) + 1 }}" class="py-4 px-4 border-r border-indigo-200 text-[15px] font-black text-slate-800 uppercase tracking-wide text-right italic">
                            {{__('Term Final Results :')}}
                        </td>
                        <td class="py-4 px-2 border-r border-indigo-200">
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('Grand Total')}}</span>
                                <span class="text-base font-black text-indigo-800">{{ $finalResult['total_marks'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-2 border-r border-indigo-200">
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('Final Grade')}}</span>
                                <span class="text-base font-black {{ strtolower($finalResult['grade']) == 'f' ? 'text-error' : 'text-primary' }}">{{ $finalResult['grade'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-2 border-r border-indigo-200">
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('GPA Point')}}</span>
                                <span class="text-base font-black {{ strtolower($finalResult['grade']) == 'f' ? 'text-error' : 'text-primary' }}">{{ number_format((float)$finalResult['gpa'], 2) }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex flex-col items-center text-center">
                                <span class="text-[10px] font-bold text-indigo-500 uppercase">{{__('Final Comment')}}</span>
                                <span class="text-sm font-extrabold uppercase italic {{ strtolower($finalResult['grade']) == 'f' ? 'text-error' : 'text-slate-700' }}">{{ $finalResult['comment'] }}</span>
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
                <span class="text-[13px] font-extrabold text-slate-800 uppercase tracking-widest font-headline italic">Class Teacher</span>
                <span class="text-[11px] text-slate-500 font-semibold mt-0.5 uppercase tracking-widest italic">Digital Authorization</span>
            </div>
            <div class="flex flex-col items-center w-56">
                <div class="w-full border-t-2 border-slate-800 mb-2"></div>
                <span class="text-[13px] font-extrabold text-slate-800 uppercase tracking-widest font-headline italic">Principal</span>
                <span class="text-[11px] text-slate-500 font-semibold mt-0.5 uppercase tracking-widest italic">Official Certification</span>
            </div>
        </div>

    </div>
</div>

@endsection
