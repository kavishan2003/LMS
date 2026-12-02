<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class FeedbackController extends Controller
{
    /**
     * Display all user feedback and the submission form.
     */
    public function index(): View
    {
        $feedbacks = Feedback::with('user')
            ->latest()
            ->get();

        $averageRating = $feedbacks->count() > 0
            ? round($feedbacks->avg('rating'), 1)
            : 0;

        return view('pages.feedback', compact('feedbacks', 'averageRating'));
    }

    /**
     * Store a newly submitted feedback entry.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|min:5|max:1000',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Thank you! Your feedback has been posted.');
    }

    /**
     * Remove a feedback entry (owner or teacher/admin only).
     */
    public function destroy(Feedback $feedback): RedirectResponse
    {
        abort_if(
            Auth::id() !== $feedback->user_id && Auth::user()->role !== 'teacher',
            403
        );

        $feedback->delete();

        return back()->with('success', 'Feedback removed successfully.');
    }
}
