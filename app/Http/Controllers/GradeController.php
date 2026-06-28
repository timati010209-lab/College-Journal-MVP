<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Group;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $this->authorize('viewAny', Grade::class);

        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
        ]);

        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isStudent()) {
            return $this->studentDashboard($user, $filters);
        }

        return $this->teacherDashboard($user, $filters);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:users,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'grade_value' => ['required', 'integer', 'min:1', 'max:5'],
            'type' => ['required', Rule::in([Grade::TYPE_DAILY, Grade::TYPE_EXAM])],
            'date' => ['required', 'date'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = User::where('role', User::ROLE_STUDENT)->findOrFail($data['student_id']);
        $subject = Subject::findOrFail($data['subject_id']);

        $this->authorize('create', [Grade::class, $student, $subject]);

        Grade::create([
            ...$data,
            'teacher_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Оценка сохранена.');
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $this->authorize('update', $grade);

        $data = $request->validate([
            'grade_value' => ['required', 'integer', 'min:1', 'max:5'],
            'type' => ['required', Rule::in([Grade::TYPE_DAILY, Grade::TYPE_EXAM])],
            'date' => ['required', 'date'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $grade->update($data);

        return back()->with('status', 'Оценка обновлена.');
    }

    public function getStudentReport(Request $request, User $student): JsonResponse
    {
        abort_unless($student->isStudent(), 404);

        if ($request->user()->isStudent()) {
            abort_unless($request->user()->is($student), 403);
        }

        if ($request->user()->isTeacher()) {
            $hasAccess = $request->user()->teacherAssignments()
                ->whereHas('group.students', fn ($query) => $query->whereKey($student->id))
                ->exists();

            abort_unless($hasAccess, 403);
        }

        $summary = Grade::query()
            ->where('student_id', $student->id)
            ->join('subjects', 'subjects.id', '=', 'grades.subject_id')
            ->select([
                'subjects.id as subject_id',
                'subjects.title as subject_title',
                DB::raw('round(avg(grades.grade_value), 2) as average_grade'),
                DB::raw('count(grades.id) as grades_count'),
                DB::raw("sum(case when grades.type = 'exam' then 1 else 0 end) as exams_count"),
            ])
            ->groupBy('subjects.id', 'subjects.title')
            ->orderBy('subjects.title')
            ->get();

        $overallAverage = Grade::query()
            ->where('student_id', $student->id)
            ->avg('grade_value');

        return response()->json([
            'student' => [
                'id' => $student->id,
                'full_name' => $student->full_name,
            ],
            'overall_average' => $overallAverage ? round((float) $overallAverage, 2) : null,
            'subjects' => $summary,
        ]);
    }

    private function teacherDashboard(User $user, array $filters): View
    {
        $assignments = $user->isAdmin()
            ? Group::query()->with('students')->orderBy('title')->get()
            : Group::query()
                ->whereHas('teacherAssignments', fn ($query) => $query->where('teacher_id', $user->id))
                ->with('students')
                ->orderBy('title')
                ->get();

        $selectedGroup = $assignments->firstWhere('id', (int) ($filters['group_id'] ?? 0)) ?? $assignments->first();

        $subjects = $user->isAdmin()
            ? Subject::query()->orderBy('title')->get()
            : Subject::query()
                ->whereHas('teacherAssignments', fn ($query) => $query->where('teacher_id', $user->id))
                ->orderBy('title')
                ->get();

        $selectedSubject = $subjects->firstWhere('id', (int) ($filters['subject_id'] ?? 0)) ?? $subjects->first();

        $dates = collect(range(0, 13))
            ->map(fn (int $offset) => now()->subDays(13 - $offset)->toDateString());

        if (! empty($filters['date_from']) || ! empty($filters['date_to'])) {
            $dateFrom = $filters['date_from'] ?? $filters['date_to'];
            $dateTo = $filters['date_to'] ?? $filters['date_from'];

            $dates = collect(\Carbon\CarbonPeriod::create($dateFrom, $dateTo))
                ->map(fn ($date) => $date->toDateString());
        }

        $grades = Grade::query()
            ->when($selectedGroup, fn ($query) => $query->whereHas('student.groups', fn ($groupQuery) => $groupQuery->whereKey($selectedGroup->id)))
            ->when($selectedSubject, fn ($query) => $query->where('subject_id', $selectedSubject->id))
            ->whereIn('date', $dates)
            ->with(['student', 'subject'])
            ->get()
            ->groupBy(fn (Grade $grade) => $grade->student_id.'_'.$grade->date->toDateString());

        return view('teacher.grades.index', [
            'groups' => $assignments,
            'selectedGroup' => $selectedGroup,
            'subjects' => $subjects,
            'selectedSubject' => $selectedSubject,
            'dates' => $dates,
            'grades' => $grades,
            'filters' => $filters,
        ]);
    }

    private function studentDashboard(User $student, array $filters): View
    {
        $student->loadMissing('groups');

        $subjects = Subject::query()
            ->with(['grades' => fn ($query) => $query
                ->where('student_id', $student->id)
                ->when($filters['date_from'] ?? null, fn ($gradeQuery, $date) => $gradeQuery->whereDate('date', '>=', $date))
                ->when($filters['date_to'] ?? null, fn ($gradeQuery, $date) => $gradeQuery->whereDate('date', '<=', $date))
                ->latest('date')
                ->limit(6)])
            ->whereHas('grades', fn ($query) => $query
                ->where('student_id', $student->id)
                ->when($filters['subject_id'] ?? null, fn ($gradeQuery, $subjectId) => $gradeQuery->where('subject_id', $subjectId)))
            ->orderBy('title')
            ->get();

        $averages = Grade::query()
            ->where('student_id', $student->id)
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->when($filters['subject_id'] ?? null, fn ($query, $subjectId) => $query->where('subject_id', $subjectId))
            ->select('subject_id', DB::raw('round(avg(grade_value), 2) as average_grade'))
            ->groupBy('subject_id')
            ->pluck('average_grade', 'subject_id');

        $overallAverage = Grade::query()
            ->where('student_id', $student->id)
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->avg('grade_value');

        return view('student.dashboard', [
            'student' => $student,
            'studentGroup' => $student->groups->first(),
            'subjects' => $subjects,
            'averages' => $averages,
            'overallAverage' => $overallAverage ? round((float) $overallAverage, 2) : null,
            'filters' => $filters,
        ]);
    }
}
