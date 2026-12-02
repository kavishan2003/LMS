<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\ALSubjects;
use App\Models\OLSubjects;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get month & year from query params (or default to current month)
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);
        $selectedSubject = $request->query('subject', 'all');

        $currentDate = Carbon::createFromDate($year, $month, 1);
        $prevMonth = $currentDate->copy()->subMonth();
        $nextMonth = $currentDate->copy()->addMonth();

        // 2. Get week start and end dates for the calendar grid (from Monday to Sunday)
        $startOfCalendar = $currentDate->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $endOfCalendar = $currentDate->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        // 3. Events query
        $query = Event::with(['teacher', 'alSubject', 'olSubject'])
            ->whereBetween('event_date', [$startOfCalendar->toDateString(), $endOfCalendar->toDateString()])
            ->orderBy('event_time', 'asc');

        if ($selectedSubject !== 'all') {
            $query->where('subject_code', $selectedSubject);
        }

        // Group events by date for easy rendering in the calendar view
        $eventsByDate = $query->get()->groupBy(fn ($event) => $event->event_date->format('Y-m-d'));

        // 4. Get AL & OL Subjects for the dropdown
        $subjects = ALSubjects::all()->concat(OLSubjects::all());

        return view('pages.events', compact(
            'currentDate',
            'prevMonth',
            'nextMonth',
            'startOfCalendar',
            'endOfCalendar',
            'eventsByDate',
            'subjects',
            'selectedSubject'
        ));
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'teacher', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject_code' => 'nullable|string|max:50',
            'event_date' => 'required|date',
            'event_time' => 'nullable',
            'type' => 'required|in:exam,assignment,class,general',
            'description' => 'nullable|string|max:2000',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['subject_code'] = $request->subject_code ?: null;

        Event::create($validated);

        return back()->with('success', 'New event added to calendar.');
    }

    public function update(Request $request, Event $event)
    {
        abort_if(Auth::user()->role !== 'teacher', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject_code' => 'nullable|string|max:50',
            'event_date' => 'required|date',
            'event_time' => 'nullable',
            'type' => 'required|in:exam,assignment,class,general',
            'description' => 'nullable|string|max:2000',
        ]);

        $validated['subject_code'] = $request->subject_code ?: null;

        $event->update($validated);

        return back()->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        abort_if(Auth::user()->role !== 'teacher', 403);

        $event->delete(); // Soft delete the event

        return back()->with('success', 'Event removed from calendar.');
    }
}
