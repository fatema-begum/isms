@extends('teacher.admin_master')
@section('teacher')

    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="animate-in fade-in slide-in-from-left-4 duration-700">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#0F4C81] mb-1">Academic Overview</p>
            <h2
                class="text-3xl font-black text-slate-800 font-headline tracking-tight leading-none group flex items-center gap-3">
                Teacher Dashboard
                <span
                    class="w-2 h-2 rounded-full bg-[#0F4C81] animate-pulse opacity-50 group-hover:opacity-100 transition-opacity"></span>
            </h2>
        </div>
        <div class="flex items-center gap-3 animate-in fade-in slide-in-from-right-4 duration-700 delay-200">
            <div class="flex flex-col text-right">
                <span
                    class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest leading-none">{{ \Carbon\Carbon::now()->format('l, d M Y') }}</span>
                <span
                    class="text-xs font-black text-[#0F4C81] uppercase mt-0.5 tracking-tighter decoration-[#0F4C81]/30 decoration-2 underline-offset-4 underline">Active
                    Session</span>
            </div>
            <div
                class="p-2.5 bg-white border border-slate-200 rounded-2xl shadow-sm group hover:border-[#0F4C81] transition-all hover:shadow-md cursor-default">
                <span
                    class="material-symbols-outlined !text-2xl text-[#0F4C81] transition-transform group-hover:rotate-12">calendar_today</span>
            </div>
        </div>
    </div>

    <!-- Quick Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10 overflow-hidden">
        <!-- Stat 1: Total Students -->
        <div
            class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all hover:-translate-y-1 relative group animate-in zoom-in-95 duration-500 delay-100">
            <div
                class="absolute -right-4 -top-4 w-24 h-24 bg-[#0F4C81]/5 rounded-full blur-2xl group-hover:bg-[#0F4C81]/10 transition-colors">
            </div>
            <div class="relative z-10">
                <div
                    class="w-12 h-12 bg-[#0F4C81]/10 text-[#0F4C81] rounded-2xl flex items-center justify-center mb-4 transition-transform group-hover:rotate-6">
                    <span class="material-symbols-outlined !text-2xl">group</span>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 leading-none">Total Assigned
                    Students</p>
                <h4 class="text-3xl font-black text-slate-800 font-headline leading-tight">{{ $totalStudents }}</h4>
            </div>
        </div>

        <!-- Stat 2: Total Classes Assigned -->
        <div
            class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all hover:-translate-y-1 relative group animate-in zoom-in-95 duration-500 delay-200">
            <div
                class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl group-hover:bg-indigo-500/10 transition-colors">
            </div>
            <div class="relative z-10">
                <div
                    class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 transition-transform group-hover:-rotate-3">
                    <span class="material-symbols-outlined !text-2xl">history_edu</span>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 leading-none">Assigned
                    Subjects</p>
                <h4 class="text-3xl font-black text-slate-800 font-headline leading-tight">{{ $totalClassesAssigned }}</h4>
            </div>
        </div>

        <!-- Stat 3: Upcoming Holiday -->
        <div
            class="bg-gradient-to-br from-[#0F4C81] to-[#1e3a5f] p-6 rounded-2xl shadow-[0_20px_40px_rgba(23,52,91,0.2)] hover:shadow-[0_20px_40px_rgba(23,52,91,0.35)] transition-all hover:-translate-y-1 relative group animate-in zoom-in-95 duration-500 delay-300">
            <div
                class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors">
            </div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="flex items-center gap-4 mb-4">
                    <div
                        class="w-12 h-12 bg-white/10 text-white rounded-2xl flex items-center justify-center border border-white/10">
                        <span class="material-symbols-outlined !text-2xl animate-pulse">event_upcoming</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest leading-none">Upcoming
                            Holiday</p>
                    </div>
                </div>
                <div class="mt-auto">
                    @if($upcomingHoliday)
                        <h4 class="text-xl font-black text-white font-headline leading-tight truncate">
                            {{ $upcomingHoliday->title }}</h4>
                        <p class="text-xs font-bold text-blue-200 mt-1 uppercase tracking-widest">
                            {{ \Carbon\Carbon::parse($upcomingHoliday->start_date)->format('d M, Y') }}</p>
                    @else
                        <h4 class="text-xl font-black text-white font-headline leading-tight truncate">No Upcoming Holiday</h4>
                        <p class="text-xs font-bold text-blue-200 mt-1 uppercase tracking-widest">Normal Schedule</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 items-start pb-8">

        <!-- Class Routine Section -->
        <div class="xl:col-span-2 space-y-6">
            <div class="flex items-center justify-between px-2 mb-2 animate-in fade-in duration-700">
                <h3
                    class="text-base font-black text-slate-800 font-headline uppercase tracking-widest group flex items-center gap-2">
                    Today's Schedule
                    <span class="w-1.5 h-1.5 rounded-full bg-[#0F4C81]"></span>
                </h3>
                <a href="{{ route('teacher.class.routine') }}"
                    class="text-[11px] font-black text-[#0F4C81] hover:text-slate-800 transition-colors uppercase tracking-widest border-b-2 border-[#0F4C81]/10 hover:border-slate-800/20 pb-0.5 leading-none">Full
                    Routine</a>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-100 shadow-[0_15px_40px_rgb(0,0,0,0.03)] overflow-hidden animate-in slide-in-from-bottom-8 duration-1000 delay-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                    {{ __('Time') }}</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                    {{ __('Class/Section') }}</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                    {{ __('Subject') }}</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-right">
                                    {{ __('Room') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($todayRoutine as $routine)
                                <tr class="hover:bg-slate-50/80 transition-colors group">
                                    <td class="px-6 py-4">
                                        <span
                                            class="text-xs font-black text-[#0F4C81] uppercase tracking-tighter">{{ \Carbon\Carbon::parse($routine->class_start_time)->format('h:i A') }}
                                            - {{ \Carbon\Carbon::parse($routine->class_end_time)->format('h:i A') }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 text-xs font-black ring-2 ring-transparent group-hover:ring-indigo-100 transition-all uppercase leading-none">
                                                {{ substr($routine->classRoutineClass->class_name, 0, 1) }}
                                            </div>
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-sm font-bold text-slate-700 leading-tight uppercase tracking-tight">{{ $routine->classRoutineClass->class_name }}</span>
                                                <span
                                                    class="text-[9px] font-bold text-slate-400 mt-0.5 uppercase tracking-widest">Section:
                                                    {{ $routine->classRoutineSection->section_name }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-emerald-50 text-emerald-700 rounded text-[10px] font-black uppercase tracking-widest border border-emerald-100">{{ $routine->classRoutineSubject->subject_name }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span
                                            class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ $routine->room_no ?? 'N/A' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <span
                                                class="material-symbols-outlined !text-3xl text-slate-300">event_available</span>
                                        </div>
                                        <p class="text-sm font-black text-slate-500 uppercase tracking-widest">No classes
                                            scheduled for today.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Sidebar Section -->
        <div class="space-y-8 h-full flex flex-col">
            <!-- Profile info -->
            <div class="animate-in fade-in slide-in-from-right-8 duration-1000 delay-300 h-full flex flex-col">
                <div class="flex items-center justify-between px-2 mb-4">
                    <h3
                        class="text-base font-black text-slate-800 font-headline uppercase tracking-widest flex items-center gap-2">
                        My Identity
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0F4C81]"></span>
                    </h3>
                </div>

                <div
                    class="bg-white rounded-2xl border border-slate-100 shadow-[0_15px_40px_rgb(0,0,0,0.03)] p-8 flex-1 flex flex-col items-center text-center justify-center relative overflow-hidden">
                    <div class="absolute top-0 w-full h-32 bg-gradient-to-b from-[#0F4C81]/10 to-transparent"></div>

                    <div
                        class="w-24 h-24 rounded-full border-4 border-white shadow-xl overflow-hidden bg-slate-100 mb-5 relative z-10">
                        <img src="{{ (!empty($teacher->emp_image)) ? asset('upload/emp_image/' . $teacher->emp_image) : asset('upload/default-image.png') }}"
                            class="w-full h-full object-cover">
                    </div>

                    <h3 class="text-xl font-black text-slate-800 font-headline uppercase tracking-tight relative z-10">
                        {{ $user->name }}</h3>
                    <p
                        class="text-[11px] font-bold text-slate-400 uppercase tracking-widest px-3 py-1 bg-slate-50 rounded-full mt-2 relative z-10">
                        {{ $teacher->empToDesignation->designation_name ?? 'Faculty Member' }}</p>

                    <div class="mt-8 w-full space-y-4 relative z-10">
                        <div class="flex justify-between items-center px-4 py-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Department</span>
                            <span
                                class="text-[11px] font-bold text-slate-700 uppercase tracking-tighter">{{ $teacher->empToDepartment->department_name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center px-4 py-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</span>
                            <span class="text-[11px] font-bold text-slate-700 font-mono">{{ $user->email }}</span>
                        </div>
                        @if($teacher && $teacher->emp_phone)
                            <div class="flex justify-between items-center px-4 py-3 bg-slate-50 rounded-xl">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Contact</span>
                                <span
                                    class="text-[11px] font-bold text-slate-700 uppercase tracking-tighter">{{ $teacher->emp_phone }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-6 mt-auto w-full relative z-10">
                        <a href="{{ route('teacher.profile.settings') }}"
                            class="w-full bg-slate-800 text-white py-4 px-6 rounded-[1.5rem] text-[10px] font-black uppercase tracking-[0.2em] shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all flex items-center justify-center gap-2 group leading-none">
                            <span>Profile Settings</span>
                            <span
                                class="material-symbols-outlined !text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection