@extends('layouts.app')

@section('content')
    @include('admin._nav')

    <div class="space-y-6">
        <div>
            <p class="text-sm font-medium uppercase text-cyan-300">Администрирование</p>
            <h1 class="mt-2 text-2xl font-semibold text-white sm:text-3xl">Панель управления</h1>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['label' => 'Пользователи', 'value' => $usersCount],
                ['label' => 'Студенты', 'value' => $studentsCount],
                ['label' => 'Преподаватели', 'value' => $teachersCount],
                ['label' => 'Оценки', 'value' => $gradesCount],
                ['label' => 'Группы', 'value' => $groupsCount],
                ['label' => 'Предметы', 'value' => $subjectsCount],
                ['label' => 'Закрепления', 'value' => $assignmentsCount],
            ] as $card)
                <div class="rounded-md border border-zinc-800 bg-zinc-900 p-4">
                    <p class="text-sm text-zinc-400">{{ $card['label'] }}</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="rounded-md border border-zinc-800 bg-zinc-900">
                <div class="border-b border-zinc-800 px-4 py-3">
                    <h2 class="font-semibold text-white">Новые пользователи</h2>
                </div>
                <div class="divide-y divide-zinc-800">
                    @foreach ($latestUsers as $user)
                        <div class="flex items-center justify-between gap-4 px-4 py-3">
                            <div>
                                <p class="font-medium text-white">{{ $user->full_name }}</p>
                                <p class="text-sm text-zinc-500">{{ $user->login }}</p>
                            </div>
                            <span class="rounded bg-zinc-800 px-2 py-1 text-xs uppercase text-zinc-300">{{ $user->role }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-md border border-zinc-800 bg-zinc-900">
                <div class="border-b border-zinc-800 px-4 py-3">
                    <h2 class="font-semibold text-white">Последние оценки</h2>
                </div>
                <div class="divide-y divide-zinc-800">
                    @forelse ($latestGrades as $grade)
                        <div class="flex items-center justify-between gap-4 px-4 py-3">
                            <div>
                                <p class="font-medium text-white">{{ $grade->student->full_name }}</p>
                                <p class="text-sm text-zinc-500">{{ $grade->subject->title }} · {{ $grade->teacher->full_name }}</p>
                            </div>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-cyan-500 text-sm font-bold text-zinc-950">
                                {{ $grade->grade_value }}
                            </span>
                        </div>
                    @empty
                        <p class="px-4 py-3 text-sm text-zinc-500">Оценок пока нет.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
