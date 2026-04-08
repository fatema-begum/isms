@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Calendar</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Edit Holiday')}}</h2>
    </div>
    <div>
        <a href="{{ route('superadmin.all.holiday') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined !text-[18px]">arrow_back</span> {{__('Back to List')}}
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden max-w-3xl">
    <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg text-primary">edit_calendar</span>
        <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Update Holiday Information')}}</h3>
    </div>
    <div class="p-6">
        <form method="post" action="{{ route('superadmin.update.holiday', $holiday->id) }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Holiday Title')}} <span class="text-error">*</span></label>
                    <input type="text" name="title" value="{{ $holiday->title }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm placeholder-slate-400">
                </div>

                <!-- Start Date -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Start Date')}} <span class="text-error">*</span></label>
                    <input type="date" name="start_date" value="{{ $holiday->start_date }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('End Date')}}</label>
                    <input type="date" name="end_date" value="{{ $holiday->end_date }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm">
                    <span class="text-[10px] text-slate-400 mt-1 block">Leave blank if it's a single day holiday.</span>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Status')}}</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="active" {{ $holiday->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $holiday->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Description')}}</label>
                    <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm placeholder-slate-400">{{ $holiday->description }}</textarea>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-8 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined !text-[18px]">update</span> {{__('Update Holiday')}}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
