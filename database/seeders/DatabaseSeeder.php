<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Group;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['login' => 'AdminDemo'],
            ['full_name' => 'Администратор', 'password' => 'password', 'role' => User::ROLE_ADMIN],
        );

        $teacher = User::firstOrCreate(
            ['login' => 'MIvanova'],
            ['full_name' => 'Иванова Мария Сергеевна', 'password' => 'password', 'role' => User::ROLE_TEACHER],
        );

        $students = collect([
            ['full_name' => 'Петров Алексей Игоревич', 'login' => 'S000000001'],
            ['full_name' => 'Смирнова Анна Дмитриевна', 'login' => 'S000000002'],
            ['full_name' => 'Кузнецов Максим Олегович', 'login' => 'S000000003'],
        ])->map(fn (array $student) => User::firstOrCreate(
            ['login' => $student['login']],
            ['full_name' => $student['full_name'], 'password' => 'password', 'role' => User::ROLE_STUDENT],
        ));

        $group = Group::firstOrCreate(
            ['title' => 'ИС-21'],
            ['course_number' => 2],
        );

        $subjects = collect([
            ['title' => 'Базы данных', 'hours_count' => 96],
            ['title' => 'Web-разработка', 'hours_count' => 112],
            ['title' => 'Архитектура ПО', 'hours_count' => 72],
        ])->map(fn (array $subject) => Subject::firstOrCreate(
            ['title' => $subject['title']],
            ['hours_count' => $subject['hours_count']],
        ));

        $group->students()->syncWithoutDetaching($students->pluck('id'));

        foreach ($subjects as $subject) {
            TeacherAssignment::firstOrCreate([
                'teacher_id' => $teacher->id,
                'group_id' => $group->id,
                'subject_id' => $subject->id,
            ]);
        }

        foreach ($students as $index => $student) {
            foreach ($subjects as $subjectIndex => $subject) {
                Grade::firstOrCreate([
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'date' => now()->subDays($subjectIndex + 2)->toDateString(),
                ], [
                    'teacher_id' => $teacher->id,
                    'grade_value' => 3 + (($index + $subjectIndex) % 3),
                    'type' => $subjectIndex === 0 ? Grade::TYPE_EXAM : Grade::TYPE_DAILY,
                    'comment' => 'Демо-оценка',
                ]);
            }
        }

        $admin->save();
    }
}
