@extends('student.student_master')
@section('student')

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Financial Center</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Fees & Payments</h2>
    </div>
    
    <div class="flex items-center gap-4">
        <div class="flex flex-col text-right">
             <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Student ID: {{ $student->student_id }}</p>
             <p class="text-xs font-black text-secondary uppercase mt-1 tracking-tight italic">Secure Portal</p>
        </div>
        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-secondary group hover:bg-secondary hover:text-white transition-all duration-500">
             <span class="material-symbols-outlined !text-2xl">account_balance_wallet</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-10 pb-12">
    
    <!-- Left Column: Summary & Payable -->
    <div class="xl:col-span-4 space-y-8 animate-in slide-in-from-left-8 duration-700">
        
        <!-- Summary Card -->
        <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-secondary/20 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>
            
            <div class="relative z-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Current Financial Status</p>
                
                <div class="space-y-6">
                    <div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Total Payable</span>
                        <h3 class="text-4xl font-black font-headline italic leading-none">৳{{ number_format($totalPayable, 2) }}</h3>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 pt-6 border-t border-white/10">
                        <div>
                            <span class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest block mb-1">Total Paid</span>
                            <span class="text-xl font-black font-headline italic text-emerald-400">৳{{ number_format($totalPaid, 2) }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-error uppercase tracking-widest block mb-1">Total Due</span>
                            <span class="text-xl font-black font-headline italic text-error">৳{{ number_format($totalDue, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    @if($totalDue > 0)
                        <button class="w-full py-4 bg-secondary text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-secondary/20 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                            <span class="material-symbols-outlined !text-lg text-white/50">nest_remote_comfort_sensor</span>
                            Process Payment Now
                        </button>
                    @else
                        <div class="py-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center gap-3">
                             <span class="material-symbols-outlined !text-lg">verified</span>
                             <span class="text-[10px] font-black uppercase tracking-widest">Accounts Cleared</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Applicable Fees (Current Class) -->
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 p-8">
            <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                Standard Class Fees
            </h3>
            
            <div class="space-y-4">
                @forelse($feeAmounts as $fee)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50/50 border border-slate-100 group hover:border-secondary/20 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 group-hover:text-secondary group-hover:rotate-12 transition-all">
                                <span class="material-symbols-outlined !text-xl">local_atm</span>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-black text-slate-800 uppercase tracking-tight">{{ $fee->category->name }}</h4>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">Per Session</p>
                            </div>
                        </div>
                        <span class="text-sm font-black text-slate-800 font-headline italic">৳{{ number_format($fee->amount, 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-10 opacity-50">
                        <p class="text-[10px] font-black uppercase tracking-widest">No fee charts found.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Right Column: Payment History -->
    <div class="xl:col-span-8 space-y-8 animate-in slide-in-from-right-8 duration-700">
        
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden min-h-[600px]">
            <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-slate-400">
                         <span class="material-symbols-outlined !text-2xl">history</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight font-headline italic">Transaction Logs</h3>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Verified Payment Records</p>
                    </div>
                </div>
                <div>
                     <span class="px-4 py-1.5 bg-white border border-slate-200 rounded-full text-[10px] font-black text-slate-400 uppercase tracking-widest italic animate-pulse">Real-time sync</span>
                </div>
            </div>

            <div class="p-0 overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Particulars</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-center">Amount Info</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-center">Balance</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-right">Reference</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-body">
                        @forelse($paymentHistory as $payment)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-50 flex flex-col items-center justify-center text-slate-400 border border-slate-100 shrink-0">
                                             <span class="text-[9px] font-black uppercase leading-none">{{ \Carbon\Carbon::parse($payment->date)->format('M') }}</span>
                                             <span class="text-xs font-black leading-none mt-1">{{ \Carbon\Carbon::parse($payment->date)->format('d') }}</span>
                                        </div>
                                        <div>
                                            <h4 class="text-[13px] font-black text-slate-800 uppercase tracking-tight group-hover:text-secondary transition-colors">{{ $payment->category->name }}</h4>
                                            @if($payment->month)
                                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">Installment: {{ $payment->month }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <div class="flex flex-col items-center gap-1.5">
                                         <span class="text-sm font-black text-slate-800 italic font-headline">৳{{ number_format($payment->paid_amount, 2) }}</span>
                                         <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 text-[8px] font-black uppercase rounded-full border border-emerald-100">Payment Processed</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    @if($payment->due_amount > 0)
                                        <span class="text-sm font-black text-error italic font-headline">৳{{ number_format($payment->due_amount, 2) }} Due</span>
                                    @else
                                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest italic border border-emerald-100">Full Payment</span>
                                    @endif
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <p class="text-[10px] font-black text-slate-800 uppercase tracking-tighter italic">REC-{{ strtoupper(uniqid()) }}</p>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">ID: #{{ $payment->id }}</p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-32 px-8 text-center">
                                    <div class="flex flex-col items-center justify-center grayscale opacity-50">
                                        <span class="material-symbols-outlined !text-6xl text-slate-300 mb-4 animate-bounce">history_toggle_off</span>
                                        <h3 class="text-base font-black text-slate-700 uppercase tracking-widest font-headline italic">No Transactions Found</h3>
                                        <p class="text-xs font-bold text-slate-400 mt-1 uppercase max-w-xs mx-auto leading-relaxed">You haven't made any payments in this academic term yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Information Disclaimer -->
            <div class="p-8 border-t border-slate-50 bg-slate-50/20">
                <div class="flex items-start gap-4">
                    <span class="material-symbols-outlined text-secondary animate-pulse !text-xl">shield_person</span>
                    <div>
                        <p class="text-[10px] font-black text-slate-800 uppercase tracking-widest mb-1.5 italic">Security Note</p>
                        <p class="text-[9px] font-medium text-slate-500 leading-relaxed uppercase tracking-tight">Payments are processed securely via SSL-encrypted gateways. For physical receipts or bank deposit verification, please visit the accounts department with your digital reference code.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
