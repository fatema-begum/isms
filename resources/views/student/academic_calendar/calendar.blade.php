@extends('student.student_master')
@section('student')

<!-- Calendar Library Dependencies -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 animate-in fade-in slide-in-from-left-4 duration-700">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-primary mb-1">Academic Hub</p>
        <h2 class="text-2xl font-extrabold text-on-surface font-headline tracking-tight">Institutional Calendar</h2>
    </div>
    <div class="flex items-center gap-4">
        <div class="flex flex-col text-right">
             <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Viewing Active Session</p>
             <p class="text-xs font-black text-primary uppercase mt-1 tracking-tight italic">{{ date('Y') }} Scholastic Year</p>
        </div>
        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-primary group hover:bg-primary hover:text-white transition-all duration-500">
             <span class="material-symbols-outlined !text-2xl group-hover:rotate-12 transition-transform">event_available</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-10 pb-12">
    
    <!-- Calendar Section -->
    <div class="xl:col-span-8">
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-primary/5 border border-slate-100 p-8 overflow-hidden animate-in zoom-in-95 duration-700">
            <div id='calendar' class="full-calendar-custom"></div>
        </div>
    </div>

    <!-- Holidays List Section -->
    <div class="xl:col-span-4 space-y-8 animate-in slide-in-from-right-8 duration-1000 delay-300">
        
        <div class="bg-slate-50/50 rounded-3xl p-6 border border-slate-200/50">
            <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2.5 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Upcoming Holidays
            </h3>
            
            <div class="space-y-4 max-h-[600px] overflow-y-auto no-scrollbar pr-2">
                @forelse($holidays as $item)
                    @php
                        $isUpcoming = \Carbon\Carbon::parse($item->start_date)->isFuture();
                        $isToday = \Carbon\Carbon::parse($item->start_date)->isToday();
                    @endphp
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm group hover:border-primary/20 hover:shadow-md transition-all duration-300 relative overflow-hidden {{ $isToday ? 'ring-2 ring-primary/20' : '' }}">
                        @if($isToday)
                            <div class="absolute top-0 right-0 px-3 py-1 bg-primary text-white text-[8px] font-black uppercase rounded-bl-xl tracking-widest">Ongoing Today</div>
                        @endif
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl {{ $isUpcoming ? 'bg-indigo-50 text-indigo-500' : 'bg-slate-50 text-slate-400' }} flex flex-col items-center justify-center shrink-0 border border-slate-100/50">
                                <span class="text-[11px] font-black uppercase leading-none">{{ \Carbon\Carbon::parse($item->start_date)->format('M') }}</span>
                                <span class="text-base font-black leading-none mt-1">{{ \Carbon\Carbon::parse($item->start_date)->format('d') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-[13px] font-black text-slate-800 uppercase tracking-tight truncate group-hover:text-primary transition-colors">{{ $item->title }}</h4>
                                <div class="flex items-center gap-2 mt-1.5">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1">
                                        <span class="material-symbols-outlined !text-[12px]">schedule</span>
                                        {{ \Carbon\Carbon::parse($item->start_date)->format('D, M d') }}
                                    </span>
                                    @if($item->end_date && $item->end_date != $item->start_date)
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        @php
                                            $diff = \Carbon\Carbon::parse($item->start_date)->diffInDays(\Carbon\Carbon::parse($item->end_date)) + 1;
                                        @endphp
                                        <span class="text-[9px] font-black text-secondary uppercase">{{ $diff }} Days</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center bg-white rounded-2xl border border-dashed border-slate-200">
                        <span class="material-symbols-outlined !text-3xl text-slate-300 mb-2">event_busy</span>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-tight">No institutional events found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Support Box -->
        <div class="bg-primary/5 rounded-3xl p-6 border border-primary/10 overflow-hidden relative group">
            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-1000"></div>
            <div class="relative z-10">
                <h4 class="text-xs font-black text-primary uppercase tracking-widest mb-2">Academic Support</h4>
                <p class="text-[11px] font-bold text-slate-600 leading-relaxed mb-4 uppercase tracking-tighter">Questions about special leaves or event participation? Contact the registrar's office during office hours.</p>
                <a href="#" class="inline-flex items-center bg-primary text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-primary/20 hover:shadow-xl hover:-translate-y-1 transition-all">
                    Office Directory
                    <span class="material-symbols-outlined !text-sm ml-2">arrow_forward</span>
                </a>
            </div>
        </div>

    </div>

</div>

<style>
    .fc { font-family: 'Inter', sans-serif; --fc-border-color: #f1f5f9; --fc-daygrid-dot-event-dot-width: 6px; }
    .fc .fc-toolbar-title { font-size: 1.125rem !important; font-weight: 900 !important; text-transform: uppercase !important; letter-spacing: 0.1em !important; font-family: 'Manrope', sans-serif; color: #1e293b; }
    .fc .fc-button-primary { background-color: transparent !important; border: 1px solid #e2e8f0 !important; color: #475569 !important; font-size: 0.75rem !important; font-weight: 900 !important; text-transform: uppercase !important; padding: 0.6rem 1.2rem !important; border-radius: 1rem !important; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important; }
    .fc .fc-button-primary:hover { background-color: #f8fafc !important; color: #1a56db !important; border-color: #cbd5e1 !important; }
    .fc .fc-button-active { background-color: #455f88 !important; color: white !important; border-color: #455f88 !important; }
    .fc th { padding: 1.2rem 0 !important; border: none !important; font-size: 0.75rem !important; font-weight: 900 !important; text-transform: uppercase !important; letter-spacing: 0.1em !important; color: #94a3b8 !important; }
    .fc .fc-daygrid-day-number { font-size: 0.875rem !important; font-weight: 800 !important; color: #64748b !important; padding: 1rem !important; text-decoration: none !important; }
    .fc .fc-day-today { background-color: #f8fafc !important; border-radius: 0.5rem !important; }
    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number { color: #1a56db !important; }
    .fc-event { border: none !important; padding: 4px 8px !important; margin: 2px !important; border-radius: 8px !important; cursor: pointer; transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
    .fc-event:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .fc-daygrid-event-dot { border: none !important; margin: 0 4px 0 0 !important; }
    .fc-event-title { font-size: 9px !important; font-weight: 900 !important; text-transform: uppercase !important; letter-spacing: 0.05em !important; }
    .fc-scrollgrid { border: none !important; }
    .fc-v-event, .fc-h-event { background-color: #ea580c !important; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            events: [
                @foreach($holidays as $item)
                {
                    title: '{{ $item->title }}',
                    start: '{{ $item->start_date }}',
                    @if($item->end_date)
                    end: '{{ \Carbon\Carbon::parse($item->end_date)->addDay()->toDateString() }}',
                    @endif
                    backgroundColor: '#1a56db',
                    borderColor: '#1e40af',
                    extendedProps: {
                        description: '{{ $item->description }}'
                    }
                },
                @endforeach
            ],
            eventClick: function(info) {
                Swal.fire({
                    title: '<span class="text-xs font-black uppercase tracking-[0.2em] text-primary">' + info.event.title + '</span>',
                    html: '<div class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mt-2">' + (info.event.extendedProps.description || 'No description available for this institutional event.') + '</div>',
                    confirmButtonText: 'Great!',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'bg-primary text-white px-8 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-primary/20 hover:shadow-2xl transition-all',
                        popup: 'rounded-3xl border border-slate-100 shadow-2xl p-10 select-none'
                    }
                });
            }
        });
        calendar.render();
    });
</script>

@endsection
