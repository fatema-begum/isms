@extends('superadmin.admin_master')
@section('superadmin')

<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Accounts Management</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Student Fees Collection')}}</h2>
    </div>
</div>

<!-- Selection Filter Card -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-8">
    <div class="p-5">
        <form method="post" action="{{ route('superadmin.manage.fees') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Session')}} <span class="text-error">*</span></label>
                    <select required name="session_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Select Session--</option>
                        @foreach($sessions as $session)
                        <option value="{{$session->id}}" {{ isset($request) && $request->session_id == $session->id ? 'selected' : '' }}>{{$session->session_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class')}} <span class="text-error">*</span></label>
                    <select required name="class_id" id="class_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Class--</option>
                        @foreach($classes as $class)
                        <option value="{{$class->id}}" {{ isset($request) && $request->class_id == $class->id ? 'selected' : '' }}>{{$class->class_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Section')}}</label>
                    <select name="section_id" id="section_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        @if(isset($request) && $request->section_id)
                            <option value="{{$request->section_id}}">{{\App\Models\AcademicSection::find($request->section_id)->section_name ?? 'Selected'}}</option>
                        @else
                            <option value="">--Section--</option>
                        @endif
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Fee Category')}} <span class="text-error">*</span></label>
                    <select required name="fee_category_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Category--</option>
                        @foreach($fee_categories as $fee)
                        <option value="{{$fee->id}}" {{ isset($request) && $request->fee_category_id == $fee->id ? 'selected' : '' }}>{{$fee->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Month (Optional)')}}</label>
                    <select name="month" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Choose--</option>
                        <option value="January" {{ isset($request) && $request->month == 'January' ? 'selected' : '' }}>January</option>
                        <option value="February" {{ isset($request) && $request->month == 'February' ? 'selected' : '' }}>February</option>
                        <option value="March" {{ isset($request) && $request->month == 'March' ? 'selected' : '' }}>March</option>
                        <option value="April" {{ isset($request) && $request->month == 'April' ? 'selected' : '' }}>April</option>
                        <option value="May" {{ isset($request) && $request->month == 'May' ? 'selected' : '' }}>May</option>
                        <option value="June" {{ isset($request) && $request->month == 'June' ? 'selected' : '' }}>June</option>
                        <option value="July" {{ isset($request) && $request->month == 'July' ? 'selected' : '' }}>July</option>
                        <option value="August" {{ isset($request) && $request->month == 'August' ? 'selected' : '' }}>August</option>
                        <option value="September" {{ isset($request) && $request->month == 'September' ? 'selected' : '' }}>September</option>
                        <option value="October" {{ isset($request) && $request->month == 'October' ? 'selected' : '' }}>October</option>
                        <option value="November" {{ isset($request) && $request->month == 'November' ? 'selected' : '' }}>November</option>
                        <option value="December" {{ isset($request) && $request->month == 'December' ? 'selected' : '' }}>December</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-secondary hover:bg-[#8e6e3c] text-white py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined !text-[18px]">search</span> {{__('Get List')}}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($students))
    <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-10">
        <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-primary">payments</span>
            <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Collect Fees for ')}} <span class="text-primary">{{ $category->name }}</span></h3>
        </div>
        
        <div class="p-0 overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Student Info</th>
                        <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">Basic Fee</th>
                        <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center w-28">Discount</th>
                        <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center w-28">Scholarship</th>
                        <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">Paid Amount</th>
                        <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($students as $student)
                        @php $record = $student->paid_record; @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors group" x-data="{ 
                            basicFee: {{ $student->basic_fee }}, 
                            discount: {{ $record->discount_amount ?? 0 }}, 
                            scholarship: {{ $record->scholarship_amount ?? 0 }},
                            paid: {{ $record->paid_amount ?? 0 }},
                            finalTotal() { return this.basicFee - this.discount - this.scholarship; },
                            getDue() { return this.finalTotal() - this.paid; }
                        }">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden border border-slate-200 shadow-sm flex-shrink-0">
                                        <img src="{{(!empty($student->student_image) ? url('upload/student_image/'.$student->student_image) : url('upload/default-image.png'))}}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-sm text-slate-800">{{ $student->student_name }}</span>
                                        <span class="text-[11px] font-semibold text-slate-500">ID: {{ $student->student_id }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-5 text-center">
                                <span class="bg-indigo-50 text-indigo-700 py-1 px-3 rounded-full text-xs font-bold border border-indigo-100">{{ $student->basic_fee }}</span>
                            </td>
                            <td class="py-3 px-5">
                                <input type="number" x-model="discount" class="w-full bg-white border border-slate-200 rounded py-1.5 px-2 text-xs font-bold text-slate-700 outline-none focus:ring-1 focus:ring-primary/20">
                            </td>
                            <td class="py-3 px-5">
                                <input type="number" x-model="scholarship" class="w-full bg-white border border-slate-200 rounded py-1.5 px-2 text-xs font-bold text-slate-700 outline-none focus:ring-1 focus:ring-primary/20">
                            </td>
                            <td class="py-3 px-5">
                                <div class="flex flex-col items-center">
                                    <input type="number" x-model="paid" class="w-28 bg-white border border-slate-200 rounded py-1.5 px-2 text-xs font-bold text-emerald-600 outline-none focus:ring-1 focus:ring-emerald-500/20">
                                    <div class="mt-1.5 flex gap-2">
                                        <span class="text-[10px] font-bold text-slate-400">Total: <span class="text-slate-800" x-text="finalTotal()"></span></span>
                                        <span class="text-[10px] font-bold text-slate-400">Due: <span :class="getDue() > 0 ? 'text-error' : 'text-emerald-500'" x-text="getDue()"></span></span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-5 text-center">
                                <button type="button" @click="saveFee({{ $student->id }}, basicFee, discount, scholarship, paid)" class="bg-emerald-500 hover:bg-emerald-600 text-white py-1.5 px-4 rounded-lg text-[10px] font-bold transition-all shadow-sm flex items-center justify-center gap-1 mx-auto text-nowrap">
                                    <span class="material-symbols-outlined !text-[14px]">save</span> {{ $record ? 'Update' : 'Confirm' }}
                                </button>
                                @if($record)
                                    <span class="mt-1 block text-[9px] font-black uppercase text-emerald-600 tracking-tighter">Recorded</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- JS for collection -->
    <script>
        function saveFee(studentId, fee, discount, scholarship, paid) {
            const data = {
                student_id: studentId,
                session_id: '{{ $request->session_id }}',
                class_id: '{{ $request->class_id }}',
                section_id: '{{ $request->section_id }}',
                fee_category_id: '{{ $request->fee_category_id }}',
                month: '{{ $request->month }}',
                fee_amount: fee,
                discount_amount: discount,
                scholarship_amount: scholarship,
                paid_amount: paid,
                date: '{{ date("Y-m-d") }}'
            };

            fetch('{{ route('superadmin.store.student.fee') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    toastr.success(data.message);
                }
            });
        }
    </script>
@endif

@endsection
