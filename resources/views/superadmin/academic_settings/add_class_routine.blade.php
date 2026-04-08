@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Settings</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Add Class Routine')}}</h2>
    </div>
    <a href="{{ route('superadmin.get.class.routine') }}" class="text-sm font-bold text-slate-500 hover:text-primary transition-colors flex items-center gap-1 bg-white px-3 py-1.5 rounded outline-none border border-slate-200 shadow-sm">
        <span class="material-symbols-outlined !text-[16px]">view_timeline</span> View Routines
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="p-6 border-b border-slate-50 bg-slate-50/50">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined !text-lg">event_available</span>
            </div>
            <div>
                <h3 class="text-base font-bold font-headline text-slate-800">Schedule New Period</h3>
                <p class="text-[11px] font-medium text-slate-500">Fields marked with an asterisk (<span class="text-error">*</span>) are mandatory.</p>
            </div>
        </div>
    </div>
    
    <div class="p-6 md:p-8">
        <form method="POST" action="{{route('superadmin.class.routine.store')}}" enctype="multipart/form-data">
            @csrf
            
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-secondary rounded-full"></span> Target Assignment
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 mb-8 bg-surface-container-lowest p-5 rounded-xl border border-slate-100">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Session <span class="text-error">*</span></label>
                    <select name="session_id" id="session_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option disabled selected value="">Choose...</option>
                        @foreach ($acSession as $session)
                            <option value="{{$session->id}}">{{$session->session_name}}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Class <span class="text-error">*</span></label>
                    <select name="class_id" id="class_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option disabled selected value="">Choose...</option>
                        @foreach ($acClass as $class)
                            <option value="{{$class->id}}">{{$class->class_name}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Section</label>
                    <select name="section_id" id="section_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                        <option disabled selected value="">Choose...</option>
                    </select>
                </div>
            </div>

            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-primary rounded-full"></span> Subject & Instructor
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5 mb-8">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Subject <span class="text-error">*</span></label>
                    <select name="subject_id" id="subject_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option disabled selected value="">Choose...</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Subject Teacher <span class="text-error">*</span></label>
                    <select name="teacher_id" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Choose...</option>
                        @foreach ($allTeacher as $item)
                        <option value="{{$item->id}}">{{$item->emp_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-tertiary rounded-full"></span> Time & Location
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-x-5 gap-y-5 mb-8 bg-slate-50/50 p-5 rounded-xl border border-slate-100">
                <div class="lg:col-span-1">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Week Day <span class="text-error">*</span></label>
                    <select name="class_day" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Choose...</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                    </select>
                </div>

                <div class="lg:col-span-1">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Period No <span class="text-error">*</span></label>
                    <select name="period_no" id="current_session" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                        <option value="">Choose...</option>
                        <option value="1">1</option><option value="2">2</option>
                        <option value="3">3</option><option value="4">4</option>
                        <option value="5">5</option><option value="6">6</option>
                        <option value="7">7</option><option value="8">8</option>
                        <option value="9">9</option><option value="10">10</option>
                    </select>
                </div>

                <div class="lg:col-span-1">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Room No <span class="text-error">*</span></label>
                    <input type="text" name="room_no" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm uppercase" required>
                </div>

                <div class="lg:col-span-1">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Start Time <span class="text-error">*</span></label>
                    <input type="time" name="class_start_time" id="class_start_time" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>

                <div class="lg:col-span-1">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">End Time <span class="text-error">*</span></label>
                    <input type="time" name="class_end_time" id="class_end_time" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" required>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-6 flex justify-end">
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white px-8 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2 w-full md:w-auto">
                    <span class="material-symbols-outlined !text-[18px]">add_task</span> Add Pattern
                </button>
            </div>
        </form>
    </div>
</div>

@endsection