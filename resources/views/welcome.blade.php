@extends('layouts.app')

@section('content')
    <section class="overflow-hidden">
        <div class="grid min-h-[72vh] lg:grid-cols-[1.1fr_0.9fr]">
            <div class="flex flex-col justify-center px-5 py-10 sm:px-8 lg:px-12">
                <div class="mb-6 flex items-center gap-4">
                    <img src="/images/college-logo.svg" alt="Логотип Demo College" class="h-16 w-16 rounded-md object-contain ring-1 ring-zinc-200 dark:ring-zinc-800">
                    <div>
                        <p class="text-sm font-medium uppercase text-cyan-300">Demo College</p>
                        <p class="mt-1 text-sm text-zinc-500">Demo City</p>
                    </div>
                </div>
                <h1 class="mt-4 max-w-4xl text-4xl font-bold tracking-normal text-zinc-950 dark:text-white sm:text-5xl lg:text-6xl">
                    Электронный журнал колледжа
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-zinc-700 dark:text-zinc-300 sm:text-lg">
                    Локальный портал для студентов и преподавателей Demo College: оценки, предметы, группы и учебная аналитика в одном месте.
                </p>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="rounded-md bg-cyan-500 px-5 py-4 text-center text-sm font-semibold text-zinc-950 hover:bg-cyan-400">
                            Открыть мой кабинет
                        </a>
                    @else
                        <a href="{{ route('demo.login', ['role' => 'student']) }}" class="rounded-md bg-cyan-500 px-5 py-4 text-center text-sm font-semibold text-zinc-950 hover:bg-cyan-400">
                            Демо: студент
                        </a>
                        <a href="{{ route('demo.login', ['role' => 'teacher']) }}" class="rounded-md border border-zinc-300 bg-white px-5 py-4 text-center text-sm font-semibold text-zinc-950 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:hover:bg-zinc-800">
                            Демо: преподаватель
                        </a>
                    @endauth
                </div>

                @guest
                    <a href="{{ route('demo.login', ['role' => 'admin']) }}" class="mt-4 inline-flex w-fit text-sm text-zinc-500 hover:text-zinc-950 dark:text-zinc-500 dark:hover:text-white">
                        Демо: администратор
                    </a>
                @endguest

                <p class="mt-10 max-w-xl text-sm leading-6 text-zinc-500">
                    Выберите роль, чтобы перейти к нужному кабинету без ручного ввода логина и пароля.
                </p>
            </div>

            <div class="relative min-h-80 border-t border-zinc-200 bg-[#eef7fb] dark:border-zinc-800 dark:bg-[#09253f] lg:border-l lg:border-t-0">
                <div class="relative flex h-full flex-col justify-between p-5 sm:p-8">
                    <div class="rounded-md border border-zinc-200 bg-white/90 p-5 dark:border-[#1f5f8d] dark:bg-[#123f6d]/60">
                        <img src="/images/college-logo.svg" alt="Demo College" class="mb-5 h-28 w-28 rounded-md object-contain ring-1 ring-zinc-200 dark:ring-[#1f5f8d]">
                        <p class="text-sm uppercase text-zinc-500 dark:text-zinc-300">Demo City</p>
                        <h2 class="mt-2 text-2xl font-semibold text-zinc-950 dark:text-white">Demo College</h2>
                        <p class="mt-4 text-sm leading-6 text-zinc-700 dark:text-zinc-200">
                            Портал помогает видеть актуальные оценки, закрепления преподавателей, учебные группы и предметы без бумажных журналов.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="rounded-md border border-zinc-200 bg-white/90 p-4 dark:border-[#1f5f8d] dark:bg-[#123f6d]/60">
                            <p class="text-sm text-zinc-500 dark:text-zinc-300">Студентам</p>
                            <p class="mt-2 text-zinc-950 dark:text-white">Средний балл и последние оценки по предметам.</p>
                        </div>
                        <div class="rounded-md border border-zinc-200 bg-white/90 p-4 dark:border-[#1f5f8d] dark:bg-[#123f6d]/60">
                            <p class="text-sm text-zinc-500 dark:text-zinc-300">Преподавателям</p>
                            <p class="mt-2 text-zinc-950 dark:text-white">Журнал группы с быстрым вводом оценок.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="mt-10 border-t border-zinc-200 py-5 text-sm text-zinc-500 dark:border-zinc-800">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <p>t11mson, 2026. Все права защищены.</p>
            <p>Электронный журнал Demo College</p>
        </div>
    </footer>
@endsection
