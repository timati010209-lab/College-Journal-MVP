@extends('layouts.app')

@section('content')
    @include('admin._nav')

    <div class="space-y-6" x-data="{ editing: null }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase text-cyan-300">Права доступа</p>
                <h1 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Пользователи</h1>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 rounded-md border border-zinc-800 bg-zinc-900/70 p-3 sm:grid-cols-3">
                <input name="search" value="{{ request('search') }}" placeholder="ФИО или логин" class="form-field text-sm">
                <select name="role" class="form-field text-sm">
                    <option value="">Все роли</option>
                    @foreach ($roles as $role => $label)
                        <option value="{{ $role }}" @selected(request('role') === $role)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Найти</button>
            </form>
        </div>

        <section class="rounded-md border border-zinc-800 bg-zinc-900 p-4">
            <h2 class="mb-4 font-semibold text-white">Новый пользователь</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" autocomplete="off" class="grid gap-3 lg:grid-cols-5">
                @csrf
                <input name="full_name" required autocomplete="off" placeholder="ФИО" class="form-field text-sm lg:col-span-2">
                <input name="login" required pattern="[A-Za-z0-9]+" autocomplete="off" placeholder="Логин" class="form-field text-sm">
                <input name="password" type="password" required autocomplete="new-password" placeholder="Пароль" class="form-field text-sm">
                <select name="role" required class="form-field text-sm">
                    @foreach ($roles as $role => $label)
                        <option value="{{ $role }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select name="group_ids[]" multiple class="form-field text-sm lg:col-span-4">
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->title }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Создать</button>
            </form>
        </section>

        <div class="overflow-hidden rounded-md border border-zinc-800 bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-zinc-950 text-zinc-300">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Пользователь</th>
                            <th class="px-4 py-3 text-left font-medium">Роль</th>
                            <th class="px-4 py-3 text-left font-medium">Группы / доступы</th>
                            <th class="px-4 py-3 text-right font-medium">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-white">{{ $user->full_name }}</p>
                                    <p class="text-zinc-500">{{ $user->login }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded bg-zinc-800 px-2 py-1 text-xs uppercase text-zinc-300">{{ $user->role }}</span>
                                </td>
                                <td class="max-w-md px-4 py-3 text-zinc-300">
                                    @if ($user->isStudent())
                                        {{ $user->groups->pluck('title')->join(', ') ?: 'Без группы' }}
                                    @elseif ($user->isTeacher())
                                        {{ $user->teacherAssignments->map(fn ($item) => $item->group->title.' / '.$item->subject->title)->join(', ') ?: 'Нет закреплений' }}
                                    @else
                                        Полный доступ
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" @click="editing = editing === {{ $user->id }} ? null : {{ $user->id }}" class="rounded-md bg-zinc-800 px-3 py-2 text-xs font-medium text-white hover:bg-zinc-700">Изменить</button>
                                    @if (! auth()->user()->is($user))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-md px-3 py-2 text-xs font-medium text-rose-300 hover:bg-rose-950">Удалить</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            <tr x-cloak x-show="editing === {{ $user->id }}">
                                <td colspan="4" class="bg-zinc-950 px-4 py-4">
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" autocomplete="off" class="grid gap-3 lg:grid-cols-5">
                                        @csrf
                                        @method('PUT')
                                        <input name="full_name" value="{{ $user->full_name }}" required autocomplete="off" class="form-field text-sm lg:col-span-2">
                                        <input name="login" value="{{ $user->login }}" required pattern="[A-Za-z0-9]+" autocomplete="off" class="form-field text-sm">
                                        <input name="password" type="password" autocomplete="new-password" placeholder="Новый пароль" class="form-field text-sm">
                                        <select name="role" required class="form-field text-sm">
                                            @foreach ($roles as $role => $label)
                                                <option value="{{ $role }}" @selected($user->role === $role)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <select name="group_ids[]" multiple class="form-field text-sm lg:col-span-4">
                                            @foreach ($groups as $group)
                                                <option value="{{ $group->id }}" @selected($user->groups->contains($group))>{{ $group->title }}</option>
                                            @endforeach
                                        </select>
                                        <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $users->links() }}
    </div>
@endsection
