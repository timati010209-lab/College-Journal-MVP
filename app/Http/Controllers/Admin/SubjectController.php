<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', Subject::class);

        $subjects = Subject::query()
            ->withCount('grades')
            ->with(['teacherAssignments.teacher', 'teacherAssignments.group'])
            ->orderBy('title')
            ->paginate(20);

        if ($request->expectsJson()) {
            return response()->json($subjects);
        }

        return view('admin.subjects.index', ['subjects' => $subjects]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Subject::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:subjects,title'],
            'hours_count' => ['required', 'integer', 'min:1'],
        ]);

        $subject = Subject::create($data);

        if ($request->expectsJson()) {
            return response()->json($subject, 201);
        }

        return redirect()->route('admin.subjects.index')->with('status', 'Предмет создан.');
    }

    public function show(Subject $subject): JsonResponse
    {
        $this->authorize('view', $subject);

        return response()->json($subject->load(['teacherAssignments.teacher', 'teacherAssignments.group']));
    }

    public function update(Request $request, Subject $subject): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $subject);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('subjects', 'title')->ignore($subject)],
            'hours_count' => ['required', 'integer', 'min:1'],
        ]);

        $subject->update($data);

        if ($request->expectsJson()) {
            return response()->json($subject->refresh());
        }

        return redirect()->route('admin.subjects.index')->with('status', 'Предмет обновлен.');
    }

    public function destroy(Request $request, Subject $subject): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $subject);

        $subject->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('admin.subjects.index')->with('status', 'Предмет удален.');
    }
}
