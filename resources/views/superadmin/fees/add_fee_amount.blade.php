@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Pricing Configuration</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Assign Fee Amounts by Class')}}</h2>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden max-w-4xl mx-auto">
    <div class="p-8">
        <form method="post" action="{{ route('superadmin.store.fee.amount') }}">
            @csrf
            
            <div class="mb-10">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Select Fee Category')}} <span class="text-error">*</span></label>
                <select required name="fee_category_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-4 focus:ring-primary/10 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                    <option value="">--Choose Category--</option>
                    @foreach($fee_categories as $fee)
                    <option value="{{$fee->id}}">{{$fee->name}}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-4" id="fee_rows">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Select Class')}} <span class="text-error">*</span></label>
                        <select required name="class_id[]" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 cursor-pointer">
                            <option value="">--Class--</option>
                            @foreach($classes as $class)
                            <option value="{{$class->id}}">{{$class->class_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Fee Amount')}} <span class="text-error">*</span></label>
                        <input type="number" name="amount[]" required placeholder="Amount in Currency..." class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-bold text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <button type="button" onclick="addRow()" class="bg-indigo-50 text-indigo-700 py-2.5 px-6 rounded-full text-[11px] font-black uppercase tracking-widest border border-indigo-100 hover:bg-indigo-100 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined !text-[16px]">add_circle</span> Add Row
                </button>
                <div class="flex items-center gap-3">
                    <a href="{{ route('superadmin.view.fee.amount') }}" class="py-3 px-6 rounded-xl text-sm font-bold text-slate-500 hover:bg-slate-100 transition-colors">Cancel</a>
                    <button type="submit" class="bg-primary hover:bg-[#0F4C81] text-white py-3 px-8 rounded-xl text-sm font-bold transition-all shadow-lg flex items-center justify-center gap-2 group">
                        <span class="material-symbols-outlined !text-[18px] group-hover:scale-110 transition-transform">cloud_upload</span> {{__('Save Pricing')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Hidden Row Template for JS --}}
<div style="visibility: hidden; display: none;">
    <div id="row_template">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end bg-slate-50 p-4 rounded-xl border border-slate-200 mt-4 animate-in fade-in slide-in-from-top-2 duration-300">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Select Class')}} <span class="text-error">*</span></label>
                <select required name="class_id[]" class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 cursor-pointer">
                    <option value="">--Class--</option>
                    @foreach($classes as $class)
                    <option value="{{$class->id}}">{{$class->class_name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="relative">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Fee Amount')}} <span class="text-error">*</span></label>
                <div class="flex items-center gap-2">
                    <input type="number" name="amount[]" required placeholder="Amount..." class="w-full bg-white border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-bold text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20">
                    <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-error/10 text-error w-10 h-10 rounded-lg flex items-center justify-center hover:bg-error hover:text-white transition-all border border-error/5 group-hover:scale-110 flex-shrink-0">
                        <span class="material-symbols-outlined !text-[18px]">delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function addRow() {
        const template = document.getElementById('row_template').innerHTML;
        document.getElementById('fee_rows').insertAdjacentHTML('beforeend', template);
    }
</script>

@endsection
