@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Student Management</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Student Profile</h2>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('superadmin.student.edit', $student->id) }}" class="text-sm font-bold text-white transition-colors flex items-center gap-2 bg-primary hover:bg-[#0F4C81] px-5 py-2.5 rounded-lg shadow-sm">
            <span class="material-symbols-outlined !text-[18px]">edit</span> Edit Profile
        </a>
        <a href="{{ route('superadmin.all.student') }}" class="text-sm font-bold text-slate-500 hover:text-primary transition-colors flex items-center gap-1 bg-white px-3 py-2.5 rounded-lg outline-none border border-slate-200 shadow-sm">
            <span class="material-symbols-outlined !text-[16px]">arrow_back</span> Back
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- Profile Overview Card -->
    <div class="xl:col-span-1 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden relative">
            <div class="h-24 bg-gradient-to-r from-primary/80 to-secondary/80"></div>
            
            <div class="px-6 pb-6 relative flex flex-col items-center">
                <div class="w-24 h-24 rounded-full border-4 border-white shadow-md overflow-hidden bg-white -mt-12 mb-4 relative">
                    <img src="{{ !empty($student->student_image) ? asset('upload/student_image/' . $student->student_image) : asset('upload/default-image.png') }}" class="w-full h-full object-cover">
                </div>
                
                <h3 class="text-lg font-bold font-headline text-slate-800 text-center">{{ $student->student_name ?? 'N/A' }}</h3>
                <p class="text-[13px] font-bold text-primary uppercase tracking-wide text-center mb-1">ID: {{ $student->student_id ?? 'N/A' }}</p>
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="text-xs font-semibold text-slate-500">Class: {{ $promotion->promotionToClass->class_name ?? 'N/A' }}</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                    <span class="text-xs font-bold text-slate-700">Section: {{ $promotion->promotionToSection->section_name ?? 'N/A' }}</span>
                </div>
                
                <div class="w-full py-4 border-t border-slate-100 flex justify-around">
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</p>
                        @if($promotion && $promotion->status == 'active')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-success/10 text-success uppercase tracking-widest">Active</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-error/10 text-error uppercase tracking-widest">Inactive</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Detailed Tabs / Data -->
    <div class="xl:col-span-2 space-y-6">
        
        <!-- Private Details -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-secondary">badge</span>
                    Personal Information
                </h3>
            </div>
            <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                <!-- Data Row -->
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Gender</p>
                    <p class="text-[13px] font-bold text-slate-700 capitalize">{{ $student->gender ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Date of Birth</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->date_of_birth ? date('d M, Y', strtotime($student->date_of_birth)) : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Blood Group</p>
                    <p class="text-[13px] font-bold text-error bg-error/5 w-max px-2 py-0.5 rounded uppercase">{{ $student->blood_group ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Admission Date</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->admission_date ? date('d M, Y', strtotime($student->admission_date)) : 'N/A' }}</p>
                </div>

                <div class="border-t border-dashed border-slate-200 pt-4 md:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Present Address</p>
                    <p class="text-[13px] font-semibold text-slate-600">{{ $student->present_address ?: 'N/A' }}</p>
                </div>
                <div class="border-t border-dashed border-slate-200 pt-4 md:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Permanent Address</p>
                    <p class="text-[13px] font-semibold text-slate-600">{{ $student->permanent_address ?: 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Academic/Professional Details -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-tertiary">family_restroom</span>
                    Guardian & Contact Information
                </h3>
            </div>
            <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                <!-- Data Row -->
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Father's Name</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->father_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Father's Phone Number</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->father_phone_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Mother's Name</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->mother_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Mother's Phone Number</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->mother_phone_number ?? 'N/A' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Emergency Contact (Name/Phone)</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $student->emergency_contact_name ?? 'N/A' }}</p>
                </div>
                @if(!empty($student->sibling_information))
                <div class="md:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Sibling Information</p>
                    <p class="text-[13px] font-semibold text-slate-600">{{ $student->sibling_information }}</p>
                </div>
                @endif
                
                <div class="border-t border-dashed border-slate-200 pt-4 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">System Username</p>
                        <p class="text-[13px] font-bold text-slate-700">{{ $user->username ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">System Email Account</p>
                        <p class="text-[13px] font-bold text-slate-700">{{ $user->email ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
