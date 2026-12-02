<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\ALSubjects;
use App\Models\OLSubjects;
use App\Models\StudentMark;
use Illuminate\Routing\Controller;

class LeaderboardController extends Controller
{
    public function index(): View
    {
        $rawMarks = StudentMark::with(['student', 'alSubject', 'olSubject'])
            ->whereHas('student', fn ($q) => $q->where('role', 'student'))
            ->get();

        $usedCodes = $rawMarks->pluck('subject_code')->unique();

        $alSubjects = ALSubjects::whereIn('subject_code', $usedCodes)->get();
        $olSubjects = OLSubjects::whereIn('subject_code', $usedCodes)->get();

        $subjects = $alSubjects->concat($olSubjects)
            ->map(fn ($sub) => [
                'k' => $sub->subject_code,
                'n' => $sub->name,
                's' => strlen($sub->name) > 12 ? substr($sub->name, 0, 10).'..' : $sub->name,
            ])
            ->values();

        if ($subjects->isEmpty()) {
            $subjects = $usedCodes->map(fn ($code) => [
                'k' => $code,
                'n' => $code,
                's' => $code,
            ])->values();
        }

        // 3. Available Terms
        $terms = $rawMarks->pluck('exam_title')->unique()->sort()->values();
        if ($terms->isEmpty()) {
            $terms = collect(['Term 1', 'Term 2', 'Term 3']);
        }

        $records = $rawMarks
            ->groupBy(fn ($item) => $item->user_id.'_'.$item->exam_title)
            ->map(function ($group) {
                $first = $group->first();
                $student = $first->student;

                $marksMap = [];
                foreach ($group as $row) {
                    $marksMap[$row->subject_code] = round((float) $row->marks, 2);
                }

                $section = $first->alSubject ? 'A/L' : 'O/L';

                return [
                    'id' => 'STU-'.str_pad($student->id, 4, '0', STR_PAD_LEFT),
                    'name' => $student->name,
                    'section' => $section,
                    'term' => $first->exam_title,
                    'marks' => $marksMap,
                    'avg' => round($group->avg('marks'), 2),
                ];
            })
            ->values();

        return view('pages.leaderboard', compact('records', 'subjects', 'terms'));
    }
}
