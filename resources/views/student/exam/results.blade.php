@extends('student.student_master')
@section('student')

<div class="mb-10 flex flex-col xl:flex-row xl:items-end justify-between gap-8 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Analytics</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Performance Records</h2>
    </div>
    
    <div class="flex flex-col md:flex-row items-start md:items-center gap-6 bg-white/50 backdrop-blur-xl p-4 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-primary">
                 <span class="material-symbols-outlined !text-2xl group-hover:scale-110 transition-transform">filter_list</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">History Filter</p>
                <p class="text-xs font-black text-primary uppercase mt-1 tracking-tight italic">Switch Session</p>
            </div>
        </div>

        <form action="{{ route('student.exam.results') }}" method="GET" id="sessionFilterForm" class="flex items-center gap-2">
            <select name="session_id" onchange="document.getElementById('sessionFilterForm').submit()" class="bg-white border border-slate-200 rounded-2xl px-6 py-3.5 text-[10px] font-black uppercase tracking-widest text-slate-700 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all shadow-sm min-w-[220px] appearance-none cursor-pointer">
                <option value="">All Academic Sessions</option>
                @foreach($allSessions as $session)
                    <option value="{{ $session->id }}" {{ request()->session_id == $session->id ? 'selected' : '' }}>{{ $session->session_name }}</option>
                @endforeach
            </select>
            <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary pointer-events-none -ml-12 relative z-10">
                 <span class="material-symbols-outlined !text-lg">unfold_more</span>
            </div>
        </form>
    </div>
</div>

<div class="space-y-10 pb-12">
    @forelse($promotions as $promo)
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden animate-in slide-in-from-bottom-8 duration-700">
            <!-- Session Header -->
            <div class="bg-slate-50/50 px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-slate-400 group-hover:text-primary transition-colors">
                        <span class="material-symbols-outlined !text-2xl">folder_special</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight font-headline">{{ $promo->academicSession->session_name }}</h3>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-0.5 italic">
                            Class: {{ $promo->promotionToClass->class_name }} <span class="mx-2 text-slate-200">|</span> Section: {{ $promo->promotionToSection->section_name }}
                        </p>
                    </div>
                </div>
                <div>
                     <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full text-[10px] font-black uppercase tracking-widest leading-none italic">Academic Promotion Successful</span>
                </div>
            </div>

            <!-- Exams Grid -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($allExam as $exam)
                        <div class="p-6 rounded-3xl border border-slate-100 bg-slate-50/30 group hover:border-secondary/20 hover:bg-white hover:shadow-lg transition-all duration-500 relative overflow-hidden">
                            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-secondary/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                            
                            <div class="relative z-10">
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Assessment</span>
                                <h4 class="text-base font-black text-slate-800 uppercase tracking-tight mb-6 group-hover:text-secondary transition-colors">{{ $exam->exam_name }}</h4>
                                
                                <form action="{{ route('student.report.card.post') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="promotion_id" value="{{ $promo->id }}">
                                    <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                                    
                                    <button type="submit" class="w-full flex items-center justify-between px-5 py-3.5 bg-white border border-slate-200 rounded-2xl group-hover:bg-secondary group-hover:border-secondary transition-all duration-300">
                                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-600 group-hover:text-white leading-none">View Report Card</span>
                                        <span class="material-symbols-outlined !text-[14px] text-slate-400 group-hover:text-white group-hover:translate-x-1 transition-all">arrow_forward</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="py-24 flex flex-col items-center justify-center text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-200 animate-in zoom-in-95 duration-700">
            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-6 text-slate-300">
                <span class="material-symbols-outlined !text-5xl">history_edu</span>
            </div>
            <h3 class="text-xl font-black text-slate-700 uppercase tracking-widest font-headline">No Performance Data Found</h3>
            <p class="text-sm font-bold text-slate-400 mt-2 max-w-sm uppercase tracking-tight">We couldn't find any historical exam records or active enrollments for your profile.</p>
        </div>
    @endforelse
</div>

@endsection
