@extends('layouts.app')

@section('content')
    @php
        $visibleGrades = $subjects->flatMap(fn ($subject) => $subject->grades);
        $gradeDistribution = collect([5, 4, 3, 2, 1])
            ->mapWithKeys(fn (int $grade) => [$grade => $visibleGrades->where('grade_value', $grade)->count()]);
    @endphp

    <div
        x-data="{
            activeTab: 'current',
            tabClass(tab) {
                return this.activeTab === tab
                    ? 'bg-orange-100 text-zinc-950 dark:bg-zinc-800 dark:text-white'
                    : 'text-zinc-500 dark:text-zinc-400';
            },
            isSemester() {
                return this.activeTab.startsWith('semester');
            }
        }"
        class="space-y-6"
    >
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase text-cyan-300">Зачетная книжка</p>
                <h1 class="mt-2 text-2xl font-semibold text-zinc-950 dark:text-white sm:text-3xl">
                    {{ $student->full_name }}
                </h1>
                <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                    <span>Логин: <span class="font-semibold text-zinc-900 dark:text-zinc-200">{{ $student->login }}</span></span>
                    @if ($studentGroup)
                        <span>Группа: <span class="font-semibold text-zinc-900 dark:text-zinc-200">{{ $studentGroup->title }}</span></span>
                        <span>Курс: <span class="font-semibold text-zinc-900 dark:text-zinc-200">{{ $studentGroup->course_number }}</span></span>
                    @endif
                </div>
            </div>

            <div class="rounded-md border border-zinc-200 bg-white p-4 text-sm shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-center gap-2 text-zinc-600 dark:text-zinc-400">
                    <img src="/images/dales/clock.gif" alt="" class="h-[18px] w-[19px]">
                    <span>Сегодня: <span class="font-semibold text-zinc-950 dark:text-white">{{ now()->format('d.m.Y') }}</span></span>
                </div>
                <div class="mt-3">
                    <p class="text-xs uppercase text-zinc-500">Средний балл</p>
                    <p class="text-3xl font-bold text-cyan-300">{{ $overallAverage ?? '—' }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex min-w-max divide-x divide-zinc-200 text-sm dark:divide-zinc-800">
                <button type="button" @click="activeTab = 'semester1'" :class="tabClass('semester1')" class="px-4 py-3 font-semibold">1 семестр</button>
                <button type="button" @click="activeTab = 'semester2'" :class="tabClass('semester2')" class="px-4 py-3 font-semibold">2 семестр</button>
                <button type="button" @click="activeTab = 'semester3'" :class="tabClass('semester3')" class="px-4 py-3 font-semibold">3 семестр</button>
                <button type="button" @click="activeTab = 'semester4'" :class="tabClass('semester4')" class="px-4 py-3 font-semibold">4 семестр</button>
                <button type="button" @click="activeTab = 'current'" :class="tabClass('current')" class="px-4 py-3 font-semibold">Текущая успеваемость</button>
                <button type="button" @click="activeTab = 'analysis'" :class="tabClass('analysis')" class="px-4 py-3 font-semibold">Анализ</button>
            </div>
        </div>

        <form method="GET" action="{{ route('grades.index') }}" class="grid gap-3 rounded-md border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Дата с</span>
                <input name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="form-field text-sm">
            </label>
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-300">Дата по</span>
                <input name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="form-field text-sm">
            </label>
            <button class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">
                Показать
            </button>
        </form>

        <div x-cloak x-show="isSemester()" class="rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-100">
            Семестровая вкладка активна. Сейчас портал показывает оценки по выбранному периоду, а точная автоматическая разбивка по семестрам появится после добавления учебных периодов в базу.
        </div>

        <section x-show="activeTab !== 'analysis'" class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 px-4 py-3 dark:border-zinc-800">
                <h2 class="font-semibold text-zinc-950 dark:text-white">
                    <span x-show="activeTab === 'current'">Сводная ведомость</span>
                    <span x-cloak x-show="activeTab === 'semester1'">Ведомость за 1 семестр</span>
                    <span x-cloak x-show="activeTab === 'semester2'">Ведомость за 2 семестр</span>
                    <span x-cloak x-show="activeTab === 'semester3'">Ведомость за 3 семестр</span>
                    <span x-cloak x-show="activeTab === 'semester4'">Ведомость за 4 семестр</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-[760px] w-full border-collapse text-sm">
                    <thead class="bg-orange-500 text-white">
                        <tr>
                            <th rowspan="2" class="border border-white/40 px-3 py-2 text-left">Дисциплина</th>
                            <th rowspan="2" class="border border-white/40 px-3 py-2">Часы</th>
                            <th rowspan="2" class="border border-white/40 px-3 py-2">Оценок</th>
                            <th colspan="3" class="border border-white/40 px-3 py-2">Текущая успеваемость</th>
                        </tr>
                        <tr>
                            <th class="border border-white/40 px-3 py-2">Средний</th>
                            <th class="border border-white/40 px-3 py-2">Традиционная</th>
                            <th class="border border-white/40 px-3 py-2">Последняя</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($subjects as $subject)
                            @php
                                $average = $averages[$subject->id] ?? null;
                                $latestGrade = $subject->grades->first();
                                $traditional = match (true) {
                                    $average === null => 'Нет данных',
                                    (float) $average >= 4.5 => '5 [Отлично]',
                                    (float) $average >= 3.5 => '4 [Хорошо]',
                                    (float) $average >= 2.5 => '3 [Удовлетворительно]',
                                    default => '2 [Неудовлетворительно]',
                                };
                            @endphp
                            <tr class="odd:bg-white even:bg-zinc-50 dark:odd:bg-zinc-900 dark:even:bg-zinc-950">
                                <td class="px-3 py-3 font-medium text-zinc-950 dark:text-zinc-100">{{ $subject->title }}</td>
                                <td class="px-3 py-3 text-center text-zinc-700 dark:text-zinc-300">{{ $subject->hours_count }}</td>
                                <td class="px-3 py-3 text-center text-zinc-700 dark:text-zinc-300">{{ $subject->grades->count() }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-zinc-950 dark:text-white">{{ $average ?? '—' }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-zinc-950 dark:text-white">{{ $traditional }}</td>
                                <td class="px-3 py-3 text-center text-zinc-700 dark:text-zinc-300">
                                    @if ($latestGrade)
                                        {{ $latestGrade->date->format('d.m.Y') }}:
                                        <span class="font-semibold text-zinc-950 dark:text-white">{{ $latestGrade->grade_value }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-8 text-center text-zinc-500">По выбранным фильтрам оценок нет.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section x-show="activeTab !== 'analysis'" class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 px-4 py-3 dark:border-zinc-800">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Последние оценки</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-[720px] w-full border-collapse text-sm">
                    <thead class="bg-zinc-100 text-zinc-700 dark:bg-zinc-950 dark:text-zinc-300">
                        <tr>
                            <th class="px-3 py-2 text-left">Дисциплина</th>
                            <th class="px-3 py-2">Дата</th>
                            <th class="px-3 py-2">Тип</th>
                            <th class="px-3 py-2">Оценка</th>
                            <th class="px-3 py-2 text-left">Комментарий</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($subjects as $subject)
                            @forelse ($subject->grades as $grade)
                                <tr class="odd:bg-white even:bg-zinc-50 dark:odd:bg-zinc-900 dark:even:bg-zinc-950">
                                    <td class="px-3 py-3 font-medium text-zinc-950 dark:text-zinc-100">{{ $subject->title }}</td>
                                    <td class="px-3 py-3 text-center text-zinc-700 dark:text-zinc-300">{{ $grade->date->format('d.m.Y') }}</td>
                                    <td class="px-3 py-3 text-center text-zinc-700 dark:text-zinc-300">{{ $grade->type === 'exam' ? 'Экзамен' : 'Текущая' }}</td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex h-8 min-w-8 items-center justify-center rounded bg-cyan-500 px-2 text-sm font-bold text-zinc-950">{{ $grade->grade_value }}</span>
                                    </td>
                                    <td class="px-3 py-3 text-zinc-700 dark:text-zinc-300">{{ $grade->comment ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr class="odd:bg-white even:bg-zinc-50 dark:odd:bg-zinc-900 dark:even:bg-zinc-950">
                                    <td class="px-3 py-3 font-medium text-zinc-950 dark:text-zinc-100">{{ $subject->title }}</td>
                                    <td colspan="4" class="px-3 py-3 text-center text-zinc-500">Оценок пока нет.</td>
                                </tr>
                            @endforelse
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-zinc-500">Нет данных для журнала.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section x-cloak x-show="activeTab === 'analysis'" class="grid gap-4 lg:grid-cols-[1fr_1.2fr]">
            <div class="rounded-md border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Анализ успеваемости</h2>
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                        <dt class="text-zinc-500">Предметов</dt>
                        <dd class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">{{ $subjects->count() }}</dd>
                    </div>
                    <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                        <dt class="text-zinc-500">Всего оценок</dt>
                        <dd class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">{{ $visibleGrades->count() }}</dd>
                    </div>
                    <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                        <dt class="text-zinc-500">Средний балл</dt>
                        <dd class="mt-1 text-2xl font-bold text-cyan-300">{{ $overallAverage ?? '—' }}</dd>
                    </div>
                    <div class="rounded-md bg-zinc-50 p-3 dark:bg-zinc-950">
                        <dt class="text-zinc-500">Предметов с оценками</dt>
                        <dd class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">{{ $subjects->filter(fn ($subject) => $subject->grades->isNotEmpty())->count() }}</dd>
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
    </div>
@endsection
