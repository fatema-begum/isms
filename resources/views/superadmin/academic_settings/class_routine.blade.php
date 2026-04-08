@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Settings</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Class Routine')}}</h2>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('superadmin.add.class.routine') }}" class="text-sm font-bold text-white transition-colors flex items-center gap-2 bg-primary hover:bg-[#0F4C81] px-5 py-2.5 rounded-lg shadow-sm">
            <span class="material-symbols-outlined !text-[18px]">add</span> Add Routine
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-6">
    <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined !text-lg">filter_alt</span>
            </div>
            <div>
                <h3 class="text-base font-bold font-headline text-slate-800">Filter Routine</h3>
            </div>
        </div>

        <form method="GET" action="{{ route('superadmin.get.class.routine') }}" class="flex items-center gap-3 w-full md:w-auto">
            <div class="flex-1 md:w-48">
                <select name="class_id" id="class_id" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                    <option value="">Select Class...</option>
                    @foreach ($acClass as $class)
                        <option value="{{ $class->id }}" {{ (isset($filters['class_id']) && $filters['class_id']==$class->id) ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 md:w-48">
                <select name="section_id" id="section_id" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    <option value="">Section...</option>
                </select>
            </div>
            <button type="submit" class="bg-secondary hover:bg-[#8e6e3c] text-white px-5 py-2 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2 h-[38px]">
                <span class="material-symbols-outlined !text-[18px]">search</span> Get
            </button>
        </form>
    </div>
    
    <div class="p-6 md:p-8">
        @if(empty($tables))
            <div class="py-12 flex flex-col items-center justify-center text-center bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm border border-slate-100 mb-4 text-slate-300">
                    <span class="material-symbols-outlined !text-3xl">event_busy</span>
                </div>
                <h3 class="text-[15px] font-bold text-slate-700 font-headline mb-1">No Routine Found</h3>
                <p class="text-[13px] text-slate-500 max-w-sm">Please select a class and section from the filter above to view the assigned class routine schedule.</p>
            </div>
        @else
            @foreach ($tables as $table)
                <div class="mb-10 last:mb-0">
                    @if($table['section_name'])
                        <h4 class="text-sm font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-tertiary rounded-full"></span> Section: {{ $table['section_name'] }}
                        </h4>
                    @endif
                    
                    <div class="overflow-x-auto pb-4">
                        <table class="w-full text-left border-collapse min-w-[800px]">
                            <thead>
                                <tr>
                                    <th class="py-3 px-4 bg-slate-100 border border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest w-[120px] rounded-tl-lg shadow-inner text-center">Day</th>
                                    @foreach ($table['periods'] as $p)
                                        <th class="py-3 px-4 bg-slate-50 border border-slate-200 text-[11px] font-bold text-slate-600 uppercase tracking-wide text-center">Period {{ $p }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($table['days'] as $day)
                                    <tr>
                                        <td class="py-4 px-4 bg-slate-50/50 border border-slate-200 text-xs font-extrabold text-slate-700 text-center uppercase tracking-wider">
                                            {{ substr($day, 0, 3) }}
                                        </td>
                                        @foreach ($table['periods'] as $p)
                                            @php
                                                $r = $table['matrix'][$day][$p] ?? null;
                                            @endphp
                                            <td class="p-2 border border-slate-200 text-center relative group min-w-[140px] align-middle hover:bg-slate-50/80 transition-colors">
                                                @if($r)
                                                    <div class="bg-white border-l-2 border-primary shadow-sm rounded-md p-2 m-1 relative overflow-hidden text-left hover:shadow-md transition-shadow">
                                                        <div class="text-[11px] font-extrabold text-slate-800 truncate mb-0.5" title="{{ $r->classRoutineSubject->subject_name ?? '' }}">
                                                            {{ $r->classRoutineSubject->subject_name ?? '' }}
                                                        </div>
                                                        <div class="text-[10px] font-medium text-slate-500 truncate mb-1">
                                                            {{ $r->classRoutineTeacher->emp_name ?? '' }}
                                                        </div>
                                                        <div class="flex items-center justify-between mt-2 pt-1 border-t border-slate-100">
                                                            <div class="text-[9px] font-semibold text-slate-400 font-mono">
                                                                {{ \Carbon\Carbon::parse($r->class_start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($r->class_end_time)->format('h:i A') }}
                                                            </div>
                                                            <div class="text-[9px] font-bold text-secondary bg-secondary/10 px-1 py-0.5 rounded">
                                                                R:{{ $r->room_no }}
                                                            </div>
                                                        </div>

                                                        <!-- Hover Actions -->
                                                        <div class="absolute inset-0 bg-white/95 backdrop-blur-sm opacity-0 group-hover:opacity-100 flex items-center justify-center gap-3 transition-opacity border border-slate-200 rounded-md">
                                                            <a href="{{route('superadmin.class.routine.edit', ['id' => ($r->id)])}}" class="w-8 h-8 rounded-full bg-slate-100 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors" title="Edit">
                                                                <span class="material-symbols-outlined !text-[16px]">edit</span>
                                                            </a>
                                                            <button onclick="confirmDelete({{ $r->id }})" class="w-8 h-8 rounded-full bg-error/10 text-error flex items-center justify-center hover:bg-error hover:text-white transition-colors" title="Delete">
                                                                <span class="material-symbols-outlined !text-[16px]">delete</span>
                                                            </button>
                                                            <form id="delete-form-{{ $r->id }}" action="{{ route('superadmin.class.routine.delete', $r->id) }}" method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-slate-300 font-light text-xl">-</span>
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