<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentMarksSeeder extends Seeder
{
    public function run(): void
    {
        //
        $students = User::where('role', 'student')->get();

        //
        $teachers = DB::table('teachers')->where('is_active', 1)->get();

        if ($students->isEmpty() || $teachers->isEmpty()) {
            $this->command->warn('Students හෝ Teachers ලා database එකේ නැත!');

            return;
        }

        //
        $subjects = collect();
        if (Schema::hasTable('subjects')) {
            $subjects = DB::table('subjects')->get();
        }

        // Fallback: subjects table
        if ($subjects->isEmpty()) {
            $subjects = collect([
                (object) ['subject_code' => 'AL01-SI', 'name' => 'Combined Mathematics', 'section' => 'AL'],
            ]);
        }

        $exams = ['Term 1', 'Term 2', 'Term 3'];
        $now = now();

        foreach ($students as $student) {
            //
            $selectedSubjects = $subjects->random(min(4, $subjects->count()));

            foreach ($selectedSubjects as $subject) {
                //
                $matchedTeacher = $teachers->first(function ($teacher) use ($subject) {
                    $specs = json_decode($teacher->specialization, true) ?? [];

                    return isset($subject->name) && in_array($subject->name, $specs);
                });

                //
                $teacherId = $matchedTeacher ? $matchedTeacher->id : $teachers->random()->id;

                foreach ($exams as $examTitle) {
                    //
                    $exists = DB::table('student_marks')
                        ->where('user_id', $student->id)
                        ->where('subject_code', $subject->subject_code)
                        ->where('exam_title', $examTitle)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $mark = rand(35, 98) + (rand(0, 3) * 0.25);

                    $remark = match (true) {
                        $mark >= 75 => 'Excellent performance! Keep it up.',
                        $mark >= 65 => 'Very good work.',
                        $mark >= 50 => 'Good effort, can do better.',
                        default => 'Needs improvement.',
                    };

                    DB::table('student_marks')->insert([
                        'subject_code' => $subject->subject_code,
                        'user_id' => $student->id,
                        'teacher_id' => $teacherId,
                        'exam_title' => $examTitle,
                        'marks' => $mark,
                        'remarks' => $remark,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        $this->command->info('Student marks seeded successfully for all students!');
    }
}
