@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Human Resource</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Edit Employee')}}</h2>
    </div>
    <a href="{{ route('superadmin.all.employee') }}" class="text-sm font-bold text-slate-500 hover:text-primary transition-colors flex items-center gap-1 bg-white px-3 py-1.5 rounded outline-none border border-slate-200 shadow-sm">
        <span class="material-symbols-outlined !text-[16px]">arrow_back</span> Back
    </a>
</div>

<form action="{{ route('superadmin.employee.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Column 1: System Access & Media -->
        <div class="xl:col-span-1 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-primary">manage_accounts</span>
                        System Access
                    </h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Username <span class="text-error">*</span></label>
                        <input type="text" value="{{$user->username ?? ''}}" name="username" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Email Address <span class="text-error">*</span></label>
                        <input type="email" value="{{$user->email ?? ''}}" name="emp_email" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">New Password <span class="text-slate-400 normal-case font-normal">(Leave blank to keep)</span></label>
                        <input type="password" name="password" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm placeholder-slate-300" placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-primary">folder_shared</span>
                        Media & Documents
                    </h3>
                </div>
                
                @if($employee->emp_image)
                <div class="px-5 pt-5 pb-0 flex flex-col items-center">
                    <div class="w-24 h-24 rounded-full border-4 border-slate-50 shadow-sm overflow-hidden mb-3">
                        <img src="{{ asset('upload/emp_image/' . $employee->emp_image) }}" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
                @endif
                
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Update Profile Avatar</label>
                        <input type="file" name="emp_image" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                    </div>
                    
                    @if($employee->emp_document)
                        <div class="pt-2">
                           <a href="{{ asset('upload/emp_document/' . $employee->emp_document) }}" target="_blank" class="text-sm font-bold text-secondary flex items-center gap-1 hover:underline">
                                <span class="material-symbols-outlined !text-[16px]">download</span> View Current Document
                           </a>
                        </div>
                    @endif
                    
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Update Employee Document</label>
                        <input type="file" name="emp_document" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Column 2 & 3: Primary Data -->
        <div class="xl:col-span-2 space-y-6">

            <!-- Personal Details -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-secondary">badge</span>
                        Personal Details
                    </h3>
                </div>
                <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Full Name <span class="text-error">*</span></label>
                        <input type="text" name="emp_name" value="{{ $employee->emp_name }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Gender</label>
                        <select name="emp_gender" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            <option disabled value="">Select Gender</option>
                            <option value="male" {{ $employee->emp_gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $employee->emp_gender == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ $employee->emp_gender == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Date of Birth</label>
                        <input type="date" name="emp_date_of_birth" value="{{ $employee->emp_date_of_birth }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Religion</label>
                        <input type="text" name="emp_religion" value="{{ $employee->emp_religion }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Phone Number</label>
                        <input type="text" name="emp_phone" value="{{ $employee->emp_phone }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Short Bio</label>
                        <textarea name="emp_short_bio" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm min-h-[80px]" rows="3">{{ $employee->emp_short_bio }}</textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Present Address</label>
                        <textarea name="emp_present_address" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm min-h-[60px]">{{ $employee->emp_present_address }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Permanent Address</label>
                        <textarea name="emp_permanent_address" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm min-h-[60px]">{{ $employee->emp_permanent_address }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Professional Details -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold font-headline text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined !text-lg text-tertiary">work</span>
                        Employment Details
                    </h3>
                </div>
                <div class="p-5 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Employee ID <span class="text-error">*</span></label>
                        <input type="text" name="emp_id" value="{{ $employee->emp_id }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm font-mono uppercase" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Qualification</label>
                        <input type="text" name="emp_qualification" value="{{ $employee->emp_qualification }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Department</label>
                        <select name="emp_department_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            <option disabled value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ $employee->emp_department_id == $department->id ? 'selected' : '' }}>{{ $department->department_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Designation</label>
                        <select name="emp_designation_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            <option disabled value="">Select Designation</option>
                            @foreach($designations as $designation)
                                <option value="{{ $designation->id }}" {{ $employee->emp_designation_id == $designation->id ? 'selected' : '' }}>{{ $designation->designation_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Employee Category</label>
                        <select name="emp_type" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            <option disabled value="">Select Category</option>
                            <option value="staff" {{ $employee->emp_type == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="teacher" {{ $employee->emp_type == 'teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="admin" {{ $employee->emp_type == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Job Contract Type</label>
                        <select name="emp_job_type" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            <option disabled value="">Select Contract Type</option>
                            <option value="full time" {{ $employee->emp_job_type == 'full time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part time" {{ $employee->emp_job_type == 'part time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ $employee->emp_job_type == 'contract' ? 'selected' : '' }}>Contract</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Joining Date</label>
                        <input type="date" name="emp_joining_date" value="{{ $employee->emp_joining_date }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Starting Salary (Tk)</label>
                        <input type="number" name="emp_starting_salary" value="{{ $employee->emp_starting_salary }}" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" min="0">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Current Status</label>
                        <select name="emp_status" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                            <option value="active" {{ $employee->emp_status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $employee->emp_status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white px-8 py-3 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined !text-[18px]">save_as</span> Save Changes
                </button>
            </div>

        </div>
    </div>
</form>

@endsection