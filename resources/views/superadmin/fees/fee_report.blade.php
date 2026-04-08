@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Accounts Audit</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Institutional Fees Report')}}</h2>
    </div>
    @if(isset($reportData) && count($reportData) > 0)
    <button onclick="window.print()" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-6 rounded-xl text-sm font-bold transition-all shadow-lg flex items-center justify-center gap-2 group">
        <span class="material-symbols-outlined !text-[18px] group-hover:scale-110 transition-transform">print</span> {{__('Print Audit Report')}}
    </button>
    @endif
</div>

<!-- Selection Filter Card -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8 no-print">
    <div class="p-5">
        <form method="post" action="{{ route('superadmin.fees.report') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Session')}} <span class="text-error">*</span></label>
                    <select required name="session_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Select Session--</option>
                        @foreach($sessions as $session)
                        <option value="{{$session->id}}" {{ isset($request) && $request->session_id == $session->id ? 'selected' : '' }}>{{$session->session_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class')}} <span class="text-error">*</span></label>
                    <select required name="class_id" id="class_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Class--</option>
                        @foreach($classes as $class)
                        <option value="{{$class->id}}" {{ isset($request) && $request->class_id == $class->id ? 'selected' : '' }}>{{$class->class_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Fee Category')}}</label>
                    <select name="fee_category_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--All Categories--</option>
                        @foreach($category as $cat)
                        <option value="{{$cat->id}}" {{ isset($request) && $request->fee_category_id == $cat->id ? 'selected' : '' }}>{{$cat->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Month')}}</label>
                    <select name="month" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Choose--</option>
                        @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $month)
                        <option value="{{$month}}" {{ isset($request) && $request->month == $month ? 'selected' : '' }}>{{$month}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined !text-[18px]">analytics</span> {{__('Generate Audit')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($reportData))
    <div id="printable-area" class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8 mb-10 overflow-hidden min-h-[800px]">
        <!-- Institution Header -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-6 mb-8">
            <div class="flex items-center gap-5">
                <div class="p-3 bg-primary rounded-2xl shadow-lg ring-4 ring-primary/10">
                    <span class="material-symbols-outlined !text-4xl text-white">account_balance</span>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-slate-900 uppercase font-headline tracking-widest leading-none mb-1">{{ \App\Models\SiteSetting::first()->institution_name ?? 'ISMS Institution' }}</h1>
                    <p class="text-[10px] font-bold text-slate-500 tracking-[0.2em] uppercase">{{ \App\Models\SiteSetting::first()->address ?? 'Institution Address' }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-black uppercase tracking-widest text-[#0F4C81] mb-1">Financial Audit</div>
                <div class="text-xl font-extrabold text-slate-800 leading-none">#FEE-{{ date('Ymd') }}</div>
            </div>
        </div>

        <!-- Audit Summary info -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest mb-1">Total Fee Collected</p>
                <h4 class="text-lg font-black text-emerald-900">৳{{ $reportData->sum('paid_amount') }}</h4>
            </div>
            <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                <p class="text-[9px] font-black text-indigo-600 uppercase tracking-widest mb-1">Total Scholarship</p>
                <h4 class="text-lg font-black text-indigo-900">৳{{ $reportData->sum('scholarship_amount') }}</h4>
            </div>
            <div class="bg-orange-50 rounded-xl p-4 border border-orange-100">
                <p class="text-[9px] font-black text-orange-600 uppercase tracking-widest mb-1">Total Discounts</p>
                <h4 class="text-lg font-black text-orange-900">৳{{ $reportData->sum('discount_amount') }}</h4>
            </div>
            <div class="bg-error/5 rounded-xl p-4 border border-error/10">
                <p class="text-[9px] font-black text-error uppercase tracking-widest mb-1">Total Due</p>
                <h4 class="text-lg font-black text-error">৳{{ $reportData->sum('due_amount') }}</h4>
            </div>
        </div>

        <!-- Data Table -->
        <div class="w-full">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-900 text-white font-headline">
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-left uppercase tracking-widest">Student</th>
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-center uppercase tracking-widest">Category</th>
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-center uppercase tracking-widest">Basic</th>
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-center uppercase tracking-widest">Less (D/S)</th>
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-center uppercase tracking-widest">Net Payable</th>
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-center uppercase tracking-widest">Paid</th>
                        <th class="py-3 px-4 border border-slate-700 text-xs font-bold text-center uppercase tracking-widest font-black">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($reportData as $fee)
                    <tr class="text-slate-800 text-sm hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4 border border-slate-200 font-bold leading-tight">
                            {{ $fee->student->student_name }}<br>
                            <span class="text-[10px] text-slate-500 font-bold">ID: {{ $fee->student->student_id }}</span>
                        </td>
                        <td class="py-3 px-4 border border-slate-200 text-center font-semibold text-xs">{{ $fee->category->name }}</td>
                        <td class="py-3 px-4 border border-slate-200 text-center font-extrabold text-xs">৳{{ $fee->fee_amount }}</td>
                        <td class="py-3 px-4 border border-slate-200 text-center font-bold text-error text-xs">
                           - ৳{{ $fee->discount_amount + $fee->scholarship_amount }}
                        </td>
                        <td class="py-3 px-4 border border-slate-200 text-center font-black text-xs">৳{{ $fee->total_amount }}</td>
                        <td class="py-3 px-4 border border-slate-200 text-center font-black text-emerald-700 text-xs">৳{{ $fee->paid_amount }}</td>
                        <td class="py-3 px-4 border border-slate-200 text-center">
                            @if($fee->due_amount <= 0)
                                <span class="bg-emerald-500 text-white py-0.5 px-3 rounded-full text-[9px] font-black uppercase tracking-tighter">Full Paid</span>
                            @else
                                <span class="bg-error text-white py-0.5 px-3 rounded-full text-[9px] font-black uppercase tracking-tighter">Due: ৳{{ $fee->due_amount }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="mt-20 flex justify-between px-10 no-print">
            <div class="text-center pt-2 border-t border-slate-400 w-40">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Accountant</span>
            </div>
            <div class="text-center pt-2 border-t border-slate-400 w-40">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Headmaster</span>
            </div>
        </div>
    </div>
@endif

<style>
    @media print {
        body * { visibility: hidden; }
        #printable-area, #printable-area * { visibility: visible; }
        #printable-area { position: absolute; left: 0; top: 0; width: 100%; border: none; }
        .no-print { display: none !important; }
        @page { size: portrait; margin: 10mm; }
    }
</style>

@endsection
