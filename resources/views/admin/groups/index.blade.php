@extends('layouts.app')

@section('content')
    @include('admin._nav')

    <div class="space-y-6" x-data="{ editing: null }">
        <div>
            <p class="text-sm font-medium uppercase text-cyan-300">Учебная структура</p>
            <h1 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Группы</h1>
        </div>

        <section class="rounded-md border border-zinc-800 bg-zinc-900 p-4">
            <h2 class="mb-4 font-semibold text-white">Новая группа</h2>
            <form method="POST" action="{{ route('admin.groups.store') }}" class="grid gap-3 sm:grid-cols-3">
                @csrf
                <input name="title" required placeholder="Название" class="form-field text-sm">
                <input name="course_number" type="number" min="1" max="6" required placeholder="Курс" class="form-field text-sm">
                <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Создать</button>
            </form>
        </section>

        <div class="grid gap-4">
            @foreach ($groups as $group)
                <article class="rounded-md border border-zinc-800 bg-zinc-900 p-4">
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div>
                            <div class="flex items-center gap-3">
                                <h2 class="text-lg font-semibold text-white">{{ $group->title }}</h2>
                                <span class="rounded bg-zinc-800 px-2 py-1 text-xs text-zinc-300">{{ $group->course_number }} курс</span>
                            </div>
                            <p class="mt-2 text-sm text-zinc-400">Студентов: {{ $group->students_count }}</p>
                            <p class="mt-2 max-w-3xl text-sm text-zinc-300">
                                {{ $group->students->pluck('full_name')->join(', ') ?: 'Студенты не назначены' }}
                            </p>
                            <p class="mt-2 text-sm text-zinc-500">
                                {{ $group->teacherAssignments->map(fn ($item) => $item->teacher->full_name.' / '.$item->subject->title)->join(', ') ?: 'Нет закрепленных преподавателей' }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="editing = editing === {{ $group->id }} ? null : {{ $group->id }}" class="rounded-md bg-zinc-800 px-3 py-2 text-xs font-medium text-white hover:bg-zinc-700">Изменить</button>
                            <form method="POST" action="{{ route('admin.groups.destroy', $group) }}">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-md px-3 py-2 text-xs font-medium text-rose-300 hover:bg-rose-950">Удалить</button>
                            </form>
                        </div>
                    </div>

                    <form x-cloak x-show="editing === {{ $group->id }}" method="POST" action="{{ route('admin.groups.update', $group) }}" class="mt-4 grid gap-3 border-t border-zinc-800 pt-4 lg:grid-cols-5">
                        @csrf
                        @method('PUT')
                        <input name="title" value="{{ $group->title }}" required class="form-field text-sm">
                        <input name="course_number" type="number" min="1" max="6" value="{{ $group->course_number }}" required class="form-field text-sm">
                        <select name="student_ids[]" multiple class="form-field text-sm lg:col-span-2">
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected($group->students->contains($student))>{{ $student->full_name }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Сохранить</button>
                    </form>
                </article>
            @endforeach
        </div>

        {{ $groups->links() }}
    </div>
@endsection
