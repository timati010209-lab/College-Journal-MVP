@extends('layouts.app')

@section('content')
    @include('admin._nav')

    <div class="space-y-6" x-data="{ editing: null }">
        <div>
            <p class="text-sm font-medium uppercase text-cyan-300">Учебный план</p>
            <h1 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Предметы</h1>
        </div>

        <section class="rounded-md border border-zinc-800 bg-zinc-900 p-4">
            <h2 class="mb-4 font-semibold text-white">Новый предмет</h2>
            <form method="POST" action="{{ route('admin.subjects.store') }}" class="grid gap-3 sm:grid-cols-3">
                @csrf
                <input name="title" required placeholder="Название" class="form-field text-sm">
                <input name="hours_count" type="number" min="1" required placeholder="Часы" class="form-field text-sm">
                <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Создать</button>
            </form>
        </section>

        <div class="overflow-hidden rounded-md border border-zinc-800 bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-zinc-950 text-zinc-300">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Предмет</th>
                            <th class="px-4 py-3 text-left font-medium">Часы</th>
                            <th class="px-4 py-3 text-left font-medium">Оценки</th>
                            <th class="px-4 py-3 text-left font-medium">Закрепления</th>
                            <th class="px-4 py-3 text-right font-medium">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach ($subjects as $subject)
                            <tr>
                                <td class="px-4 py-3 font-medium text-white">{{ $subject->title }}</td>
                                <td class="px-4 py-3 text-zinc-300">{{ $subject->hours_count }}</td>
                                <td class="px-4 py-3 text-zinc-300">{{ $subject->grades_count }}</td>
                                <td class="max-w-md px-4 py-3 text-zinc-400">
                                    {{ $subject->teacherAssignments->map(fn ($item) => $item->group->title.' / '.$item->teacher->full_name)->join(', ') ?: 'Нет' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" @click="editing = editing === {{ $subject->id }} ? null : {{ $subject->id }}" class="rounded-md bg-zinc-800 px-3 py-2 text-xs font-medium text-white hover:bg-zinc-700">Изменить</button>
                                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md px-3 py-2 text-xs font-medium text-rose-300 hover:bg-rose-950">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <tr x-cloak x-show="editing === {{ $subject->id }}">
                                <td colspan="5" class="bg-zinc-950 px-4 py-4">
                                    <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="grid gap-3 sm:grid-cols-3">
                                        @csrf
                                        @method('PUT')
                                        <input name="title" value="{{ $subject->title }}" required class="form-field text-sm">
                                        <input name="hours_count" type="number" min="1" value="{{ $subject->hours_count }}" required class="form-field text-sm">
                                        <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $subjects->links() }}
    </div>
@endsection
