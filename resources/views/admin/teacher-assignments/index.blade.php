@extends('layouts.app')

@section('content')
    @include('admin._nav')

    <div class="space-y-6" x-data="{ editing: null }">
        <div>
            <p class="text-sm font-medium uppercase text-cyan-300">Выдача прав</p>
            <h1 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Закрепления преподавателей</h1>
        </div>

        <section class="rounded-md border border-zinc-800 bg-zinc-900 p-4">
            <h2 class="mb-4 font-semibold text-white">Новое закрепление</h2>
            <form method="POST" action="{{ route('admin.teacher-assignments.store') }}" class="grid gap-3 lg:grid-cols-4">
                @csrf
                <select name="teacher_id" required class="form-field text-sm">
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
                <select name="group_id" required class="form-field text-sm">
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->title }}</option>
                    @endforeach
                </select>
                <select name="subject_id" required class="form-field text-sm">
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->title }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Выдать доступ</button>
            </form>
        </section>

        <div class="overflow-hidden rounded-md border border-zinc-800 bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-zinc-950 text-zinc-300">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Преподаватель</th>
                            <th class="px-4 py-3 text-left font-medium">Группа</th>
                            <th class="px-4 py-3 text-left font-medium">Предмет</th>
                            <th class="px-4 py-3 text-right font-medium">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach ($assignments as $assignment)
                            <tr>
                                <td class="px-4 py-3 text-white">{{ $assignment->teacher->full_name }}</td>
                                <td class="px-4 py-3 text-zinc-300">{{ $assignment->group->title }}</td>
                                <td class="px-4 py-3 text-zinc-300">{{ $assignment->subject->title }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" @click="editing = editing === {{ $assignment->id }} ? null : {{ $assignment->id }}" class="rounded-md bg-zinc-800 px-3 py-2 text-xs font-medium text-white hover:bg-zinc-700">Изменить</button>
                                    <form method="POST" action="{{ route('admin.teacher-assignments.destroy', $assignment) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md px-3 py-2 text-xs font-medium text-rose-300 hover:bg-rose-950">Отозвать</button>
                                    </form>
                                </td>
                            </tr>
                            <tr x-cloak x-show="editing === {{ $assignment->id }}">
                                <td colspan="4" class="bg-zinc-950 px-4 py-4">
                                    <form method="POST" action="{{ route('admin.teacher-assignments.update', $assignment) }}" class="grid gap-3 lg:grid-cols-4">
                                        @csrf
                                        @method('PUT')
                                        <select name="teacher_id" required class="form-field text-sm">
                                            @foreach ($teachers as $teacher)
                                                <option value="{{ $teacher->id }}" @selected($assignment->teacher_id === $teacher->id)>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="group_id" required class="form-field text-sm">
                                            @foreach ($groups as $group)
                                                <option value="{{ $group->id }}" @selected($assignment->group_id === $group->id)>{{ $group->title }}</option>
                                            @endforeach
                                        </select>
                                        <select name="subject_id" required class="form-field text-sm">
                                            @foreach ($subjects as $subject)
                                                <option value="{{ $subject->id }}" @selected($assignment->subject_id === $subject->id)>{{ $subject->title }}</option>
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

        {{ $assignments->links() }}
    </div>
@endsection
