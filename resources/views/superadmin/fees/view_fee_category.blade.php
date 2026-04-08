@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Fee Configuration</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Institutional Fee Categories')}}</h2>
    </div>
    <a href="{{ route('superadmin.add.fee.category') }}" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-6 rounded-xl text-sm font-bold transition-all shadow-lg flex items-center justify-center gap-2 group">
        <span class="material-symbols-outlined !text-[18px] group-hover:scale-110 transition-transform">add_circle</span> {{__('Create Category')}}
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="p-0 overflow-x-auto no-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-4 px-6 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">SL</th>
                    <th class="py-4 px-6 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Category Name</th>
                    <th class="py-4 px-6 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-right">Created At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($allData as $index => $fee)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="py-4 px-6">
                        <span class="w-6 h-6 rounded bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-black">{{ $index + 1 }}</span>
                    </td>
                    <td class="py-4 px-6">
                        <span class="font-bold text-sm text-slate-800">{{ $fee->name }}</span>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <span class="text-xs font-semibold text-slate-400">{{ $fee->created_at->format('d M, Y') }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
