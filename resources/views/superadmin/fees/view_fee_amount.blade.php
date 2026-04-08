@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Pricing Configuration</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Assigned Fee Amounts')}}</h2>
    </div>
    <a href="{{ route('superadmin.add.fee.amount') }}" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-6 rounded-xl text-sm font-bold transition-all shadow-lg flex items-center justify-center gap-2 group">
        <span class="material-symbols-outlined !text-[18px] group-hover:scale-110 transition-transform">add_circle</span> {{__('Setup Fee Amounts')}}
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="p-0 overflow-x-auto no-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-4 px-6 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">SL</th>
                    <th class="py-4 px-6 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">Fee Category</th>
                    <th class="py-4 px-6 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 divide-dashed">
                @foreach($allData as $index => $fee)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="py-4 px-6 text-center">
                        <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-black mx-auto">{{ $index + 1 }}</span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="bg-primary/5 text-primary py-1 px-4 rounded-full text-sm font-bold border border-primary/10">{{ $fee->category->name }}</span>
                    </td>
                    <td class="py-4 px-6 text-right">
                        {{-- Future edit/detail view --}}
                        <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">Active Rate</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
