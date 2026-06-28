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

class UserController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with(['groups', 'teacherAssignments.group', 'teacherAssignments.subject'])
            ->when($request->query('role'), fn ($query, $role) => $query->where('role', $role))
            ->when($request->query('search'), fn ($query, $search) => $query
                ->where(fn ($inner) => $inner
                    ->where('full_name', 'like', "%{$search}%")
                    ->orWhere('login', 'like', "%{$search}%")))
            ->orderBy('full_name')
            ->paginate(20)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($users);
        }

        return view('admin.users.index', [
            'users' => $users,
            'groups' => Group::query()->orderBy('title')->get(),
            'roles' => [
                User::ROLE_ADMIN => 'Админ',
                User::ROLE_TEACHER => 'Преподаватель',
                User::ROLE_STUDENT => 'Студент',
            ],
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9]+$/', 'unique:users,login'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_TEACHER, User::ROLE_STUDENT])],
            'group_ids' => ['array'],
            'group_ids.*' => ['integer', 'exists:groups,id'],
        ]);

        $user = User::create(collect($data)->except('group_ids')->all());

        if ($user->isStudent() && array_key_exists('group_ids', $data)) {
            $user->groups()->sync($data['group_ids']);
        }

        if ($request->expectsJson()) {
            return response()->json($user->load('groups'), 201);
        }

        return redirect()->route('admin.users.index')->with('status', 'Пользователь создан.');
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        return response()->json($user->load(['groups', 'teacherAssignments.group', 'teacherAssignments.subject']));
    }

    public function update(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9]+$/', Rule::unique('users', 'login')->ignore($user)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_TEACHER, User::ROLE_STUDENT])],
            'group_ids' => ['array'],
            'group_ids.*' => ['integer', 'exists:groups,id'],
        ]);

        $user->update(collect($data)->except('group_ids')->filter(fn ($value) => $value !== null)->all());

        if ($user->isStudent() && array_key_exists('group_ids', $data)) {
            $user->groups()->sync($data['group_ids']);
        } elseif (! $user->isStudent()) {
            $user->groups()->detach();
        }

        if ($request->expectsJson()) {
            return response()->json($user->refresh()->load('groups'));
        }

        return redirect()->route('admin.users.index')->with('status', 'Пользователь обновлен.');
    }

    public function destroy(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $user);

        abort_if($request->user()->is($user), 422, 'Нельзя удалить свою учетную запись.');

        $user->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('admin.users.index')->with('status', 'Пользователь удален.');
    }
}
