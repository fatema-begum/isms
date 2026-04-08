@extends('student.student_master')
@section('student')

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Attendance Tracker</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Presence Register</h2>
    </div>
    
    <div class="flex items-center gap-4">
        <form action="{{ route('student.attendance.report') }}" method="GET" class="flex items-center gap-3">
            <input type="month" name="month" value="{{ $month }}" class="bg-white border border-slate-200 rounded-2xl px-5 py-3 text-xs font-black uppercase tracking-widest text-slate-700 outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500/50 shadow-sm transition-all">
            <button type="submit" class="w-12 h-12 bg-emerald-500 text-white rounded-2xl shadow-lg shadow-emerald-500/20 flex items-center justify-center hover:bg-emerald-600 hover:-translate-y-1 transition-all duration-300">
                 <span class="material-symbols-outlined !text-2xl">search</span>
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-8 pb-12">
    
    <!-- Attendance Summary Cards -->
    <div class="xl:col-span-12 grid grid-cols-1 md:grid-cols-4 gap-6 animate-in fade-in slide-in-from-bottom-8 duration-700">
        
        <!-- Present -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-emerald-500/5 border border-slate-100 flex items-center gap-6 group hover:border-emerald-500/20 transition-all duration-500">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-3xl flex items-center justify-center border border-emerald-100/50 group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined !text-3xl">check_circle</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Total Present</p>
                <h4 class="text-3xl font-black text-slate-800 font-headline leading-none italic">{{ $presentCount }} <span class="text-xs text-slate-300 not-italic">Days</span></h4>
            </div>
        </div>

        <!-- Absent -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-error/5 border border-slate-100 flex items-center gap-6 group hover:border-error/20 transition-all duration-500">
            <div class="w-16 h-16 bg-error/5 text-error rounded-3xl flex items-center justify-center border border-error/10 group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined !text-3xl">cancel</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Total Absent</p>
                <h4 class="text-3xl font-black text-slate-800 font-headline leading-none italic">{{ $absentCount }} <span class="text-xs text-slate-300 not-italic">Days</span></h4>
            </div>
        </div>

        <!-- Late -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-warning/5 border border-slate-100 flex items-center gap-6 group hover:border-warning/20 transition-all duration-500">
            <div class="w-16 h-16 bg-warning/5 text-warning rounded-3xl flex items-center justify-center border border-warning/10 group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined !text-3xl">schedule</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Total Late</p>
                <h4 class="text-3xl font-black text-slate-800 font-headline leading-none italic">{{ $lateCount }} <span class="text-xs text-slate-300 not-italic">Days</span></h4>
            </div>
        </div>

        <!-- Attendance Rate -->
        @php
            $totalDays = $presentCount + $absentCount + $lateCount;
            $rate = $totalDays > 0 ? round((($presentCount + $lateCount) / $totalDays) * 100, 1) : 0;
        @endphp
        <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-xl shadow-black/10 flex items-center gap-6 group relative overflow-hidden">
            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-primary/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="w-16 h-16 bg-white/10 text-white rounded-3xl flex items-center justify-center border border-white/10 relative z-10">
                <span class="material-symbols-outlined !text-3xl">analytics</span>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Success Rate</p>
                <h4 class="text-3xl font-black text-white font-headline leading-none italic">{{ $rate }}%</h4>
            </div>
        </div>

    </div>

    <!-- Monthly Calendar Style List -->
    <div class="xl:col-span-12">
        <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden animate-in zoom-in-95 duration-700">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-slate-400">
                         <span class="material-symbols-outlined !text-2xl">calendar_month</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight font-headline italic">{{ date('F Y', strtotime($month)) }}</h3>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Daily Breakdown</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 xl:grid-cols-10 gap-4">
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $currentDate = $month . '-' . sprintf('%02d', $day);
                            $dayName = date('D', strtotime($currentDate));
                            $status = $attendances[$day] ?? null;
                            $holidayName = $holidayDates[$day] ?? null;
                            $colorClass = 'bg-white border-slate-100 text-slate-400';
                            $indicatorClass = 'bg-slate-200';
                            
                            if ($holidayName) {
                                $colorClass = 'bg-indigo-50 border-indigo-100 text-indigo-700';
                                $indicatorClass = 'bg-indigo-500';
                            } elseif ($status == 'Present') {
                                $colorClass = 'bg-emerald-50 border-emerald-100 text-emerald-700';
                                $indicatorClass = 'bg-emerald-500';
                            } elseif ($status == 'Absent') {
                                $colorClass = 'bg-error/5 border-error/10 text-error';
                                $indicatorClass = 'bg-error';
                            } elseif ($status == 'Late') {
                                $colorClass = 'bg-warning/5 border-warning/10 text-warning';
                                $indicatorClass = 'bg-warning';
                            }
                        @endphp
                        
                        <div class="p-5 rounded-3xl border {{ $colorClass }} flex flex-col items-center justify-center text-center transition-all duration-300 hover:shadow-md relative group">
                            <span class="text-[10px] font-black uppercase tracking-tighter italic mb-1">{{ $dayName }}</span>
                            <span class="text-2xl font-black font-headline">{{ $day }}</span>
                            
                            @if($holidayName)
                                <div class="mt-2 w-1.5 h-1.5 rounded-full {{ $indicatorClass }}"></div>
                                <div class="absolute inset-0 bg-indigo-900/90 backdrop-blur-sm rounded-3xl opacity-0 group-hover:opacity-100 flex items-center justify-center p-4 transition-opacity duration-300">
                                    <p class="text-[10px] font-black text-white uppercase tracking-widest leading-tight italic">{{ $holidayName }}</p>
                                </div>
                            @elseif($status)
                                <span class="text-[8px] font-black uppercase tracking-widest mt-2">{{ $status }}</span>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
