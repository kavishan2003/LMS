@extends('layouts.admin')

@section('title', 'Events')

@section('content')

    <h1 class="text-2xl font-bold text-gray-800 mb-4">@yield('title')</h1>
    {{-- <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg">
        <h1>subjects works</h1>
    </div> --}}

    <div class="max-w-7xl mx-auto px-4 py-6">

        {{-- Success Alert --}}
        @if (session('success'))
            <div
                class="mb-4 p-3.5 text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
            </div>
        @endif

        {{-- Main Calendar Card --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-xs p-5">

            {{-- Top Bar: Title, Course Filter & New Event Button --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                <div class="flex flex-wrap items-center gap-4">
                    <h1 class="text-xl font-semibold text-gray-900">Calendar</h1>

                    {{-- Subject Filter Dropdown --}}
                    <form method="GET" action="{{ route('calendar.index') }}" class="flex items-center">
                        <input type="hidden" name="month" value="{{ $currentDate->month }}">
                        <input type="hidden" name="year" value="{{ $currentDate->year }}">
                        <select name="subject" onchange="this.form.submit()"
                            class="bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-56 p-2">
                            <option value="all" {{ $selectedSubject === 'all' ? 'selected' : '' }}>All Courses & General
                            </option>
                            @foreach ($subjects as $sub)
                                <option value="{{ $sub->subject_code }}"
                                    {{ $selectedSubject === $sub->subject_code ? 'selected' : '' }}>
                                    {{ $sub->subject_code }} - {{ $sub->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                {{-- Teacher Only: + New Event Button --}}
                @if (Auth::user()->role === 'teacher')
                    <button type="button" onclick="openCreateModal()" data-modal-target="event-form-modal"
                        data-modal-toggle="event-form-modal"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        New event
                    </button>
                @endif
            </div>

            {{-- Month Navigation Bar --}}
            <div class="flex items-center justify-between py-3 px-2 border-t border-gray-200">
                <a href="{{ route('calendar.index', ['month' => $prevMonth->month, 'year' => $prevMonth->year, 'subject' => $selectedSubject]) }}"
                    class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline">
                    ← {{ $prevMonth->format('F') }}
                </a>

                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $currentDate->format('F Y') }}
                </h2>

                <a href="{{ route('calendar.index', ['month' => $nextMonth->month, 'year' => $nextMonth->year, 'subject' => $selectedSubject]) }}"
                    class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline">
                    {{ $nextMonth->format('F') }} →
                </a>
            </div>

            {{-- Calendar Grid (Mon - Sun) --}}
            <div class="overflow-x-auto">
                <div class="min-w-[820px] border-t border-l border-gray-200">

                    {{-- Days Header --}}
                    <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200">
                        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                            <div class="py-2.5 px-3 text-xs font-semibold text-gray-700 border-r border-gray-200">
                                {{ $dayName }}
                            </div>
                        @endforeach
                    </div>

                    {{-- Calendar Dates Cells --}}
                    <div class="grid grid-cols-7">
                        @php $cursor = $startOfCalendar->copy(); @endphp

                        @while ($cursor <= $endOfCalendar)
                            @php
                                $dateKey = $cursor->format('Y-m-d');
                                $isCurrentMonth = $cursor->month === $currentDate->month;
                                $isToday = $cursor->isToday();
                                $dayEvents = $eventsByDate->get($dateKey, collect());
                            @endphp

                            <div
                                class="min-h-[125px] p-2 border-r border-b border-gray-200 flex flex-col justify-between transition-colors {{ $isCurrentMonth ? 'bg-white' : 'bg-gray-50/70' }}">
                                <div>
                                    {{-- Date Number + Quick Add for Teachers --}}
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span
                                            class="inline-flex items-center justify-center w-7 h-7 text-xs font-semibold rounded-full
                                        {{ $isToday ? 'bg-blue-600 text-white' : ($isCurrentMonth ? 'text-gray-800' : 'text-gray-400') }}">
                                            {{ $cursor->day }}
                                        </span>

                                        @if (Auth::user()->role === 'teacher' && $isCurrentMonth)
                                            <button type="button" onclick="openCreateModal('{{ $dateKey }}')"
                                                data-modal-target="event-form-modal" data-modal-toggle="event-form-modal"
                                                title="Add event on {{ $cursor->format('M d') }}"
                                                class="opacity-0 hover:opacity-100 focus:opacity-100 text-gray-400 hover:text-blue-600 text-xs px-1.5 py-0.5 rounded">
                                                +
                                            </button>
                                        @endif
                                    </div>

                                    {{-- Events List inside the Day Cell --}}
                                    <div class="space-y-1">
                                        @foreach ($dayEvents as $event)
                                            @php
                                                $dotColor = match ($event->type) {
                                                    'exam' => 'bg-red-500',
                                                    'assignment' => 'bg-orange-500',
                                                    'class' => 'bg-emerald-500',
                                                    default => 'bg-blue-600',
                                                };
                                                $eventPayload = [
                                                    'id' => $event->id,
                                                    'title' => $event->title,
                                                    'description' =>
                                                        $event->description ?? 'No additional description provided.',
                                                    'event_date' => $event->event_date->format('Y-m-d'),
                                                    'formatted_date' => $event->event_date->format('l, M d, Y'),
                                                    'event_time' => $event->event_time
                                                        ? \Carbon\Carbon::parse($event->event_time)->format('H:i')
                                                        : '',
                                                    'formatted_time' => $event->event_time
                                                        ? \Carbon\Carbon::parse($event->event_time)->format('h:i A')
                                                        : 'All Day',
                                                    'subject_code' => $event->subject_code ?? '',
                                                    'subject_name' => $event->subject
                                                        ? $event->subject->name
                                                        : 'General / All Courses',
                                                    'type' => $event->type,
                                                    'teacher_name' => $event->teacher->name ?? 'Teacher',
                                                    'update_url' => route('events.update', $event->id),
                                                    'delete_url' => route('events.destroy', $event->id),
                                                ];
                                            @endphp

                                            <button type="button" onclick='openEventDetails(@json($eventPayload))'
                                                data-modal-target="event-detail-modal"
                                                data-modal-toggle="event-detail-modal"
                                                class="w-full text-left group flex items-center gap-1.5 px-1.5 py-1 rounded text-xs hover:bg-blue-50 transition">
                                                <span class="w-2 h-2 rounded-full shrink-0 {{ $dotColor }}"></span>
                                                <span class="truncate font-medium text-blue-700 group-hover:underline">
                                                    {{ $event->title }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @php $cursor->addDay(); @endphp
                        @endwhile
                    </div>
                </div>
            </div>

            {{-- Footer Legend --}}
            <div
                class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-3 border-t border-gray-100 text-xs text-gray-500">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                        Exam</span>
                    <span class="inline-flex items-center gap-1.5"><span
                            class="w-2.5 h-2.5 rounded-full bg-orange-500"></span> Assignment Due</span>
                    <span class="inline-flex items-center gap-1.5"><span
                            class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Extra Class / Seminar</span>
                    <span class="inline-flex items-center gap-1.5"><span
                            class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> General Event</span>
                </div>
                <a href="{{ route('calendar.index') }}" class="text-blue-600 hover:underline">Jump to Today</a>
            </div>
        </div>
    </div>

    {{-- ================= MODAL 1: VIEW EVENT DETAILS (Students & Teachers) ================= --}}
    <div id="event-detail-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm">
                {{-- Header --}}
                <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-200">
                    <div>
                        <span id="detail-subject"
                            class="text-xs font-medium px-2.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200"></span>
                        <h3 id="detail-title" class="mt-2 text-lg font-semibold text-gray-900"></h3>
                    </div>
                    <button type="button" data-modal-hide="event-detail-modal"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                        ✕
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-4 md:p-5 space-y-3 text-sm text-gray-600">
                    <div
                        class="flex items-center gap-4 text-xs text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span><strong>Date:</strong> <span id="detail-date"></span></span>
                        <span>•</span>
                        <span><strong>Time:</strong> <span id="detail-time"></span></span>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-700 uppercase mb-1">Description</p>
                        <p id="detail-description" class="text-gray-700 whitespace-pre-line leading-relaxed"></p>
                    </div>

                    <p class="text-xs text-gray-400 pt-2">Posted by: <span id="detail-teacher"
                            class="font-medium text-gray-600"></span></p>
                </div>

                {{-- Footer (Teacher Edit & Delete Buttons) --}}
                <div class="flex items-center justify-between p-4 md:p-5 border-t border-gray-200 bg-gray-50 rounded-b-lg">
                    @if (Auth::user()->role === 'teacher')
                        <div class="flex items-center gap-2">
                            <button type="button" id="btn-edit-event" data-modal-hide="event-detail-modal"
                                data-modal-target="event-form-modal" data-modal-toggle="event-form-modal"
                                class="px-3.5 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                Edit Event
                            </button>

                            <form id="delete-event-form" method="POST"
                                onsubmit="return confirm('Remove this event from the calendar?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3.5 py-2 text-xs font-medium text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-600 hover:text-white transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @else
                        <div></div>
                    @endif

                    <button type="button" data-modal-hide="event-detail-modal"
                        class="px-4 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MODAL 2: CREATE / EDIT EVENT (Teacher Only) ================= --}}
    @if (Auth::user()->role === 'teacher')
        <div id="event-form-modal" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-lg max-h-full">
                <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-200">
                        <h3 id="form-modal-heading" class="text-lg font-semibold text-gray-900">New Calendar Event</h3>
                        <button type="button" data-modal-hide="event-form-modal"
                            class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                            ✕
                        </button>
                    </div>

                    <form id="event-crud-form" action="{{ route('events.store') }}" method="POST"
                        class="p-4 md:p-5 space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="form-method" value="POST">

                        <div>
                            <label class="block mb-1 text-xs font-medium text-gray-700">Event Title *</label>
                            <input type="text" name="title" id="input-title" required
                                placeholder="e.g., Final Report Submission is due"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1 text-xs font-medium text-gray-700">Date *</label>
                                <input type="date" name="event_date" id="input-date" required
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>
                            <div>
                                <label class="block mb-1 text-xs font-medium text-gray-700">Time (Optional)</label>
                                <input type="time" name="event_time" id="input-time"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1 text-xs font-medium text-gray-700">Course / Subject</label>
                                <select name="subject_code" id="input-subject"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                    <option value="">All Courses (General)</option>
                                    @foreach ($subjects as $sub)
                                        <option value="{{ $sub->subject_code }}">{{ $sub->subject_code }} -
                                            {{ $sub->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-xs font-medium text-gray-700">Event Category *</label>
                                <select name="type" id="input-type" required
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                    <option value="general">General Event (Blue)</option>
                                    <option value="assignment">Assignment Due (Orange)</option>
                                    <option value="exam">Exam / Test (Red)</option>
                                    <option value="class">Extra Class / Seminar (Green)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block mb-1 text-xs font-medium text-gray-700">Description / Instructions</label>
                            <textarea name="description" id="input-description" rows="3"
                                placeholder="Enter event location, Zoom link, or guidelines..."
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                            <button type="button" data-modal-hide="event-form-modal"
                                class="px-4 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                Save Event
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        let selectedEventData = null;

        function openEventDetails(data) {
            selectedEventData = data;
            document.getElementById('detail-title').textContent = data.title;
            document.getElementById('detail-subject').textContent = data.subject_name;
            document.getElementById('detail-date').textContent = data.formatted_date;
            document.getElementById('detail-time').textContent = data.formatted_time;
            document.getElementById('detail-description').textContent = data.description;
            document.getElementById('detail-teacher').textContent = data.teacher_name;

            const deleteForm = document.getElementById('delete-event-form');
            if (deleteForm) {
                deleteForm.action = data.delete_url;
            }

            const editBtn = document.getElementById('btn-edit-event');
            if (editBtn) {
                editBtn.onclick = () => openEditModal(selectedEventData);
            }
        }

        function openCreateModal(defaultDate = '') {
            document.getElementById('form-modal-heading').textContent = 'New Calendar Event';
            document.getElementById('event-crud-form').action = "{{ route('events.store') }}";
            document.getElementById('form-method').value = 'POST';

            document.getElementById('input-title').value = '';
            document.getElementById('input-date').value = defaultDate;
            document.getElementById('input-time').value = '';
            document.getElementById('input-subject').value = '';
            document.getElementById('input-type').value = 'general';
            document.getElementById('input-description').value = '';
        }

        function openEditModal(data) {
            document.getElementById('form-modal-heading').textContent = 'Edit Calendar Event';
            document.getElementById('event-crud-form').action = data.update_url;
            document.getElementById('form-method').value = 'PUT';

            document.getElementById('input-title').value = data.title;
            document.getElementById('input-date').value = data.event_date;
            document.getElementById('input-time').value = data.event_time;
            document.getElementById('input-subject').value = data.subject_code;
            document.getElementById('input-type').value = data.type;
            document.getElementById('input-description').value = data.description ===
                'No additional description provided.' ? '' : data.description;
        }
    </script>
@endsection
