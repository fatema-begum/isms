@extends('superadmin.admin_master')
@section('superadmin')

<!-- Header Section -->
<div class="mb-8">
<p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Administrative Overview</p>
<h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Institutional Dashboard</h2>
</div>
<!-- Section 1: Fees Collection -->
<div class="mb-10">
<div class="flex items-center justify-between mb-4">
<h3 class="text-base font-bold font-headline flex items-center gap-2">
<span class="w-1.5 h-6 bg-primary rounded-full"></span>
                    Financial Health
                </h3>
<span class="text-[10px] font-bold text-slate-500 bg-surface-container px-2.5 py-1 rounded-full uppercase tracking-wide border border-slate-200/50">Fiscal Year 2023-24</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-12 gap-5">
<!-- Large Featured Card -->
<div class="md:col-span-6 lg:col-span-5 bg-gradient-to-br from-primary to-primary-container p-6 rounded-xl text-on-primary shadow-md relative overflow-hidden group">
<div class="relative z-10">
<p class="text-primary-fixed/80 text-xs font-semibold mb-0.5">Total Fees Collection</p>
<h4 class="text-3xl font-black font-headline mb-3">৳{{ number_format($totalFeesCollection, 2) }}</h4>
<div class="inline-flex items-center gap-1.5 bg-secondary/20 px-3 py-1.5 rounded-full backdrop-blur-sm border border-secondary/30">
<span class="material-symbols-outlined text-secondary-fixed !text-xs" style="font-variation-settings: 'FILL' 1;">trending_up</span>
<span class="text-secondary-fixed font-bold text-[10px] uppercase tracking-wide">Live Balance Card</span>
</div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-white/5 text-[140px] rotate-12 group-hover:rotate-0 transition-transform duration-700">account_balance_wallet</span>
</div>
<!-- Metrics Grid -->
<div class="md:col-span-6 lg:col-span-7 grid grid-cols-2 gap-5">
<div class="bg-surface-container-lowest p-5 rounded-xl border border-slate-200/60 shadow-sm">
<p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Today's Revenue</p>
<h4 class="text-lg font-black font-headline text-on-surface">৳{{ number_format($todayRevenue, 2) }}</h4>
<div class="mt-3.5 h-1 w-full bg-slate-100 rounded-full overflow-hidden">
<div class="h-full bg-secondary w-2/3"></div>
</div>
</div>
<div class="bg-error-container/20 p-5 rounded-xl border border-error/10">
<p class="text-[10px] font-bold text-error uppercase tracking-wider mb-1.5">Total Due Fees</p>
<h4 class="text-lg font-black font-headline text-error">৳{{ number_format($totalDueFees, 2) }}</h4>
<p class="text-[9px] font-bold text-error/70 mt-2 flex items-center gap-1 uppercase">
<span class="material-symbols-outlined !text-[12px]">report</span> Action Required
                        </p>
