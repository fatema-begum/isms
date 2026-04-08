@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Human Resource</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Employee Profile</h2>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('superadmin.employee.edit', $employee->id) }}" class="text-sm font-bold text-white transition-colors flex items-center gap-2 bg-primary hover:bg-[#0F4C81] px-5 py-2.5 rounded-lg shadow-sm">
            <span class="material-symbols-outlined !text-[18px]">edit</span> Edit Profile
        </a>
        <a href="{{ route('superadmin.all.employee') }}" class="text-sm font-bold text-slate-500 hover:text-primary transition-colors flex items-center gap-1 bg-white px-3 py-2.5 rounded-lg outline-none border border-slate-200 shadow-sm">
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
                    <img src="{{ !empty($employee->emp_image) ? asset('upload/emp_image/' . $employee->emp_image) : asset('upload/default-image.png') }}" class="w-full h-full object-cover">
                </div>
                
                <h3 class="text-lg font-bold font-headline text-slate-800 text-center">{{ $employee->emp_name ?? 'N/A' }}</h3>
                <p class="text-[13px] font-bold text-primary uppercase tracking-wide text-center mb-1">{{ $employee->empToDesignation->designation_name ?? 'N/A' }}</p>
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="text-xs font-semibold text-slate-500">{{ $employee->empToDepartment->department_name ?? 'N/A' }}</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                    <span class="text-xs font-bold text-slate-700 font-mono">ID: {{ $employee->emp_id ?? 'N/A' }}</span>
                </div>
                
                <div class="w-full py-4 border-t border-b border-slate-100 flex justify-around">
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</p>
                        @if($employee->emp_status == 'active')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-success/10 text-success uppercase tracking-widest">Active</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-error/10 text-error uppercase tracking-widest">Inactive</span>
                        @endif
                    </div>
                    <div class="w-px bg-slate-100"></div>
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Type</p>
                        <span class="text-sm font-bold text-slate-700 capitalize">{{ $employee->emp_type ?? 'N/A' }}</span>
                    </div>
                </div>

                @if(!empty($employee->emp_short_bio))
                <div class="w-full pt-4">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-2">Short Bio</p>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $employee->emp_short_bio }}</p>
                </div>
                @endif
            </div>
        </div>

        @if(!empty($employee->emp_document))
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 flex items-center justify-between">
                <div>
                    <h3 class="text-[13px] font-bold text-slate-800">Employment Document</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">View or download verified document</p>
                </div>
                <a href="{{ asset('upload/emp_document/' . $employee->emp_document) }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-50 text-secondary border border-slate-200 flex items-center justify-center hover:bg-secondary hover:text-white hover:border-secondary transition-all">
                    <span class="material-symbols-outlined !text-[20px]">download</span>
                </a>
            </div>
        </div>
        @endif
        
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
                    <p class="text-[13px] font-bold text-slate-700 capitalize">{{ $employee->emp_gender ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Date of Birth</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $employee->emp_date_of_birth ? date('d M, Y', strtotime($employee->emp_date_of_birth)) : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Religion</p>
                    <p class="text-[13px] font-bold text-slate-700 capitalize">{{ $employee->emp_religion ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Phone Number</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $employee->emp_phone ?? 'N/A' }}</p>
                </div>

                <div class="border-t border-dashed border-slate-200 pt-4 md:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Present Address</p>
                    <p class="text-[13px] font-semibold text-slate-600">{{ $employee->emp_present_address ?: 'N/A' }}</p>
                </div>
                <div class="border-t border-dashed border-slate-200 pt-4 md:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Permanent Address</p>
                    <p class="text-[13px] font-semibold text-slate-600">{{ $employee->emp_permanent_address ?: 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Academic/Professional Details -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-tertiary">work</span>
                    Professional & System Data
                </h3>
            </div>
            <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                <!-- Data Row -->
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Qualification</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $employee->emp_qualification ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Job Contract Type</p>
                    <p class="text-[13px] font-bold text-slate-700 capitalize">{{ $employee->emp_job_type ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Joining Date</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $employee->emp_joining_date ? date('d M, Y', strtotime($employee->emp_joining_date)) : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Starting Salary</p>
                    <p class="text-[13px] font-bold text-slate-700">{{ $employee->emp_starting_salary ? 'Tk ' . number_format($employee->emp_starting_salary, 2) : 'N/A' }}</p>
                </div>
                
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
