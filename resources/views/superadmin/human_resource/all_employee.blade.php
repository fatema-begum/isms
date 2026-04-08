@extends('superadmin.admin_master')
@section('superadmin')

<div x-data="{ view: 'list' }" x-cloak>
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Human Resource</p>
            <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('All Employees')}}</h2>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-slate-100 p-1 rounded-lg flex items-center border border-slate-200">
                <button @click="view = 'list'" :class="{'bg-white shadow-sm text-primary': view === 'list', 'text-slate-500 hover:text-slate-700': view !== 'list'}" class="px-3 py-1.5 rounded-md text-sm font-bold transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-[18px]">format_list_bulleted</span> List
                </button>
                <button @click="view = 'grid'" :class="{'bg-white shadow-sm text-primary': view === 'grid', 'text-slate-500 hover:text-slate-700': view !== 'grid'}" class="px-3 py-1.5 rounded-md text-sm font-bold transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-[18px]">grid_view</span> Grid
                </button>
            </div>
            
            <a href="{{ route('superadmin.employee.add') }}" class="text-sm font-bold text-white transition-colors flex items-center gap-2 bg-primary hover:bg-[#0F4C81] px-5 py-2.5 rounded-lg shadow-sm">
                <span class="material-symbols-outlined !text-[18px]">add</span> Add Employee
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-6">
        <div class="p-4 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary !text-lg">filter_alt</span>
            <h3 class="text-sm font-bold font-headline text-slate-800">Filter Employees</h3>
        </div>
        <div class="p-4 md:p-5">
            <form action="{{ route('superadmin.employee.search') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                @csrf
                <div>
                    <select name="department_id" id="department_id" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                        <option value="">-Department-</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="designation_id" id="designation_id" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                        <option value="">-Designation-</option>
                        @foreach($designations as $designation)
                            <option value="{{ $designation->id }}" {{ request('designation_id') == $designation->id ? 'selected' : '' }}>
                                {{ $designation->designation_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="emp_status" id="emp_status" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                        <option value="">-Status-</option>
                        <option value="active" {{ request('emp_status')=='active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('emp_status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <input type="text" name="query" class="w-full bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" placeholder="Search by name or ID" value="{{ request('query') }}">
                </div>
                <div>
                    <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white px-5 py-2 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2 h-full">
                        <span class="material-symbols-outlined !text-[18px]">search</span> Fetch
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- LIST VIEW -->
    <div x-show="view === 'list'" class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="py-3 px-4 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest w-16 text-center">#</th>
                        <th class="py-3 px-4 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Avatar</th>
                        <th class="py-3 px-4 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Employee Data</th>
                        <th class="py-3 px-4 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Department</th>
                        <th class="py-3 px-4 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Status</th>
                        <th class="py-3 px-4 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($employees as $key => $employee)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="py-3 px-4 text-center text-sm font-extrabold text-slate-400">{{ $employees->firstItem() + $key }}</td>
                        <td class="py-3 px-4">
                            <div class="w-10 h-10 rounded-full border-2 border-white shadow-sm overflow-hidden bg-slate-100 relative">
                                <img src="{{ !empty($employee->emp_image) ? asset('upload/emp_image/' . $employee->emp_image) : asset('upload/default-image.png') }}" alt="Avatar" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex flex-col">
                                <span class="text-[13px] font-bold text-slate-800">{{ $employee->emp_name ?? 'N/A' }}</span>
                                <span class="text-[11px] font-medium text-slate-500 font-mono">{{ $employee->emp_id ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">{{ $employee->empToDesignation->designation_name ?? 'N/A' }}</span>
                                <span class="text-[11px] font-medium text-slate-500">{{ $employee->empToDepartment->department_name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($employee->emp_status == 'active')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-success/10 text-success uppercase tracking-widest">Active</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-error/10 text-error uppercase tracking-widest">Inactive</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-center gap-2 transition-opacity">
                                <a href="{{route('superadmin.employee.view', $employee->id)}}" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-secondary flex items-center justify-center hover:bg-secondary hover:text-white hover:border-secondary transition-all shadow-sm" title="View Profile">
                                    <span class="material-symbols-outlined !text-[16px]">visibility</span>
                                </a>
                                <a href="{{route('superadmin.employee.edit', $employee->id)}}" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-primary flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm" title="Edit Employee">
                                    <span class="material-symbols-outlined !text-[16px]">edit</span>
                                </a>
                                <button onclick="confirmDelete({{ $employee->id }})" class="w-8 h-8 rounded-md bg-white border border-slate-200 text-error flex items-center justify-center hover:bg-error hover:text-white hover:border-error transition-all shadow-sm" title="Delete Employee">
                                    <span class="material-symbols-outlined !text-[16px]">delete</span>
                                </button>
                                <form id="delete-form-{{ $employee->id }}" action="{{ route('superadmin.employee.destroy', $employee->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                    <span class="material-symbols-outlined !text-3xl text-slate-300">group_off</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-700">No Employees Found</h3>
                                <p class="text-xs text-slate-500 mt-1">Try adjusting your filters or add a new employee.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($employees->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $employees->links() }}
        </div>
        @endif
    </div>

    <!-- GRID VIEW -->
    <div x-show="view === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
        @foreach($employees as $employee)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden relative group hover:shadow-md transition-shadow flex flex-col">
            
            <!-- Quick Actions -->
            <div class="absolute top-3 right-3 flex items-center gap-1.5 transition-opacity z-10">
                <a href="{{route('superadmin.employee.view', $employee->id)}}" class="w-7 h-7 rounded bg-white/90 backdrop-blur shadow-sm text-secondary flex items-center justify-center hover:bg-secondary hover:text-white transition-colors" title="View Profile">
                    <span class="material-symbols-outlined !text-[14px]">visibility</span>
                </a>
                <a href="{{route('superadmin.employee.edit', $employee->id)}}" class="w-7 h-7 rounded bg-white/90 backdrop-blur shadow-sm text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors">
                    <span class="material-symbols-outlined !text-[14px]">edit</span>
                </a>
                <button onclick="confirmDelete({{ $employee->id }})" class="w-7 h-7 rounded bg-white/90 backdrop-blur shadow-sm text-error flex items-center justify-center hover:bg-error hover:text-white transition-colors">
                    <span class="material-symbols-outlined !text-[14px]">delete</span>
                </button>
            </div>

            <div class="p-6 flex flex-col items-center flex-1">
                <div class="w-20 h-20 rounded-full border-4 border-white shadow-md overflow-hidden bg-slate-100 relative mb-4">
                    <img src="{{ !empty($employee->emp_image) ? asset('upload/emp_image/' . $employee->emp_image) : asset('upload/default-image.png') }}" alt="" class="w-full h-full object-cover">
                    <!-- Status indicator -->
                    <div class="absolute bottom-1 right-1 w-3.5 h-3.5 rounded-full border-2 border-white {{ $employee->emp_status == 'active' ? 'bg-success' : 'bg-error' }}"></div>
                </div>
                
                <h3 class="text-[15px] font-bold font-headline text-slate-800 text-center mb-0.5">{{ $employee->emp_name ?? 'N/A' }}</h3>
                <p class="text-[11px] font-medium text-primary uppercase tracking-wider text-center mb-4">{{ $employee->empToDesignation->designation_name ?? 'N/A' }}</p>

                <div class="w-full space-y-2 mt-auto border-t border-slate-100 pt-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Employee ID</span>
                        <span class="font-bold text-slate-700 font-mono">{{ $employee->emp_id ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Department</span>
                        <span class="font-bold text-slate-700">{{ $employee->empToDepartment->department_name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Phone</span>
                        <span class="font-bold text-slate-700">{{ $employee->emp_phone ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
            
        </div>
        @endforeach
    </div>

    @if(!count($employees) && $view === 'grid')
        <div class="py-12 text-center bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
            <div class="flex flex-col items-center justify-center">
                <div class="w-16 h-16 bg-white rounded-full shadow-sm flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined !text-3xl text-slate-300">group_off</span>
                </div>
                <h3 class="text-sm font-bold text-slate-700">No Employees Found</h3>
                <p class="text-xs text-slate-500 mt-1">Try adjusting your filters or add a new employee.</p>
            </div>
        </div>
    @endif

</div>

@endsection