</div>
<div class="bg-surface-container-lowest p-5 rounded-xl border border-slate-200/60 shadow-sm">
<p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Total Enrollment</p>
<h4 class="text-lg font-black font-headline text-on-surface">{{ $totalStudents }}</h4>
<p class="text-[9px] font-semibold text-slate-400 mt-2 uppercase">Total Enrolled</p>
</div>
<div class="bg-surface-container-lowest p-5 rounded-xl border border-slate-200/60 shadow-sm">
<p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Total Employees</p>
<h4 class="text-lg font-black font-headline text-on-surface">{{ $totalStaff }}</h4>
<p class="text-[9px] font-semibold text-slate-400 mt-2 uppercase">Total Staff</p>
</div>
</div>
</div>
</div>
<!-- Attendance Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
<!-- Students Attendance -->
<div>
<div class="flex items-center gap-2 mb-4">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center">
<span class="material-symbols-outlined text-primary !text-lg">groups</span>
</div>
<h3 class="text-base font-bold font-headline">Student Attendance</h3>
</div>
<div class="bg-surface-container-low p-5 rounded-xl grid grid-cols-3 gap-3.5 border border-slate-200/50">
<div class="col-span-3 flex justify-between items-center mb-1">
<p class="text-[11px] font-bold text-primary uppercase tracking-wide">Live Status</p>
<span class="flex h-1.5 w-1.5 rounded-full bg-secondary animate-pulse"></span>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Total</p>
<p class="text-lg font-extrabold font-headline">{{ $totalStudents }}</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-secondary uppercase mb-0.5">Present</p>
<p class="text-lg font-extrabold font-headline text-secondary">{{ $presentToday }}</p>
</div>
<div class="bg-error/5 p-3.5 rounded-lg border border-error/10">
<p class="text-[9px] font-bold text-error uppercase mb-0.5">Absent</p>
<p class="text-lg font-extrabold font-headline text-error">{{ $absentToday }}</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Late</p>
<p class="text-lg font-extrabold font-headline">{{ $lateToday }}</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Half Day</p>
<p class="text-lg font-extrabold font-headline">{{ $halfDayToday }}</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Staff Count</p>
<p class="text-lg font-extrabold font-headline">{{ $totalStaff }}</p>
</div>
</div>
</div>
<!-- Staff Attendance -->
<div>
<div class="flex items-center gap-2 mb-4">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center">
<span class="material-symbols-outlined text-primary !text-lg">assignment_ind</span>
</div>
<h3 class="text-base font-bold font-headline">Staff Attendance</h3>
</div>
<div class="bg-surface-container-low p-5 rounded-xl grid grid-cols-3 gap-3.5 border border-slate-200/50">
<div class="col-span-3 flex justify-between items-center mb-1">
<p class="text-[11px] font-bold text-primary uppercase tracking-wide">Academic &amp; Support</p>
<span class="text-[9px] text-slate-500 font-bold uppercase">Updated 5m ago</span>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Total</p>
<p class="text-lg font-extrabold font-headline">85</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-secondary uppercase mb-0.5">Present</p>
<p class="text-lg font-extrabold font-headline text-secondary">78</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Absent</p>
<p class="text-lg font-extrabold font-headline">3</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Late</p>
<p class="text-lg font-extrabold font-headline">2</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Holiday</p>
<p class="text-lg font-extrabold font-headline">0</p>
</div>
<div class="bg-white p-3.5 rounded-lg border border-slate-100">
<p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Leave</p>
<p class="text-lg font-extrabold font-headline">2</p>
</div>
</div>
</div>
</div>
<!-- Tables Section -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
<!-- Student Attendance Table -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
<div class="p-5 flex items-center justify-between border-b border-slate-50">
<h3 class="text-base font-bold font-headline">Daily Student Attendance</h3>
<button class="text-[11px] font-bold text-primary hover:underline uppercase tracking-wide">View All Records</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse whitespace-nowrap">
<thead>
<tr class="bg-slate-50/50">
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Shift</th>
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Class</th>
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center">Total</th>
<th class="px-5 py-3 text-[10px] font-bold text-secondary uppercase tracking-widest text-center">Pres.</th>
<th class="px-5 py-3 text-[10px] font-bold text-tertiary uppercase tracking-widest text-center">Late</th>
<th class="px-5 py-3 text-[10px] font-bold text-error uppercase tracking-widest text-center">Abs.</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-50">
@foreach($dailyAttendanceByClass as $data)
<tr class="hover:bg-slate-50 transition-colors group">
<td class="px-5 py-3.5 text-xs font-semibold text-slate-700">Daily</td>
<td class="px-5 py-3.5 text-xs font-medium text-slate-600">{{ $data->class_name }}</td>
<td class="px-5 py-3.5 text-xs text-center font-bold">{{ $data->total }}</td>
<td class="px-5 py-3.5 text-xs text-center text-secondary font-bold">{{ $data->present }}</td>
<td class="px-5 py-3.5 text-xs text-center text-slate-400">{{ $data->late }}</td>
<td class="px-5 py-3.5 text-xs text-center text-error font-bold">{{ $data->absent }}</td>
</tr>
@endforeach
@if(count($dailyAttendanceByClass) == 0)
<tr><td colspan="6" class="p-10 text-center text-slate-400 text-xs italic">No attendance data for today yet.</td></tr>
@endif
</tbody>
</table>
</div>
</div>
<!-- Staff Attendance Table -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden">
<div class="p-5 flex items-center justify-between border-b border-slate-50">
<h3 class="text-base font-bold font-headline">Staff Check-In Status</h3>
<button class="w-7 h-7 rounded-lg flex items-center justify-center bg-surface-container hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined !text-base">filter_list</span>
</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse whitespace-nowrap">
<thead>
<tr class="bg-slate-50/50">
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Employee Name</th>
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Dept.</th>
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Role</th>
<th class="px-5 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-50">
@foreach($staffMembers as $staff)
<tr class="hover:bg-slate-50 transition-colors">
<td class="px-5 py-3.5">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-primary-fixed flex items-center justify-center text-[9px] font-bold text-on-primary-fixed">{{ substr($staff->emp_name, 0, 1) }}</div>
<span class="text-xs font-semibold text-slate-700">{{ $staff->emp_name }}</span>
</div>
</td>
<td class="px-5 py-3.5 text-xs text-slate-600">{{ $staff->empToDepartment->department_name ?? 'N/A' }}</td>
<td class="px-5 py-3.5 text-xs text-slate-600 font-medium">{{ $staff->empToDesignation->designation_name ?? 'Staff' }}</td>
<td class="px-5 py-3.5">
<span class="px-2 py-0.5 text-[9px] font-bold uppercase rounded-full bg-secondary-container text-on-secondary-container">Active</span>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</div>
@endsection