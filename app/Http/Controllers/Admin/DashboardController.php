<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'teachersCount' => User::where('role', User::ROLE_TEACHER)->count(),
            'studentsCount' => User::where('role', User::ROLE_STUDENT)->count(),
            'groupsCount' => Group::count(),
            'subjectsCount' => Subject::count(),
            'gradesCount' => Grade::count(),
            'assignmentsCount' => TeacherAssignment::count(),
            'latestUsers' => User::query()->latest()->limit(6)->get(),
            'latestGrades' => Grade::query()
                ->with(['student', 'teacher', 'subject'])
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
