@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Fee Configuration</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Create Fee Category')}}</h2>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden max-w-2xl mx-auto">
    <div class="p-8">
        <form method="post" action="{{ route('superadmin.store.fee.category') }}">
            @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Category Name')}} <span class="text-error">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Admission Fee, Tuition Fee..." class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-4 focus:ring-primary/10 focus:border-primary/50 shadow-sm border-dashed">
                </div>
                <div class="flex items-center justify-end gap-3 pt-4">
                    <a href="{{ route('superadmin.view.fee.category') }}" class="py-3 px-6 rounded-xl text-sm font-bold text-slate-500 hover:bg-slate-100 transition-colors">Cancel</a>
                    <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white py-3 px-8 rounded-xl text-sm font-bold transition-all shadow-lg flex items-center justify-center gap-2 group">
                        <span class="material-symbols-outlined !text-[18px] group-hover:scale-110 transition-transform">verified_user</span> {{__('Save Changes')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
