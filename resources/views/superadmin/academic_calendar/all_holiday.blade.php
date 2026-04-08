@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Calendar</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('All Holidays')}}</h2>
    </div>
    <div>
        <a href="{{ route('superadmin.add.holiday') }}" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined !text-[18px]">add</span> {{__('Add Holiday')}}
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-primary">event_note</span>
            <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Holiday List')}}</h3>
        </div>
    </div>
    
    <div class="p-0 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{__('Title')}}</th>
                    <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{__('Start Date')}}</th>
                    <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{__('End Date')}}</th>
                    <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{__('Status')}}</th>
                    <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest w-28">{{__('Action')}}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($holidays as $key => $item)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="py-4 px-5">
                        <div class="font-bold text-[13px] text-slate-800">{{ $item->title }}</div>
                        @if($item->description)
                            <div class="text-[11px] text-slate-500 mt-1 truncate max-w-xs">{{ $item->description }}</div>
                        @endif
                    </td>
                    <td class="py-4 px-5">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">
                            <span class="material-symbols-outlined !text-[14px]">calendar_today</span>
                            {{ \Carbon\Carbon::parse($item->start_date)->format('d M Y') }}
                        </div>
                    </td>
                    <td class="py-4 px-5">
                        @if($item->end_date)
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
                                <span class="material-symbols-outlined !text-[14px]">calendar_month</span>
                                {{ \Carbon\Carbon::parse($item->end_date)->format('d M Y') }}
                            </div>
                        @else
                            <span class="text-xs font-semibold text-slate-400">Same Day</span>
                        @endif
                    </td>
                    <td class="py-4 px-5">
                        @if($item->status == 'active')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-extrabold uppercase tracking-wide border border-emerald-200/50">
                                <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-50 text-slate-500 text-[10px] font-extrabold uppercase tracking-wide border border-slate-200">
                                <span class="w-1 h-1 rounded-full bg-slate-400"></span> Inactive
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-5 align-middle">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('superadmin.edit.holiday', $item->id) }}" class="w-8 h-8 rounded-lg bg-indigo-50 fill-indigo-500 hover:bg-indigo-500 hover:fill-white text-indigo-500 hover:text-white transition-all shadow-sm flex items-center justify-center">
                                <span class="material-symbols-outlined !text-[16px]">edit</span>
                            </a>
                            <form action="{{ route('superadmin.delete.holiday', $item->id) }}" method="post" onsubmit="return confirm('Are you sure you want to delete this holiday?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 fill-red-500 hover:bg-error hover:fill-white text-error hover:text-white transition-all shadow-sm flex items-center justify-center">
                                    <span class="material-symbols-outlined !text-[16px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if(count($holidays) == 0)
                <tr>
                    <td colspan="5" class="py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                <span class="material-symbols-outlined !text-3xl text-slate-300">calendar_add_on</span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-700">No Holidays Found</h3>
                            <p class="text-xs text-slate-500 mt-1">There are no holidays added to the academic calendar yet.</p>
                        </div>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
