@extends('student.student_master')
@section('student')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Schedule</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('My Class Routine')}}</h2>
    </div>
    <div class="flex items-center gap-3">
        <div class="bg-indigo-50 border border-indigo-100 rounded-lg px-4 py-2 shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-indigo-500 animate-pulse">info</span>
            <p class="text-[11px] font-bold text-indigo-800 uppercase tracking-wider mb-0 leading-none">
                {{ $promotion->promotionToClass->class_name }} - {{ $promotion->promotionToSection->section_name }}
            </p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-6 animate-in zoom-in-95 duration-700">
    <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined !text-lg text-primary">calendar_view_week</span>
            </div>
            <h3 class="text-sm font-bold font-headline text-slate-800 uppercase tracking-widest">{{__('Weekly Timetable')}}</h3>
        </div>
        <div class="flex items-center gap-4 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary"></span> Core Subjects</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-secondary"></span> Room Assignments</span>
        </div>
    </div>
    
    <div class="p-6 md:p-8">
        @if(empty($tables))
            <div class="py-12 flex flex-col items-center justify-center text-center bg-white rounded-xl border-2 border-dashed border-slate-200">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                    <span class="material-symbols-outlined !text-3xl">event_busy</span>
                </div>
                <h3 class="text-[15px] font-bold text-slate-700 font-headline mb-1">No Classes Scheduled</h3>
                <p class="text-[13px] text-slate-500 max-w-sm">We couldn't find any class schedules linked to your current class and section for this academic session.</p>
            </div>
        @else
            @foreach ($tables as $table)
                <div class="mb-10 last:mb-0">
                    <div class="overflow-x-auto pb-4">
                        <table class="w-full text-left border-collapse min-w-[800px] border-2 border-slate-800 rounded-lg overflow-hidden">
                            <thead>
                                <tr>
                                    <th class="py-3 px-4 bg-slate-800 border-b border-slate-700 text-[10px] font-extrabold text-white uppercase tracking-widest w-[120px] text-center italic shadow-inner">Day</th>
                                    @foreach ($table['periods'] as $p)
                                        <th class="py-3 px-4 bg-slate-800 border-b border-r border-slate-700 text-[10px] font-extrabold text-white uppercase tracking-widest text-center">Period {{ $p }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($table['days'] as $day)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="py-4 px-4 bg-slate-50 border-r border-slate-200 text-xs font-black text-slate-800 text-center uppercase tracking-widest italic font-headline">
                                            {{ substr($day, 0, 3) }}
                                        </td>
                                        @foreach ($table['periods'] as $p)
                                            @php $r = $table['matrix'][$day][$p] ?? null; @endphp
                                            <td class="p-2 border border-slate-200 text-center min-w-[150px] align-middle">
                                                @if($r)
                                                    <div class="bg-indigo-50/30 border-l-4 border-primary shadow-sm rounded-lg p-3 m-1 text-left hover:shadow-md transition-all group cursor-default">
                                                        <div class="flex flex-col gap-1">
                                                            <div class="text-[11px] font-black text-slate-900 uppercase tracking-tight leading-tight group-hover:text-primary transition-colors">
                                                                {{ $r->classRoutineSubject->subject_name ?? '' }}
                                                            </div>
                                                            <div class="flex items-center gap-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-tighter">
                                                                <span class="material-symbols-outlined !text-[12px] text-primary/70">person</span>
                                                                {{ $r->classRoutineTeacher->emp_name ?? 'Faculty' }}
                                                            </div>
                                                            <div class="flex items-center justify-between mt-2 pt-2 border-t border-indigo-100/50">
                                                                <div class="flex items-center gap-1 text-[9px] font-black text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded uppercase leading-none">
                                                                    <span class="material-symbols-outlined !text-[10px]">schedule</span>
                                                                    {{ \Carbon\Carbon::parse($r->class_start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($r->class_end_time)->format('h:i A') }}
                                                                </div>
                                                                <div class="text-[9px] font-black text-secondary bg-secondary/10 px-1.5 py-0.5 rounded leading-none">
                                                                    R:{{ $r->room_no }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="w-full h-12 flex items-center justify-center opacity-10">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                    </div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

@endsection
