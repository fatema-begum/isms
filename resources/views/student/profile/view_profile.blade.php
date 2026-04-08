@extends('student.student_master')
@section('student')

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Identity Card</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Student Profile</h2>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('student.profile.edit') }}" class="px-6 py-3.5 bg-primary text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-primary/20 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center gap-3 active:scale-95 duration-300">
             <span class="material-symbols-outlined !text-xl">edit_square</span>
             <span>Edit Settings</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-10 pb-12">
    
    <!-- Left Column: Primary Identity -->
    <div class="xl:col-span-4 space-y-8 animate-in slide-in-from-left-8 duration-700">
        
        <!-- Profile Main Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-10 text-center relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors duration-700"></div>
            
            <div class="relative z-10">
                <div class="w-40 h-40 mx-auto rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl relative group/img">
                    <img src="{{(!empty($student->student_image) ? url('upload/student_image/'.$student->student_image) : url('upload/default-image.png'))}}" class="w-full h-full object-cover transition-transform duration-700 group-hover/img:scale-110" alt="Student Profile">
                    <div class="absolute inset-0 bg-primary/20 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center">
                         <span class="material-symbols-outlined text-white !text-3xl">photo_camera</span>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-2xl font-black text-slate-800 font-headline uppercase italic tracking-tighter leading-none">{{ $student->student_name }}</h3>
                    <p class="text-[10px] font-black text-primary uppercase tracking-[0.2em] mt-3 bg-primary/5 inline-block px-4 py-1 rounded-full border border-primary/10">Student ID: {{ $student->student_id }}</p>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-3xl border border-slate-100">
                         <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Class</p>
                         <p class="text-sm font-black text-slate-700 uppercase italic">{{ $promotion->promotionToClass->class_name ?? 'N/A' }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-3xl border border-slate-100">
                         <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Section</p>
                         <p class="text-sm font-black text-slate-700 uppercase italic">{{ $promotion->promotionToSection->section_name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Quick Stats -->
        <div class="bg-slate-900 rounded-[2rem] p-8 text-white">
            <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-6">Security Context</h4>
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center border border-white/10">
                         <span class="material-symbols-outlined !text-xl text-emerald-500">verified_user</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-tight">Account Active</p>
                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Linked Student ID: {{ Auth::user()->username }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center border border-white/10">
                         <span class="material-symbols-outlined !text-xl text-blue-500">alternate_email</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-tight">Verified Mail</p>
                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest truncate max-w-[150px]">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column: Personal & Academic Details -->
    <div class="xl:col-span-8 space-y-8 animate-in slide-in-from-right-8 duration-700">
        
        <!-- Details Card -->
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex items-center gap-4">
                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-slate-400">
                     <span class="material-symbols-outlined !text-2xl">person_pin</span>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight font-headline italic">Demographic Data</h3>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Official Student Record</p>
                </div>
            </div>

            <div class="p-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-12">
                    <!-- Column 1 -->
                    <div class="space-y-8">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span> Parent Name
                            </p>
                            <p class="text-sm font-extrabold text-slate-700 uppercase tracking-tight">{{ $student->father_name ?? 'NOT RECORDED' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span> Contact Number
                            </p>
                            <p class="text-sm font-extrabold text-slate-700 tracking-widest">{{ $student->father_phone_number ?? 'NOT RECORDED' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span> Date of Birth
                            </p>
                            <p class="text-sm font-extrabold text-slate-700 uppercase tracking-tight">{{ \Carbon\Carbon::parse($student->date_of_birth)->format('F d, Y') }}</p>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="space-y-8">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span> Gender Identity
                            </p>
                            <p class="text-sm font-extrabold text-slate-700 uppercase tracking-tight">{{ $student->gender ?? 'NOT SPECIFIED' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span> Blood Group
                            </p>
                            <span class="px-3 py-1 bg-error/5 text-error text-xs font-black rounded-lg border border-error/10 uppercase">{{ $student->blood_group ?? 'UNKNOWN' }}</span>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span> Address
                            </p>
                            <p class="text-sm font-extrabold text-slate-700 uppercase tracking-tight leading-relaxed">{{ $student->present_address ?? 'NO ADDRESS RECORDED' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-10 border-t border-slate-50">
                    <div class="bg-primary/5 rounded-[2rem] p-8 border border-primary/10 flex items-center gap-8">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-primary shadow-sm border border-primary/20 shrink-0">
                             <span class="material-symbols-outlined !text-3xl">info</span>
                        </div>
                        <div>
                            <h4 class="text-base font-black text-slate-800 uppercase italic tracking-tighter">Academic Status</h4>
                            <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-tight leading-relaxed">Currently enrolled in the {{ $promotion->promotionToSession->session_name ?? 'Active' }} Academic Session. All data displayed here is synchronized with the institutional central registry.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
