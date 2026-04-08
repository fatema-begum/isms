@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Student Management</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Student Admission')}}</h2>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="p-6 border-b border-slate-50 bg-slate-50/50">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined !text-lg">person_add</span>
            </div>
            <div>
                <h3 class="text-base font-bold font-headline text-slate-800">New Registration Form</h3>
                <p class="text-[11px] font-medium text-slate-500">Fields marked with an asterisk (<span class="text-error">*</span>) are mandatory.</p>
            </div>
        </div>
    </div>
    
    <div class="p-6 md:p-8">
        <form action="{{ route('superadmin.student.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Academic Information -->
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-secondary rounded-full"></span> Academic Details
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 mb-8 bg-surface-container-lowest p-5 rounded-xl border border-slate-100">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Class <span class="text-error">*</span></label>
                    <select name="class_id" id="class_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Section <span class="text-error">*</span></label>
                    <select name="section_id" id="section_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Select Section</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Admission Date <span class="text-error">*</span></label>
                    <input type="date" name="admission_date" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
            </div>

            <!-- Personal Information -->
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-primary rounded-full"></span> Personal Information
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 mb-8">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Student Name <span class="text-error">*</span></label>
                    <input type="text" name="student_name" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required placeholder="Full Name">
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Student ID <span class="text-error">*</span></label>
                    <input type="text" name="student_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required placeholder="Registration ID">
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Date of Birth <span class="text-error">*</span></label>
                    <input type="date" name="date_of_birth" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Gender <span class="text-error">*</span></label>
                    <select name="gender" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Blood Group <span class="text-error">*</span></label>
                    <select name="blood_group" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Select Group</option>
                        <option>A+</option>
                        <option>A-</option>
                        <option>B+</option>
                        <option>B-</option>
                        <option>AB+</option>
                        <option>AB-</option>
                        <option>O+</option>
                        <option>O-</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Student Image</label>
                    <input type="file" name="student_image" class="w-full bg-white border border-slate-200 rounded-lg py-1.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-primary/5 file:text-primary hover:file:bg-primary/10">
                </div>
            </div>

            <!-- Family & Contact -->
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-tertiary rounded-full"></span> Family & Contact Details
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 mb-8">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Father Name <span class="text-error">*</span></label>
                    <input type="text" name="father_name" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Father Phone <span class="text-error">*</span></label>
                    <input type="text" name="father_phone_number" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
                
                <div class="md:col-span-2 lg:col-span-1">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Mother Name <span class="text-error">*</span></label>
                    <input type="text" name="mother_name" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Mother Phone <span class="text-error">*</span></label>
                    <input type="text" name="mother_phone_number" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Emergency Contact <span class="text-error">*</span></label>
                    <input type="text" name="emergency_contact_name" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required placeholder="Name & Number">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Sibling Information <span class="text-error">*</span></label>
                    <input type="text" name="sibling_information" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required placeholder="N/A if none">
                </div>
                
                <div class="md:col-span-2 lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Present Address <span class="text-error">*</span></label>
                        <input type="text" name="present_address" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Permanent Address <span class="text-error">*</span></label>
                        <input type="text" name="permanent_address" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                    </div>
                </div>
            </div>

            <!-- System Access -->
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-error rounded-full"></span> System Access Credentials
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 mb-8 bg-error/5 p-5 rounded-xl border border-error/10">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Login Username <span class="text-error">*</span></label>
                    <input type="text" name="username" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-error/20 focus:border-error/50 shadow-sm" required placeholder="User unique ID">
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Email Address</label>
                    <input type="email" name="email" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-error/20 focus:border-error/50 shadow-sm" placeholder="student@email.com">
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Login Password <span class="text-error">*</span></label>
                    <input type="password" name="password" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-error/20 focus:border-error/50 shadow-sm" required placeholder="••••••••">
                </div>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-6 flex justify-end">
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white px-8 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2 w-full md:w-auto">
                    <span class="material-symbols-outlined !text-[18px]">how_to_reg</span> Complete Registration
                </button>
            </div>
        </form>
    </div>
</div>

@endsection