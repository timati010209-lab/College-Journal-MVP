@extends('layouts.app')

@section('content')
    <div x-data="gradePage()" class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase text-cyan-300">Журнал преподавателя</p>
                <h1 class="mt-2 text-2xl font-semibold text-zinc-950 dark:text-white sm:text-3xl">
                    Журнал текущей успеваемости
                </h1>
                <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                    @if ($selectedGroup)
                        <span>Группа: <span class="font-semibold text-zinc-900 dark:text-zinc-200">{{ $selectedGroup->title }}</span></span>
                    @endif
                    @if ($selectedSubject)
                        <span>Предмет: <span class="font-semibold text-zinc-900 dark:text-zinc-200">{{ $selectedSubject->title }}</span></span>
                    @endif
                </div>
            </div>

            <div class="rounded-md border border-zinc-200 bg-white p-4 text-sm shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-center gap-2 text-zinc-600 dark:text-zinc-400">
                    <img src="/images/dales/clock.gif" alt="" class="h-[18px] w-[19px]">
                    <span>Сегодня: <span class="font-semibold text-zinc-950 dark:text-white">{{ now()->format('d.m.Y') }}</span></span>
                </div>
                <p class="mt-3 text-xs uppercase text-zinc-500">Преподаватель</p>
                <p class="font-semibold text-zinc-950 dark:text-white">{{ auth()->user()->full_name }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('grades.index') }}" class="grid gap-3 rounded-md border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:grid-cols-2 lg:grid-cols-5">
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Группа</span>
                <select name="group_id" class="form-field text-sm">
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" @selected(optional($selectedGroup)->id === $group->id)>
                            {{ $group->title }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Предмет</span>
                <select name="subject_id" class="form-field text-sm">
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(optional($selectedSubject)->id === $subject->id)>
                            {{ $subject->title }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Дата с</span>
                <input name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="form-field text-sm">
            </label>

            <label class="block">
                <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Дата по</span>
                <input name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="form-field text-sm">
            </label>

            <button class="self-end rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">
                Показать
            </button>
        </form>

        <div class="overflow-x-auto rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex min-w-max divide-x divide-zinc-200 text-sm dark:divide-zinc-800">
                <button type="button" @click="activeTab = 'current'" :class="activeTab === 'current' ? 'bg-orange-100 text-zinc-950 dark:bg-zinc-800 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'" class="px-4 py-3 font-semibold">
                    Текущая успеваемость
                </button>
                <button type="button" @click="activeTab = 'final'" :class="activeTab === 'final' ? 'bg-orange-100 text-zinc-950 dark:bg-zinc-800 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'" class="px-4 py-3 font-semibold">
                    Итоговая ведомость
                </button>
                <button type="button" @click="activeTab = 'analysis'" :class="activeTab === 'analysis' ? 'bg-orange-100 text-zinc-950 dark:bg-zinc-800 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'" class="px-4 py-3 font-semibold">
                    Анализ группы
                </button>
            </div>
        </div>

        @if (! $selectedGroup || ! $selectedSubject)
            <div class="rounded-md border border-zinc-200 bg-white p-6 text-zinc-700 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                Нет доступных групп или предметов. Проверьте закрепления преподавателя.
            </div>
        @else
            @php
                $visibleGrades = $grades->flatten(1);
                $groupAverage = $visibleGrades->avg('grade_value');
                $gradeDistribution = collect([5, 4, 3, 2, 1])
                    ->mapWithKeys(fn (int $grade) => [$grade => $visibleGrades->where('grade_value', $grade)->count()]);
                $studentsWithGrades = $visibleGrades->pluck('student_id')->unique()->count();
            @endphp

            <section x-show="activeTab === 'current'" class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="border-b border-zinc-200 px-4 py-3 dark:border-zinc-800">
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Табель оценок</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse text-sm">
                        <thead class="bg-orange-500 text-white">
                            <tr>
                                <th class="sticky left-0 z-10 min-w-56 border border-white/40 bg-orange-500 px-4 py-3 text-left font-semibold">
                                    Студент
                                </th>
                                @foreach ($dates as $date)
                                    <th class="min-w-20 border border-white/40 px-3 py-3 font-semibold">
                                        {{ \Illuminate\Support\Carbon::parse($date)->format('d.m') }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($selectedGroup->students as $student)
                                <tr class="odd:bg-white even:bg-zinc-50 dark:odd:bg-zinc-900 dark:even:bg-zinc-950">
                                    <th class="sticky left-0 z-10 border border-zinc-200 bg-inherit px-4 py-3 text-left font-medium text-zinc-950 dark:border-zinc-800 dark:text-zinc-100">
                                        {{ $student->full_name }}
                                    </th>
                                    @foreach ($dates as $date)
                                        @php
                                            $cellGrades = $grades->get($student->id.'_'.$date, collect());
                                            $grade = $cellGrades->first();
                                        @endphp
                                        <td
                                            class="journal-cell cursor-pointer"
                                            title="Нажмите, чтобы поставить оценку"
                                            @click="open({
                                                gradeId: {{ $grade?->id ?? 'null' }},
                                                studentId: {{ $student->id }},
                                                studentName: @js($student->full_name),
                                                subjectId: {{ $selectedSubject->id }},
                                                date: @js($date),
                                                value: @js($grade?->grade_value),
                                                type: @js($grade?->type ?? 'daily'),
                                                comment: @js($grade?->comment ?? '')
                                            })"
                                        >
                                            @if ($grade)
                                                <span class="inline-flex h-8 min-w-8 items-center justify-center rounded bg-cyan-500 px-2 text-sm font-bold text-zinc-950">
                                                    {{ $grade->grade_value }}
                                                </span>
                                            @else
                                                <span class="text-zinc-400 dark:text-zinc-600">+</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section x-cloak x-show="activeTab === 'final'" class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="border-b border-zinc-200 px-4 py-3 dark:border-zinc-800">
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Итоговая ведомость</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[720px] w-full border-collapse text-sm">
                        <thead class="bg-orange-500 text-white">
                            <tr>
                                <th class="border border-white/40 px-4 py-3 text-left">Студент</th>
                                <th class="border border-white/40 px-3 py-3">Оценок</th>
                                <th class="border border-white/40 px-3 py-3">Средний балл</th>
                                <th class="border border-white/40 px-3 py-3">Традиционная</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            @foreach ($selectedGroup->students as $student)
                                @php
                                    $studentGrades = $visibleGrades->where('student_id', $student->id);
                                    $studentAverage = $studentGrades->avg('grade_value');
                                    $studentRoundedAverage = $studentAverage ? round((float) $studentAverage, 2) : null;
                                    $traditional = match (true) {
                                        $studentRoundedAverage === null => 'Нет данных',
                                        $studentRoundedAverage >= 4.5 => '5 [Отлично]',
                                        $studentRoundedAverage >= 3.5 => '4 [Хорошо]',
                                        $studentRoundedAverage >= 2.5 => '3 [Удовлетворительно]',
                                        default => '2 [Неудовлетворительно]',
                                    };
                                @endphp
                                <tr class="odd:bg-white even:bg-zinc-50 dark:odd:bg-zinc-900 dark:even:bg-zinc-950">
                                    <td class="px-4 py-3 font-medium text-zinc-950 dark:text-zinc-100">{{ $student->full_name }}</td>
                                    <td class="px-3 py-3 text-center text-zinc-700 dark:text-zinc-300">{{ $studentGrades->count() }}</td>
                                    <td class="px-3 py-3 text-center font-semibold text-zinc-950 dark:text-white">{{ $studentRoundedAverage ?? '—' }}</td>
                                    <td class="px-3 py-3 text-center font-semibold text-zinc-950 dark:text-white">{{ $traditional }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section x-cloak x-show="activeTab === 'analysis'" class="grid gap-4 lg:grid-cols-[1fr_1.2fr]">
                <div class="rounded-md border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Сводка группы</h2>
                    <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                            <dt class="text-zinc-500">Студентов</dt>
                            <dd class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">{{ $selectedGroup->students->count() }}</dd>
                        </div>
                        <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                            <dt class="text-zinc-500">С оценками</dt>
                            <dd class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">{{ $studentsWithGrades }}</dd>
                        </div>
                        <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                            <dt class="text-zinc-500">Всего оценок</dt>
                            <dd class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">{{ $visibleGrades->count() }}</dd>
                        </div>
                        <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                            <dt class="text-zinc-500">Средний</dt>
                            <dd class="mt-1 text-2xl font-bold text-cyan-300">{{ $groupAverage ? round((float) $groupAverage, 2) : '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="border-b border-zinc-200 px-4 py-3 dark:border-zinc-800">
                        <h2 class="font-semibold text-zinc-950 dark:text-white">Распределение оценок</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-[520px] w-full border-collapse text-sm">
                            <thead class="bg-zinc-100 text-zinc-700 dark:bg-zinc-950 dark:text-zinc-300">
                                <tr>
                                    <th class="px-4 py-3 text-left">Оценка</th>
                                    <th class="px-4 py-3 text-left">Количество</th>
                                    <th class="px-4 py-3 text-left">Доля</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                @foreach ($gradeDistribution as $gradeValue => $count)
                                    @php
                                        $percent = $visibleGrades->count() > 0 ? round(($count / $visibleGrades->count()) * 100) : 0;
                                    @endphp
                                    <tr class="odd:bg-white even:bg-zinc-50 dark:odd:bg-zinc-900 dark:even:bg-zinc-950">
                                        <td class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">{{ $gradeValue }}</td>
                                        <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300">{{ $count }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div class="h-2 flex-1 rounded bg-zinc-200 dark:bg-zinc-800">
                                                    <div class="h-2 rounded bg-cyan-500" style="width: {{ $percent }}%"></div>
                                                </div>
                                                <span class="w-10 text-right text-zinc-700 dark:text-zinc-300">{{ $percent }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        <div
            x-cloak
            x-show="isOpen"
            class="fixed inset-0 z-40 flex items-end justify-center bg-black/70 p-0 sm:items-center sm:p-6"
        >
            <div @click.outside="close()" class="w-full max-w-md rounded-t-lg border border-zinc-200 bg-white p-5 text-zinc-950 shadow-2xl dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-100 sm:rounded-lg">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold" x-text="gradeId ? 'Редактировать оценку' : 'Новая оценка'"></h2>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400" x-text="studentName"></p>
                    </div>
                    <button type="button" @click="close()" class="rounded p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-950 dark:hover:bg-zinc-800 dark:hover:text-white" title="Закрыть">
                        X
                    </button>
                </div>

                <form method="POST" :action="gradeId ? `/grades/${gradeId}` : '/grades'" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="gradeId ? 'PUT' : 'POST'">
                    <input type="hidden" name="student_id" :value="studentId">
                    <input type="hidden" name="subject_id" :value="subjectId">
                    <input type="hidden" name="date" :value="date">

                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Оценка</span>
                        <input name="grade_value" type="number" min="1" max="5" required x-model="value" class="form-field">
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Тип</span>
                        <select name="type" x-model="type" class="form-field">
                            <option value="daily">Текущая</option>
                            <option value="exam">Экзамен</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Комментарий</span>
                        <textarea name="comment" rows="3" x-model="comment" class="form-field"></textarea>
                    </label>

                    <button class="w-full rounded-md bg-cyan-500 px-4 py-3 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">
                        Сохранить
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function gradePage() {
            return {
                activeTab: 'current',
                isOpen: false,
                gradeId: null,
                studentId: null,
                studentName: '',
                subjectId: null,
                date: '',
                value: '',
                type: 'daily',
                comment: '',
                open(payload) {
                    Object.assign(this, payload, { isOpen: true });
                },
                close() {
                    this.isOpen = false;
                }
            };
        }
    </script>
@endsection
