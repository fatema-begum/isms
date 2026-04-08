@extends('teacher.admin_master')
@section('teacher')

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div class="animate-in fade-in slide-in-from-left-4 duration-700">
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Exam Marks</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">{{__('Add Exam Marks')}}</h2>
    </div>
    
    @if(Route::currentRouteName() == 'teacher.get.students.for.add.exam.marks')
        <div class="bg-indigo-50 border border-indigo-100 rounded-lg px-4 py-2 shadow-sm animate-in fade-in slide-in-from-right-4 duration-700 delay-200">
            <h6 class="text-xs font-bold text-indigo-800 mb-0">
                <span class="text-indigo-500 uppercase tracking-wider text-[10px]">{{__('Exam:')}}</span> {{ $examName }} |
                <span class="text-indigo-500 uppercase tracking-wider text-[10px]">{{__('Class:')}}</span>
                {{ $className }}-{{ $sectionName }} |
                <span class="text-indigo-500 uppercase tracking-wider text-[10px]">{{__('Subject:')}}</span>
                {{ $subjectName }}
            </h6>
        </div>
    @endif
</div>

<!-- Selection Filter Card -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden mb-6 animate-in zoom-in-95 duration-500">
    <div class="p-5">
        <form method="post" action="{{ route('teacher.get.students.for.add.exam.marks') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Exam')}}</label>
                    <select required name="exam_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Select Exam--</option>
                        @foreach($allExam as $examitems)
                            <option value="{{$examitems->id}}" {{ isset($request) && $request->exam_id == $examitems->id ? 'selected' : '' }}>{{$examitems->exam_name}}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Class')}}</label>
                    <select required name="class_id" id="class_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        <option value="">--Class--</option>
                        @foreach($acClass as $items)
                            <option value="{{$items->id}}" {{ isset($request) && $request->class_id == $items->id ? 'selected' : '' }}>{{$items->class_name}}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Section')}}</label>
                    <select required name="section_id" id="section_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        @if(isset($request) && $request->section_id)
                            <option value="{{$request->section_id}}">{{ $sectionName }}</option>
                        @else
                            <option value="">--Section--</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">{{__('Subject')}}</label>
                    <select required name="subject_id" id="subject_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3.5 text-sm font-medium text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm appearance-none cursor-pointer">
                        @if(isset($request) && $request->subject_id)
                            <option value="{{$request->subject_id}}">{{ $subjectName }}</option>
                        @else
                            <option value="">--Subject--</option>
                        @endif
                    </select>
                </div>

                <div>
                    <button class="w-full bg-primary hover:bg-[#0F4C81] text-white py-2.5 px-4 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2" type="submit">
                        <span class="material-symbols-outlined !text-[18px]">search</span> {{__('Get Students')}}
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- Student Marks Table -->
@if(Route::currentRouteName() == 'teacher.get.students.for.add.exam.marks')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200/60 overflow-hidden animate-in slide-in-from-bottom-8 duration-1000 delay-300">
        <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-tertiary">checklist</span>
            <h3 class="text-sm font-bold font-headline text-slate-800">{{__('Enter Marks')}}</h3>
        </div>

        <div class="p-0 overflow-x-auto">
            <form method="post" action="{{ route('teacher.store.exam.marks') }}">
                @csrf
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center w-12 italic">#</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{__('Photo')}}</th>
                            <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">{{__('Student info')}}</th>
                            @foreach($marksDistributions as $dist)
                                <th class="py-3 px-5 bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest text-center">
                                    {{ $dist->marks_distributions_name }}
                                    <span class="block text-[10px] text-primary/70 mt-0.5">Max: {{ $dist->marks_alloted }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php $id = 1; @endphp
                        @foreach($studentsandRel as $student)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="py-4 px-5 text-[12px] font-bold text-slate-400 text-center">{{ $id++ }}</td>
                                <td class="py-4 px-5">
                                    <img class="w-10 h-10 rounded-lg object-cover border border-slate-200 shadow-sm" src="{{(!empty($student->student_image) ? url('upload/student_image/' . $student->student_image) : url('upload/default-image.png'))}}" alt="S">
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-bold text-[13px] text-slate-800">{{ $student->student_name }}</div>
                                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">{{__('ID:')}} <span class="text-secondary">{{ $student->student_id }}</span></div>
                                </td>

                                @foreach($marksDistributions as $dist)
                                    <td class="py-4 px-5 text-center align-middle">
                                        <input type="number" name="marksData[{{ $loop->parent->index }}][marks_obtained][{{ $dist->id }}]" class="w-24 mx-auto bg-white border border-slate-200 rounded-lg py-2 px-3 text-center text-sm font-bold text-slate-700 outline-none transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary/50 shadow-sm" min="0" max="{{ $dist->marks_alloted }}" value="{{ $student->marks_obtained[$dist->id] ?? '' }}" placeholder="-">
                                    </td>
                                @endforeach

                                <input type="hidden" name="marksData[{{ $loop->index }}][promotion_std_relation_id]" value="{{ $student->relation_id }}">
                                <input type="hidden" name="marksData[{{ $loop->index }}][exam_id]" value="{{ $request->exam_id }}">
                                <input type="hidden" name="marksData[{{ $loop->index }}][subject_id]" value="{{ $request->subject_id }}">
                            </tr>
                        @endforeach
                        @if(count($studentsandRel) == 0)
                            <tr>
                                <td colspan="100%" class="py-12 text-center text-slate-400 font-semibold italic">There are no students matching the filter criteria.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                @if(count($studentsandRel) > 0)
                    <div class="p-5 border-t border-slate-100 bg-slate-50 flex justify-end">
                        <button type="submit" class="bg-secondary hover:bg-[#8e6e3c] text-white px-8 py-3 rounded-lg text-sm font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined !text-[18px]">publish</span> {{__('Save Exam Marks')}}
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
@endif

@endsection
