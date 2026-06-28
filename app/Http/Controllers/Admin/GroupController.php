<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', Group::class);

        $groups = Group::query()
            ->with(['students', 'teacherAssignments.teacher', 'teacherAssignments.subject'])
            ->withCount('students')
            ->orderBy('title')
            ->paginate(20);

        if ($request->expectsJson()) {
            return response()->json($groups);
        }

        return view('admin.groups.index', [
            'groups' => $groups,
            'students' => User::query()->where('role', User::ROLE_STUDENT)->orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Group::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:groups,title'],
            'course_number' => ['required', 'integer', 'between:1,6'],
        ]);

        $group = Group::create($data);

        if ($request->expectsJson()) {
            return response()->json($group, 201);
        }

        return redirect()->route('admin.groups.index')->with('status', 'Группа создана.');
    }

    public function show(Group $group): JsonResponse
    {
        $this->authorize('view', $group);

        return response()->json($group->load(['students', 'teacherAssignments.teacher', 'teacherAssignments.subject']));
    }

    public function update(Request $request, Group $group): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $group);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('groups', 'title')->ignore($group)],
            'course_number' => ['required', 'integer', 'between:1,6'],
            'student_ids' => ['array'],
            'student_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $group->update(collect($data)->except('student_ids')->all());

        if (array_key_exists('student_ids', $data)) {
            $group->students()->sync($data['student_ids']);
        }

        if ($request->expectsJson()) {
            return response()->json($group->refresh()->load('students'));
        }

        return redirect()->route('admin.groups.index')->with('status', 'Группа обновлена.');
    }

    public function destroy(Request $request, Group $group): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $group);

        $group->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('admin.groups.index')->with('status', 'Группа удалена.');
    }
}
