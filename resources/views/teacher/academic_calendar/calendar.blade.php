@extends('teacher.admin_master')
@section('teacher')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Calendar</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Holidays & Events')}}</h2>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden animate-in slide-in-from-bottom-8 duration-1000 delay-300">
    <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-primary">event_note</span>
            <h3 class="text-sm font-bold font-headline text-slate-800 uppercase tracking-widest">{{__('Upcoming Calendar')}}</h3>
        </div>
    </div>
    
    <div class="p-0 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-800">
                    <th class="py-3 px-5 border-b border-slate-700 text-[10px] font-black text-slate-300 uppercase tracking-widest">{{__('Event Details')}}</th>
                    <th class="py-3 px-5 border-b border-slate-700 text-[10px] font-black text-slate-300 uppercase tracking-widest">{{__('Date Range')}}</th>
                    <th class="py-3 px-5 border-b border-slate-700 text-[10px] font-black text-slate-300 uppercase tracking-widest">{{__('Length')}}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-body">
                @foreach($holidays as $key => $item)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="py-4 px-5">
                        <div class="font-black text-[13px] text-slate-800 uppercase tracking-tight">{{ $item->title }}</div>
                        @if($item->description)
                            <div class="text-[11px] text-slate-500 mt-1 truncate max-w-md font-semibold">{{ $item->description }}</div>
                        @endif
                    </td>
                    <td class="py-4 px-5">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-[11px] font-bold border border-indigo-100 uppercase tracking-widest">
                                <span class="material-symbols-outlined !text-[14px]">calendar_today</span>
                                {{ \Carbon\Carbon::parse($item->start_date)->format('M d, Y') }}
                            </div>
                            @if($item->end_date && $item->end_date != $item->start_date)
                                <span class="material-symbols-outlined text-slate-400 !text-[14px]">arrow_right_alt</span>
                                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-100 uppercase tracking-widest">
                                    <span class="material-symbols-outlined !text-[14px]">calendar_month</span>
                                    {{ \Carbon\Carbon::parse($item->end_date)->format('M d, Y') }}
                                </div>
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-5">
                        @if($item->end_date && $item->end_date != $item->start_date)
                            @php
                                $d1 = \Carbon\Carbon::parse($item->start_date);
                                $d2 = \Carbon\Carbon::parse($item->end_date);
                                $diff = $d1->diffInDays($d2) + 1;
                            @endphp
                            <span class="text-[11px] font-black text-secondary bg-secondary/10 px-2.5 py-1 rounded uppercase">{{ $diff }} Days</span>
                        @else
                            <span class="text-[11px] font-black text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded uppercase border border-emerald-100">Same Day</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if(count($holidays) == 0)
                <tr>
                    <td colspan="3" class="py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined !text-4xl text-slate-300">calendar_add_on</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-700 font-headline uppercase tracking-widest">No Holidays Scheduled</h3>
                            <p class="text-xs font-bold text-slate-400 mt-1 uppercase">Your active academic calendar is currently empty.</p>
                        </div>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
