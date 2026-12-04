<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the role-aware LEARNMS dashboard with dynamic metrics and chart data.
     */
    public function index(): View
    {
        $user = Auth::user();

        // 1. KPI Summary Metrics (Pulls real counts if tables exist, with safe fallbacks)
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();

        $enrolledSubjectsCount = Schema::hasTable('student_subjects')
            ? DB::table('student_subjects')->where('user_id', $user->id)->count()
            : 9;

        $completedTasksCount = Schema::hasTable('assignment_submissions')
            ? DB::table('assignment_submissions')->where('user_id', $user->id)->count()
            : 18;

        $pendingTasksCount = 4;
        $inProgressTasksCount = 3;

        // 2. Radial Chart Percentages (To Do, In Progress, Completed)
        $totalTasks = max($completedTasksCount + $pendingTasksCount + $inProgressTasksCount, 1);
        $radialSeries = [
            round(($pendingTasksCount / $totalTasks) * 100),
            round(($inProgressTasksCount / $totalTasks) * 100),
            round(($completedTasksCount / $totalTasks) * 100),
        ];

        // 3. Subject-wise Performance Bar Chart Data
        $subjectPerformance = [
            'labels'       => ['Mathematics', 'Science', 'English', 'ICT', 'History', 'Sinhala'],
            'studentMarks' => [84, 78, 91, 95, 72, 86],
            'classAverage' => [71, 69, 76, 80, 68, 75],
        ];

        // 4. Upcoming Events / Deadlines (Pulls from events table if available)
        $upcomingEvents = Schema::hasTable('events')
            ? DB::table('events')->where('event_date', '>=', now())->orderBy('event_date')->limit(4)->get()
            : collect([
                (object) ['title' => 'Term 01 Mathematics Model Paper', 'category' => 'Exam', 'date' => now()->addDays(2)->format('M d, Y')],
                (object) ['title' => 'Science Practical Assessment', 'category' => 'Assignment', 'date' => now()->addDays(5)->format('M d, Y')],
                (object) ['title' => 'ICT Web Development Quiz', 'category' => 'Quiz', 'date' => now()->addDays(8)->format('M d, Y')],
            ]);

        return view('pages.dashboard', compact(
            'user',
            'totalStudents',
            'totalTeachers',
            'enrolledSubjectsCount',
            'completedTasksCount',
            'pendingTasksCount',
            'inProgressTasksCount',
            'radialSeries',
            'subjectPerformance',
            'upcomingEvents'
        ));
    }
}