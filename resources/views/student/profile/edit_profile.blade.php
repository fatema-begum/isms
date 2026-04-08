@extends('student.student_master')
@section('student')

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Settings Center</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Update Profile</h2>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('student.profile.view') }}" class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-slate-400 group hover:bg-slate-50 transition-all duration-300">
             <span class="material-symbols-outlined !text-2xl group-hover:-translate-x-1 transition-transform">undo</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-10 pb-12">
    
    <!-- Left Column: Image Update & Security -->
    <div class="xl:col-span-4 space-y-8 animate-in slide-in-from-left-8 duration-700">
        
        <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-10 text-center">
                <div class="relative w-48 h-48 mx-auto group">
                    <img id="showImage" src="{{(!empty($student->student_image) ? url('upload/student_image/'.$student->student_image) : url('upload/default-image.png'))}}" class="w-full h-full object-cover rounded-[2.5rem] border-4 border-slate-50 shadow-2xl transition-all duration-500 group-hover:brightness-50" alt="Student Profile">
                    <label for="student_image" class="absolute inset-0 flex flex-col items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-white !text-4xl">upload_file</span>
                        <span class="text-[9px] font-black text-white px-3 py-1 bg-white/10 rounded-full mt-2 uppercase tracking-widest backdrop-blur-sm">Click to Upload</span>
                        <input type="file" name="student_image" id="student_image" class="hidden">
                    </label>
                </div>
                <div class="mt-8">
                    <h3 class="text-xl font-black text-slate-800 font-headline uppercase italic tracking-tighter leading-none">Identity Headshot</h3>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-3 leading-relaxed">Accepted formats are PNG, JPG or JPEG. Max size: 2MB</p>
                </div>
            </div>

            <!-- Security Update (Compact) -->
            <div class="mt-8 bg-slate-900 rounded-[2.5rem] p-10 text-white overflow-hidden relative">
                <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-secondary/10 rounded-full blur-2xl"></div>
                
                <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest mb-8 flex items-center gap-3">
                    <span class="w-5 h-5 bg-white/5 rounded-lg flex items-center justify-center border border-white/10">
                        <span class="material-symbols-outlined !text-xs text-secondary">lock</span>
                    </span>
                    Change Password
                </h3>

                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 block pl-1">Current Password</label>
                        <input type="password" name="oldpassword" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-sm font-bold text-white outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary/50 transition-all placeholder:text-white/20">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 block pl-1">New Password</label>
                        <input type="password" name="password" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-sm font-bold text-white outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary/50 transition-all placeholder:text-white/20">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 block pl-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-sm font-bold text-white outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary/50 transition-all placeholder:text-white/20">
                    </div>
                </div>

                <div class="mt-10">
                    <button type="submit" form="passwordForm" class="w-full py-4 bg-secondary text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.25em] shadow-xl shadow-secondary/20 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                         <span class="material-symbols-outlined !text-lg text-white/50">security</span>
                         Save Credentials
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Right Column: Personal Information Form -->
    <div class="xl:col-span-8 space-y-8 animate-in slide-in-from-right-8 duration-700">
        
        <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-secondary">
                         <span class="material-symbols-outlined !text-2xl">manage_accounts</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight font-headline italic">Identity Management</h3>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Personal Scholastic Record</p>
                    </div>
                </div>

                <div class="p-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                        
                        <!-- Col 1 -->
                        <div class="space-y-6">
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Full Scholastic Name</label>
                                <input type="text" name="student_name" value="{{ $student->student_name }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm">
                            </div>
                            
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Email Identifier</label>
                                <input type="email" name="email" value="{{ Auth::user()->email }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm">
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Primary Contact Number</label>
                                <input type="text" name="student_phone" value="{{ $student->father_phone_number }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm">
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Biological Sex</label>
                                <select name="gender" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm appearance-none">
                                    <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ $student->gender == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Col 2 -->
                        <div class="space-y-6">
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Date of Birth</label>
                                <input type="date" name="dob" value="{{ $student->date_of_birth }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm">
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Blood Group Category</label>
                                <select name="blood_group" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm appearance-none">
                                    <option value="A+" {{ $student->blood_group == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ $student->blood_group == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ $student->blood_group == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ $student->blood_group == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="O+" {{ $student->blood_group == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ $student->blood_group == 'O-' ? 'selected' : '' }}>O-</option>
                                    <option value="AB+" {{ $student->blood_group == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ $student->blood_group == 'AB-' ? 'selected' : '' }}>AB-</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block pl-1">Residential Address</label>
                                <textarea name="address" rows="3" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm resize-none">{{ $student->present_address }}</textarea>
                            </div>
                        </div>

                    </div>

                    <div class="mt-12 flex justify-end">
                        <button type="submit" class="px-10 py-4 bg-primary text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.25em] shadow-xl shadow-primary/20 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center justify-center gap-3 group active:scale-95 duration-300">
                             <span class="material-symbols-outlined !text-lg text-white/50 group-hover:rotate-12 transition-transform">cloud_upload</span>
                             Sync Student Data
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Hidden Form for Password to keep separate data handling if needed -->
        <form id="passwordForm" action="{{ route('student.password.update') }}" method="POST" class="hidden">
            @csrf
        </form>

    </div>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('#student_image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });
</script>

@endsection
