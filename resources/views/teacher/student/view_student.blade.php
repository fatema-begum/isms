@extends('teacher.admin_master')
@section('teacher')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Student Profiler</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Academic Profile</h2>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('teacher.all.student') }}" class="text-sm font-bold text-slate-500 hover:text-primary transition-colors flex items-center gap-1 bg-white px-3 py-2.5 rounded-lg outline-none border border-slate-200 shadow-sm uppercase tracking-tighter">
            <span class="material-symbols-outlined !text-[16px]">arrow_back</span> Back to Roster
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 animate-in slide-in-from-bottom-8 duration-1000 delay-300">

    <!-- Profile Overview Card -->
    <div class="xl:col-span-1 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden relative group">
            <div class="h-32 bg-gradient-to-br from-slate-900 via-primary to-[#0F4C81] relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 blur-[100px] rounded-full mix-blend-overlay"></div>
            </div>
            
            <div class="px-6 pb-6 relative flex flex-col items-center">
                <div class="w-28 h-28 rounded-full border-4 border-white shadow-xl overflow-hidden bg-white -mt-14 mb-4 relative z-10">
                    <img src="{{ !empty($student->student_image) ? asset('upload/student_image/' . $student->student_image) : asset('upload/default-image.png') }}" class="w-full h-full object-cover">
                </div>
                
                <h3 class="text-xl font-black font-headline text-slate-900 text-center uppercase tracking-tight">{{ $student->student_name ?? 'N/A' }}</h3>
                <p class="text-[14px] font-black text-primary uppercase tracking-[0.2em] text-center mb-1 bg-primary/5 px-3 py-0.5 rounded-full mt-2">ID: {{ $student->student_id ?? 'N/A' }}</p>
                <div class="flex items-center justify-center gap-2 mb-6 mt-2">
                    <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Class: {{ $promotion->promotionToClass->class_name ?? 'N/A' }}</span>
                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                    <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Sec: {{ $promotion->promotionToSection->section_name ?? 'N/A' }}</span>
                </div>
                
                <div class="w-full py-4 border-t border-slate-100 flex justify-around bg-slate-50/50 rounded-xl">
                    <div class="text-center">
                        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1 italic">Status</p>
                        @if($promotion && $promotion->status == 'active')
                            <span class="inline-flex items-center px-3 py-1 rounded bg-emerald-50 text-[11px] font-black text-emerald-600 uppercase tracking-widest border border-emerald-100">Enrolled</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded bg-error/10 text-[11px] font-black text-error uppercase tracking-widest border border-error/20">Inactive</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Detailed Tabs / Data -->
    <div class="xl:col-span-2 space-y-6">
        
        <!-- Personal Details -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-black font-headline text-slate-800 flex items-center gap-2 uppercase tracking-widest">
                    <span class="material-symbols-outlined !text-lg text-primary">badge</span>
                    Personal Information
                </h3>
            </div>
            <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6 font-body">
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Gender</p>
                    <p class="text-[13px] font-black text-slate-800 uppercase tracking-tight">{{ $student->gender ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Date of Birth</p>
                    <p class="text-[13px] font-black text-slate-800 uppercase tracking-tight">{{ $student->date_of_birth ? date('d M, Y', strtotime($student->date_of_birth)) : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Blood Group</p>
                    <p class="text-[13px] font-black text-error bg-error/5 w-max px-2 py-0.5 rounded uppercase">{{ $student->blood_group ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Admission Date</p>
                    <p class="text-[13px] font-black text-slate-800 uppercase tracking-tight">{{ $student->admission_date ? date('d M, Y', strtotime($student->admission_date)) : 'N/A' }}</p>
                </div>

                <div class="border-t border-slate-100 pt-4 md:col-span-2 bg-slate-50/30 p-3 rounded-lg">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Present Address</p>
                    <p class="text-[13px] font-bold text-slate-600">{{ $student->present_address ?: 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Academic/Professional Details -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-black font-headline text-slate-800 flex items-center gap-2 uppercase tracking-widest">
                    <span class="material-symbols-outlined !text-lg text-secondary">family_restroom</span>
                    Emergency & Contact
                </h3>
            </div>
            <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6 font-body">
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Father's Name</p>
                    <p class="text-[13px] font-black text-slate-800 uppercase tracking-tight">{{ $student->father_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Primary Contact (Father)</p>
                    <p class="text-[13px] font-black text-slate-800">{{ $student->father_phone_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5 italic">Mother's Name</p>
                    <p class="text-[13px] font-black text-slate-800 uppercase tracking-tight">{{ $student->mother_name ?? 'N/A' }}</p>
                </div>
                <div class="md:col-span-2 bg-error/5 p-4 rounded-xl border border-error/10 mt-2">
                    <p class="text-[10px] font-extrabold text-error uppercase tracking-widest mb-1.5 italic flex items-center gap-1"><span class="material-symbols-outlined !text-[12px]">medical_services</span> Emergency Contact</p>
                    <p class="text-[14px] font-black text-error uppercase tracking-tight">{{ $student->emergency_contact_name ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
