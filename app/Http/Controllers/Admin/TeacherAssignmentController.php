<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherAssignmentController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $assignments = TeacherAssignment::query()
            ->with(['teacher', 'group', 'subject'])
            ->latest()
            ->paginate(30);

        if ($request->expectsJson()) {
            return response()->json($assignments);
        }

        return view('admin.teacher-assignments.index', [
            'assignments' => $assignments,
            'teachers' => User::query()->where('role', User::ROLE_TEACHER)->orderBy('full_name')->get(),
            'groups' => Group::query()->orderBy('title')->get(),
            'subjects' => Subject::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:users,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
                Rule::unique('teacher_assignments')->where(fn ($query) => $query
                    ->where('teacher_id', $request->integer('teacher_id'))
                    ->where('group_id', $request->integer('group_id'))),
            ],
        ]);

        abort_unless(User::whereKey($data['teacher_id'])->where('role', User::ROLE_TEACHER)->exists(), 422);

        $assignment = TeacherAssignment::firstOrCreate($data);

        if ($request->expectsJson()) {
            return response()->json($assignment->load(['teacher', 'group', 'subject']), 201);
        }

        return redirect()->route('admin.teacher-assignments.index')->with('status', 'Доступ преподавателя выдан.');
    }

    public function update(Request $request, TeacherAssignment $teacher_assignment): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:users,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
                Rule::unique('teacher_assignments')->ignore($teacher_assignment)->where(fn ($query) => $query
                    ->where('teacher_id', $request->integer('teacher_id'))
                    ->where('group_id', $request->integer('group_id'))),
            ],
        ]);

        abort_unless(User::whereKey($data['teacher_id'])->where('role', User::ROLE_TEACHER)->exists(), 422);

        $teacher_assignment->update($data);

        if ($request->expectsJson()) {
            return response()->json($teacher_assignment->refresh()->load(['teacher', 'group', 'subject']));
        }

        return redirect()->route('admin.teacher-assignments.index')->with('status', 'Доступ преподавателя обновлен.');
    }

    public function destroy(Request $request, TeacherAssignment $teacher_assignment): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $teacher_assignment->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('admin.teacher-assignments.index')->with('status', 'Доступ преподавателя отозван.');
    }
}
