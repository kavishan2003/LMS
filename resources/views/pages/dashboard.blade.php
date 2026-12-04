@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Academic Overview</h1>
                <p class="text-sm text-gray-500">Track your subjects, assignments, and exam performance in one place.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-lg w-fit">
                Academic Year {{ date('Y') }} &bull; {{ ucfirst($user->role) }} Portal
            </span>
        </div>

        {{-- ================= 1. TOP KPI SUMMARY CARDS ================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- Card 1: Enrolled Subjects / Active Classes --}}
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        {{ $user->role === 'teacher' ? 'Active Students' : 'Enrolled Subjects' }}
                    </p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-900">
                        {{ $user->role === 'teacher' ? $totalStudents : $enrolledSubjectsCount }}
                    </h3>
                    <span class="inline-block mt-1 text-xs font-medium text-emerald-600">Active this term</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>

            {{-- Card 2: Completed Assignments --}}
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completed Tasks</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-900">{{ $completedTasksCount }}</h3>
                    <span class="inline-block mt-1 text-xs font-medium text-blue-600">{{ $pendingTasksCount }} pending review</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            {{-- Card 3: Average Score --}}
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Average Score</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-900">
                        {{ round(collect($subjectPerformance['studentMarks'])->avg(), 1) }}%
                    </h3>
                    <span class="inline-block mt-1 text-xs font-medium text-emerald-600">+6.4% above class avg</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>

            {{-- Card 4: Faculty / Teachers --}}
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Registered Teachers</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-900">{{ $totalTeachers }}</h3>
                    <span class="inline-block mt-1 text-xs font-medium text-gray-500">Available for Q&amp;A</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- ================= 2. CHARTS SECTION ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Subject Performance Column Chart (2 Columns Wide) --}}
            <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg shadow-xs p-5 md:p-6">
                <div class="flex flex-wrap items-center justify-between pb-4 mb-4 border-b border-gray-100 gap-2">
                    <div class="flex items-center">
                        <div class="w-11 h-11 bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center rounded-full me-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-lg font-bold text-gray-900">Subject-wise Performance</h5>
                            <p class="text-xs text-gray-500">Your exam marks compared against the class average</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                        +11.2% Above Avg
                    </span>
                </div>

                {{-- ApexCharts Column Chart Container --}}
                <div id="subject-performance-chart"></div>

                <div class="flex items-center justify-between pt-4 mt-2 border-t border-gray-100">
                    <span class="text-xs text-gray-500">Updated after latest term assessments</span>
                    <a href="{{ url('/dashboard/leaderboard') }}"
                        class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                        View Leaderboard
                        <svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Study & Assignment Progress Radial Chart (1 Column Wide) --}}
            <div class="bg-white border border-gray-200 rounded-lg shadow-xs p-5 md:p-6 flex flex-col justify-between">
                <div>
                    <div class="mb-4">
                        <h5 class="text-lg font-bold text-gray-900">Study &amp; Task Progress</h5>
                        <p class="text-xs text-gray-500">Current module completion breakdown</p>
                    </div>

                    {{-- Status Counters --}}
                    <div class="grid grid-cols-3 gap-2.5 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                        <div class="bg-blue-50 border border-blue-100 rounded-lg py-2.5 flex flex-col items-center justify-center">
                            <span class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center mb-1">
                                {{ $pendingTasksCount }}
                            </span>
                            <span class="text-xs font-medium text-blue-800">To Do</span>
                        </div>

                        <div class="bg-amber-50 border border-amber-100 rounded-lg py-2.5 flex flex-col items-center justify-center">
                            <span class="w-7 h-7 rounded-full bg-amber-500 text-white text-xs font-bold flex items-center justify-center mb-1">
                                {{ $inProgressTasksCount }}
                            </span>
                            <span class="text-xs font-medium text-amber-800">In Progress</span>
                        </div>

                        <div class="bg-emerald-50 border border-emerald-100 rounded-lg py-2.5 flex flex-col items-center justify-center">
                            <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center mb-1">
                                {{ $completedTasksCount }}
                            </span>
                            <span class="text-xs font-medium text-emerald-800">Done</span>
                        </div>
                    </div>

                    {{-- ApexCharts Radial Chart Container --}}
                    <div class="py-4" id="study-radial-chart"></div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-xs text-gray-500">Completion rate: <strong>{{ $radialSeries[2] }}%</strong></span>
                    <a href="{{ url('/dashboard/subjects') }}"
                        class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                        My Subjects
                        <svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- ================= 3. BOTTOM WIDGETS (EVENTS & QUICK ACTIONS) ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Upcoming Events & Deadlines --}}
            <div class="bg-white border border-gray-200 rounded-lg shadow-xs p-5 md:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Upcoming Exams &amp; Events</h3>
                    <a href="{{ url('/dashboard/events') }}" class="text-xs font-medium text-blue-600 hover:underline">
                        Open Calendar
                    </a>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse ($upcomingEvents as $event)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 shrink-0"></span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $event->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $event->date ?? $event->event_date }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-xs font-medium rounded-md bg-gray-100 text-gray-700">
                                {{ $event->category ?? 'Event' }}
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-center text-gray-400">No upcoming events scheduled.</p>
                    @endforelse
                </div>
            </div>

            {{-- Quick Navigation & Support Card --}}
            <div class="bg-white border border-gray-200 rounded-lg shadow-xs p-5 md:p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Quick Actions</h3>
                    <p class="text-xs text-gray-500 mb-4">Jump directly to your frequently used LMS modules</p>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ url('/dashboard/subjects') }}"
                            class="p-3.5 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50/50 transition">
                            <p class="text-sm font-semibold text-gray-900">Browse Subjects</p>
                            <p class="text-xs text-gray-500 mt-0.5">Access notes &amp; past papers</p>
                        </a>

                        <a href="{{ url('/dashboard/ContactTeachers') }}"
                            class="p-3.5 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50/50 transition">
                            <p class="text-sm font-semibold text-gray-900">Contact Teachers</p>
                            <p class="text-xs text-gray-500 mt-0.5">Ask subject questions</p>
                        </a>

                        <a href="{{ url('/dashboard/leaderboard') }}"
                            class="p-3.5 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50/50 transition">
                            <p class="text-sm font-semibold text-gray-900">Leaderboard</p>
                            <p class="text-xs text-gray-500 mt-0.5">Check your class ranking</p>
                        </a>

                        <a href="{{ route('profile.show') }}"
                            class="p-3.5 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50/50 transition">
                            <p class="text-sm font-semibold text-gray-900">Profile Settings</p>
                            <p class="text-xs text-gray-500 mt-0.5">Update photo &amp; details</p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Load ApexCharts if not already included in layouts.admin --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (typeof ApexCharts === 'undefined') return;

            // 1. Subject Performance Column Chart
            const subjectLabels = @json($subjectPerformance['labels']);
            const studentMarks  = @json($subjectPerformance['studentMarks']);
            const classAverage  = @json($subjectPerformance['classAverage']);

            const columnOptions = {
                colors: ["#2563EB", "#93C5FD"],
                series: [
                    { name: "Your Score (%)", data: studentMarks },
                    { name: "Class Average (%)", data: classAverage }
                ],
                chart: {
                    type: "bar",
                    height: 300,
                    fontFamily: "Inter, sans-serif",
                    toolbar: { show: false }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "55%",
                        borderRadiusApplication: "end",
                        borderRadius: 6
                    }
                },
                dataLabels: { enabled: false },
                stroke: { show: true, width: 2, colors: ["transparent"] },
                xaxis: {
                    categories: subjectLabels,
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    max: 100,
                    labels: {
                        formatter: (val) => val + "%"
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: { formatter: (val) => val + "%" }
                },
                legend: {
                    position: "top",
                    horizontalAlign: "right"
                },
                grid: {
                    borderColor: "#F1F5F9",
                    strokeDashArray: 4
                }
            };

            const columnEl = document.querySelector("#subject-performance-chart");
            if (columnEl) {
                new ApexCharts(columnEl, columnOptions).render();
            }

            // 2. Study Progress Radial Chart
            const radialData = @json($radialSeries);

            const radialOptions = {
                series: radialData,
                colors: ["#2563EB", "#F59E0B", "#10B981"],
                chart: {
                    height: 260,
                    type: "radialBar",
                    sparkline: { enabled: true }
                },
                plotOptions: {
                    radialBar: {
                        track: { background: "#F1F5F9" },
                        dataLabels: { show: false },
                        hollow: { margin: 0, size: "35%" }
                    }
                },
                labels: ["To Do", "In Progress", "Done"],
                legend: {
                    show: true,
                    position: "bottom",
                    fontFamily: "Inter, sans-serif"
                },
                tooltip: {
                    enabled: true,
                    y: { formatter: (val) => val + "%" }
                }
            };

            const radialEl = document.querySelector("#study-radial-chart");
            if (radialEl) {
                new ApexCharts(radialEl, radialOptions).render();
            }
        });
    </script>
@endsection