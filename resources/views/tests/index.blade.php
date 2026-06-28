@extends('layouts.public')

@php
    $questions = [
        [
            'text' => 'Какой тег HTML используется для самого важного заголовка на странице?',
            'options' => ['<title>', '<h1>', '<head>', '<p>'],
            'answer' => '<h1>',
            'explanation' => 'Тег <h1> обозначает главный заголовок содержимого страницы. <title> задает название вкладки браузера, а не видимый главный заголовок.',
        ],
        [
            'text' => 'Что делает свойство CSS display: flex?',
            'options' => ['Скрывает элемент', 'Включает гибкое расположение дочерних элементов', 'Меняет цвет текста', 'Добавляет рамку'],
            'answer' => 'Включает гибкое расположение дочерних элементов',
            'explanation' => 'display: flex превращает элемент в flex-контейнер, после чего его дочерние элементы можно удобно выравнивать по строке или колонке.',
        ],
        [
            'text' => 'Какой метод массива JavaScript добавляет элемент в конец массива?',
            'options' => ['pop()', 'shift()', 'push()', 'slice()'],
            'answer' => 'push()',
            'explanation' => 'push() добавляет новый элемент в конец массива. pop() наоборот удаляет последний элемент.',
        ],
        [
            'text' => 'Что обычно означает HTTP-код 404?',
            'options' => ['Запрос выполнен успешно', 'Страница не найдена', 'Ошибка сервера', 'Нет доступа'],
            'answer' => 'Страница не найдена',
            'explanation' => 'Код 404 означает, что сервер доступен, но конкретный запрошенный адрес или ресурс не найден.',
        ],
        [
            'text' => 'Для чего в Laravel чаще всего используется файл routes/web.php?',
            'options' => ['Для описания веб-маршрутов приложения', 'Для хранения паролей пользователей', 'Для сборки CSS', 'Для настройки таблиц базы данных'],
            'answer' => 'Для описания веб-маршрутов приложения',
            'explanation' => 'В routes/web.php описывают адреса страниц и связывают их с контроллерами или Blade-представлениями.',
        ],
    ];
@endphp

@section('content')
    <section
        x-data="quizApp(@js($questions))"
        class="mx-auto flex min-h-[calc(100vh-9rem)] max-w-3xl flex-col"
    >
        <div class="flex flex-1 flex-col justify-between rounded-md border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-6">
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Тренажер тестов</p>
                        <h1 class="mt-2 text-2xl font-semibold tracking-normal text-zinc-950 dark:text-white sm:text-3xl">
                            Решение тестов
                        </h1>
                    </div>
                    <button
                        type="button"
                        @click="restart()"
                        title="Перемешать и начать заново"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-zinc-200 text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white"
                    >
                        <span class="sr-only">Перемешать</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m18 14 4 4-4 4"></path>
                            <path d="m18 2 4 4-4 4"></path>
                            <path d="M2 18h1.38a6 6 0 0 0 5.66-4l1.92-5.99A6 6 0 0 1 16.62 4H22"></path>
                            <path d="M2 6h1.38a6 6 0 0 1 5.66 4l.33 1.03"></path>
                            <path d="M22 18h-5.38a6 6 0 0 1-5.66-4l-.33-1.03"></path>
                        </svg>
                    </button>
                </div>

                <template x-if="!finished">
                    <div class="mt-6">
                        <div class="flex items-center justify-between gap-3 text-sm text-zinc-500 dark:text-zinc-400">
                            <span>Вопрос <span x-text="currentIndex + 1"></span> из <span x-text="questions.length"></span></span>
                            <span>Верно: <span x-text="score"></span></span>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                            <div class="h-full rounded-full bg-cyan-500" :style="`width: ${progress}%`"></div>
                        </div>

                        <h2 class="mt-7 text-xl font-semibold leading-8 text-zinc-950 dark:text-white" x-text="currentQuestion.text"></h2>

                        <div class="mt-6 grid gap-3">
                            <template x-for="option in currentQuestion.options" :key="option">
                                <button
                                    type="button"
                                    @click="choose(option)"
                                    :disabled="answered"
                                    class="min-h-14 rounded-md border px-4 py-3 text-left text-sm font-medium leading-6 disabled:cursor-default"
                                    :class="answerClass(option)"
                                >
                                    <span x-text="option"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="finished">
                    <div class="mt-8 rounded-md border border-zinc-200 bg-zinc-50 p-5 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Результат</p>
                        <h2 class="mt-3 text-3xl font-semibold text-zinc-950 dark:text-white">
                            <span x-text="score"></span> / <span x-text="questions.length"></span>
                        </h2>
                        <p class="mt-3 text-sm leading-6 text-zinc-600 dark:text-zinc-300">
                            Можно пройти еще раз: вопросы снова перемешаются, поэтому порядок будет другим.
                        </p>
                        <button
                            type="button"
                            @click="restart()"
                            class="mt-5 w-full rounded-md bg-cyan-500 px-4 py-3 text-sm font-semibold text-zinc-950 hover:bg-cyan-400"
                        >
                            Пройти заново
                        </button>
                    </div>
                </template>
            </div>

            <div class="mt-6 flex items-center justify-between gap-3 border-t border-zinc-200 pt-4 dark:border-zinc-800">
                <a href="{{ route('home') }}" class="text-sm text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white">
                    На главную
                </a>
                <button
                    type="button"
                    x-show="answered && !finished"
                    x-cloak
                    @click="next()"
                    class="rounded-md bg-cyan-500 px-5 py-3 text-sm font-semibold text-zinc-950 hover:bg-cyan-400"
                >
                    Дальше
                </button>
            </div>
        </div>

        <div
            x-show="showExplanation"
            x-cloak
            class="fixed inset-0 z-50 flex items-end bg-zinc-950/70 p-3 sm:items-center sm:justify-center"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="showExplanation = false" class="w-full max-w-md rounded-md border border-rose-200 bg-white p-5 shadow-xl dark:border-rose-900 dark:bg-zinc-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-rose-600 dark:text-rose-300">Ответ неправильный</p>
                        <h3 class="mt-2 text-xl font-semibold text-zinc-950 dark:text-white">Почему так?</h3>
                    </div>
                    <button
                        type="button"
                        @click="showExplanation = false"
                        title="Закрыть"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md text-zinc-500 hover:bg-zinc-100 hover:text-zinc-950 dark:hover:bg-zinc-800 dark:hover:text-white"
                    >
                        <span class="sr-only">Закрыть</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </div>

                <p class="mt-4 text-sm leading-6 text-zinc-700 dark:text-zinc-300" x-text="currentQuestion.explanation"></p>
                <p class="mt-4 rounded-md bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:bg-emerald-950 dark:text-emerald-100">
                    Правильный ответ: <span class="font-semibold" x-text="currentQuestion.answer"></span>
                </p>

                <button
                    type="button"
                    @click="showExplanation = false"
                    class="mt-5 w-full rounded-md bg-cyan-500 px-4 py-3 text-sm font-semibold text-zinc-950 hover:bg-cyan-400"
                >
                    Понятно
                </button>
            </div>
        </div>
    </section>
@endsection
