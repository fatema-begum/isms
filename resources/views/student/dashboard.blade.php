@extends('student.student_master')
@section('student')

    <!-- Error Alert if any -->
    @if(isset($error))
        <div class="mb-6 animate-in slide-in-from-top-4 duration-500">
            <div class="p-4 bg-error/10 border border-error/20 rounded-2xl flex items-center gap-4 text-error">
                <span class="material-symbols-outlined !text-2xl">report</span>
                <div>
                    <p class="text-xs font-black uppercase tracking-widest">System Notice</p>
                    <p class="text-xs font-bold">{{ $error }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="animate-in fade-in slide-in-from-left-4 duration-700">
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Student Overview</p>
            <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Student Dashboard</h2>
        </div>
        <div class="flex items-center gap-3 animate-in fade-in slide-in-from-right-4 duration-700 delay-200">
            <div class="flex flex-col text-right">
                <span
                    class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest leading-none">{{ \Carbon\Carbon::now()->format('l, d M Y') }}</span>
                <span
                    class="text-xs font-black text-primary uppercase mt-0.5 tracking-tighter decoration-primary/30 decoration-2 underline-offset-4 underline">{{ $activeSession ? $activeSession->session_name : 'No Active Session' }}</span>
            </div>
            <div
                class="p-2.5 bg-white border border-slate-200 rounded-2xl shadow-sm group hover:border-primary transition-all hover:shadow-md cursor-default">
                <span
                    class="material-symbols-outlined !text-2xl text-primary transition-transform group-hover:rotate-12">calendar_today</span>
            </div>
        </div>
    </div>

    <!-- Quick Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Attendance Card -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative group overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">fact_check</span>
                    </div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Attendance</span>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 leading-none">Present this Month</p>
                <div class="flex items-end gap-2">
                    <h4 class="text-3xl font-black text-slate-800 font-headline leading-none">{{ $presentCount }}</h4>
                    <span class="text-[10px] font-bold text-slate-400 mb-1">Days</span>
                </div>
                <div class="mt-4 flex gap-2">
                    <span class="px-2 py-0.5 bg-error/5 text-error text-[9px] font-black uppercase rounded-full border border-error/10">Abs: {{ $absentCount }}</span>
                    <span class="px-2 py-0.5 bg-tertiary/5 text-tertiary text-[9px] font-black uppercase rounded-full border border-tertiary/10">Late: {{ $lateCount }}</span>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-50">
                    <a href="{{ route('student.attendance.report') }}" class="text-[9px] font-black text-primary hover:underline uppercase tracking-[0.2em] decoration-0 transition-all">View Detailed Report</a>
                </div>
            </div>
        </div>

        <!-- Fees Card -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative group overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-secondary/5 rounded-full blur-2xl group-hover:bg-secondary/10 transition-colors"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">payments</span>
                    </div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Finance</span>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 leading-none">Total Due Amount</p>
                <div class="flex items-end gap-1">
                    <span class="text-lg font-black text-error mb-1">৳</span>
                    <h4 class="text-3xl font-black text-error font-headline leading-none">{{ number_format($dueFees, 0) }}</h4>
                </div>
                <div class="mt-4 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-secondary" style="width: {{ ($totalFees > 0) ? ($paidFees / $totalFees) * 100 : 0 }}%"></div>
                </div>
                <p class="text-[9px] font-bold text-slate-400 mt-2 uppercase tracking-widest">Paid: {{ number_format($paidFees, 0) }} / {{ number_format($totalFees, 0) }}</p>
                <div class="mt-4 pt-3 border-t border-slate-50">
                    <a href="{{ route('student.fees.view') }}" class="text-[9px] font-black text-primary hover:underline uppercase tracking-[0.2em] decoration-0 transition-all">Pay Now</a>
                </div>
            </div>
        </div>

        <!-- Academic Result Card -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative group overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary/5 rounded-full blur-2xl group-hover:bg-tertiary/10 transition-colors"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-tertiary/10 text-tertiary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">grading</span>
                    </div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Exam Results</span>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 leading-none">Last Subject Mark</p>
                @if($recentMarks->isNotEmpty())
                    <h4 class="text-3xl font-black text-slate-800 font-headline leading-none">{{ $recentMarks->first()->total_marks }} <span class="text-sm font-bold text-slate-400">/ 100</span></h4>
                    <p class="text-[10px] font-bold text-tertiary mt-2 uppercase truncate leading-none">{{ $recentMarks->first()->subject->subject_name }}</p>
                @else
                    <h4 class="text-xl font-black text-slate-300 font-headline leading-none mt-2 uppercase">No Data</h4>
                @endif
            </div>
        </div>

        <!-- Holiday / Event Card -->
        <div class="bg-gradient-to-br from-primary to-[#2d476f] p-6 rounded-3xl shadow-lg relative group overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-white/10 text-white rounded-2xl flex items-center justify-center border border-white/10">
                        <span class="material-symbols-outlined !text-xl animate-pulse">event_upcoming</span>
                    </div>
                    <span class="text-[10px] font-black text-white/50 uppercase tracking-widest">Holiday</span>
                </div>
                <div class="mt-auto">
                    @if($upcomingHoliday)
                        <h4 class="text-base font-black text-white font-headline leading-tight truncate uppercase">{{ $upcomingHoliday->title }}</h4>
                        <p class="text-[10px] font-bold text-primary-fixed mt-2 uppercase tracking-widest">{{ \Carbon\Carbon::parse($upcomingHoliday->start_date)->format('M d, Y') }}</p>
                    @else
                        <h4 class="text-base font-black text-white/40 font-headline leading-tight uppercase">Regular Classes</h4>
                        <p class="text-[10px] font-bold text-white/30 mt-2 uppercase tracking-widest">No holidays soon</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Sections -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 pb-10">
        
        <!-- Left: Today's Routine & Recent Results -->
        <div class="xl:col-span-2 space-y-8">
            
            <!-- Today's Routine -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-slate-800 font-headline uppercase tracking-widest flex items-center gap-2">
                        Today's Schedule
                        <span class="w-1.5 h-1.5 rounded-full bg-primary/30"></span>
                    </h3>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('student.class.routine') }}" class="text-[9px] font-black text-primary hover:underline uppercase tracking-[0.2em] decoration-0 transition-all">Full Routine</a>
                        @if($promotion)
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-slate-100 px-3 py-1 rounded-full">Class: {{ $promotion->promotionToClass->class_name }} ({{ $promotion->promotionToSection->section_name }})</span>
                        @endif
                    </div>
                </div>
                
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Time Slot') }}</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Subject Name') }}</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Faculty') }}</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">{{ __('Room') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($todayRoutine as $routine)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="text-[11px] font-black text-primary uppercase tracking-tighter">{{ \Carbon\Carbon::parse($routine->class_start_time)->format('h:i A') }}</span>
                                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($routine->class_end_time)->format('h:i A') }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 text-[10px] font-black uppercase">
                                                    {{ substr($routine->classRoutineSubject->subject_name, 0, 1) }}
                                                </div>
                                                <span class="text-sm font-bold text-slate-700 uppercase tracking-tight">{{ $routine->classRoutineSubject->subject_name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="text-[11px] font-bold text-slate-600 leading-none">{{ $routine->classRoutineTeacher->emp_name ?? 'Faculty Member' }}</span>
                                                <span class="text-[9px] font-bold text-slate-400 mt-1 uppercase tracking-widest">{{ $routine->classRoutineTeacher->empToDesignation->designation_name ?? 'Professor' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="px-2 py-0.5 bg-slate-50 border border-slate-100 text-[10px] font-black text-slate-600 rounded uppercase tracking-widest">{{ $routine->room_no ?? 'N/A' }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center">
                                            <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <span class="material-symbols-outlined !text-2xl text-slate-300">event_available</span>
                                            </div>
                                            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">No classes scheduled for today.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Exam Results -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-slate-800 font-headline uppercase tracking-widest flex items-center gap-2">
                        Recent Exam Results
                        <span class="w-1.5 h-1.5 rounded-full bg-tertiary/30"></span>
                    </h3>
                    <a href="{{ route('student.exam.results') }}" class="text-[9px] font-black text-primary hover:underline uppercase tracking-[0.2em] decoration-0 transition-all">View All Performance</a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($recentMarks as $mark)
                        <div class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-tertiary/20 transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-tertiary/5 border border-tertiary/10 flex items-center justify-center text-tertiary relative overflow-hidden">
                                     <span class="text-[10px] font-black uppercase z-10">{{ substr($mark->subject->subject_name, 0, 2) }}</span>
                                     <span class="material-symbols-outlined absolute -right-2 -bottom-2 text-tertiary/5 !text-4xl opacity-50 group-hover:rotate-12 transition-transform">article</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-black text-slate-800 uppercase tracking-tight leading-none">{{ $mark->subject->subject_name }}</span>
                                    <span class="text-[9px] font-bold text-slate-400 mt-1 uppercase tracking-widest">{{ $mark->exam->exam_name }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-black text-primary font-headline leading-none">{{ $mark->total_marks }}</p>
                                <p class="text-[9px] font-bold text-slate-400 mt-1.5 uppercase tracking-widest leading-none">Score Obtained</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 p-10 bg-slate-50/50 border border-dashed border-slate-200 rounded-3xl text-center">
                            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">No dynamic results found yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right Sidebar: Profile & Quick Links -->
        <div class="space-y-8 h-full">
            
            <!-- My Identity Profile -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 flex flex-col items-center text-center relative overflow-hidden group">
                <!-- Background Decoration -->
                <div class="absolute top-0 w-full h-32 bg-gradient-to-b from-primary/10 via-primary/5 to-transparent"></div>
                
                <!-- Profile Image -->
                <div class="w-28 h-28 rounded-full border-4 border-white shadow-xl overflow-hidden bg-slate-100 mb-6 relative z-10 ring-8 ring-primary/5 group-hover:ring-primary/10 transition-all group-hover:scale-105 duration-500">
                    @if($student && $student->student_image)
                        <img src="{{ asset('upload/student_image/' . $student->student_image) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-2xl font-black text-primary/30 uppercase">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                </div>

                <!-- Basic Info -->
                <div class="relative z-10 w-full">
                    <h3 class="text-xl font-black text-slate-800 font-headline uppercase tracking-tight">{{ $user->name }}</h3>
                    <p class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] mt-1 bg-primary/5 inline-block px-3 py-1 rounded-full">ID: {{ $student ? $student->student_id : 'N/A' }}</p>
                    
                    <!-- Stats / Details -->
                    <div class="mt-8 grid grid-cols-2 gap-3">
                        <div class="p-3 bg-slate-50 rounded-2xl flex flex-col items-center border border-slate-100">
                            <span class="text-[11px] font-black text-slate-800 uppercase leading-none">{{ $promotion ? $promotion->promotionToClass->class_name : 'N/A' }}</span>
                            <span class="text-[8px] font-bold text-slate-400 mt-1 uppercase tracking-widest">Class</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-2xl flex flex-col items-center border border-slate-100">
                            <span class="text-[11px] font-black text-slate-800 uppercase leading-none">{{ $promotion ? $promotion->promotionToSection->section_name : 'N/A' }}</span>
                            <span class="text-[8px] font-bold text-slate-400 mt-1 uppercase tracking-widest">Section</span>
                        </div>
                    </div>

                    <!-- Contact List -->
                    <div class="mt-6 space-y-2.5">
                        <div class="flex items-center gap-3 px-4 py-3 bg-slate-50/50 rounded-2xl border border-slate-100/50">
                            <span class="material-symbols-outlined !text-lg text-slate-400">mail</span>
                            <span class="text-[10px] font-bold text-slate-600 truncate uppercase tracking-tighter">{{ $user->email }}</span>
                        </div>
                        @if($student && $student->father_phone_number)
                            <div class="flex items-center gap-3 px-4 py-3 bg-slate-50/50 rounded-2xl border border-slate-100/50">
                                <span class="material-symbols-outlined !text-lg text-slate-400">call</span>
                                <span class="text-[10px] font-bold text-slate-600 uppercase tracking-tighter">{{ $student->father_phone_number }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Action Button -->
                    <div class="mt-8">
                        <a href="#" class="w-full bg-slate-900 text-white py-4 px-6 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all flex items-center justify-center gap-2 group leading-none">
                            <span>Manage Profile</span>
                            <span class="material-symbols-outlined !text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Progress / Summary -->
            <div class="bg-surface-container-low p-6 rounded-3xl border border-slate-200/50">
                <h4 class="text-[10px] font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                    Monthly Activity 
                    <span class="flex h-1.5 w-1.5 rounded-full bg-secondary animate-pulse"></span>
                </h4>
                
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Overall Attendance</span>
                            <span class="text-[10px] font-black text-slate-800">{{ $presentCount }} / 30 Days</span>
                        </div>
                        <div class="h-1.5 w-full bg-slate-200/50 rounded-full overflow-hidden">
                            <div class="h-full bg-primary" style="width: {{ ($presentCount / 30) * 100 }}%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Fees Progress</span>
                            <span class="text-[10px] font-black text-slate-800">{{ ($totalFees > 0) ? round(($paidFees / $totalFees) * 100) : 0 }}% Paid</span>
                        </div>
                        <div class="h-1.5 w-full bg-slate-200/50 rounded-full overflow-hidden">
                            <div class="h-full bg-secondary" style="width: {{ ($totalFees > 0) ? ($paidFees / $totalFees) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
