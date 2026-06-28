@extends('layouts.app')

@section('content')
    @php
        $portalTitle = match ($portal ?? null) {
            'student' => 'Вход в кабинет студента',
            'teacher' => 'Вход в кабинет преподавателя',
            default => 'Вход в портал',
        };
    @endphp

    <div class="grid min-h-[70vh] place-items-center">
        <form method="POST" action="{{ route('login') }}" autocomplete="on" class="w-full max-w-sm rounded-md border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900">
            @csrf

            <div class="mb-6">
                <img src="/images/college-logo.svg" alt="Demo College" class="mb-4 h-14 w-14 rounded-md object-contain ring-1 ring-zinc-200 dark:ring-zinc-800">
                <p class="text-sm font-medium uppercase text-cyan-300">Demo College</p>
                <h1 class="mt-2 text-2xl font-semibold text-zinc-950 dark:text-white">{{ $portalTitle }}</h1>
                <p class="mt-2 text-sm text-zinc-400">Demo City</p>
            </div>

            <label class="block">
                <span class="mb-1 block text-sm text-zinc-700 dark:text-zinc-300">Логин</span>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username', old('login')) }}"
                    required
                    autofocus
                    autocomplete="username"
                    inputmode="text"
                    autocapitalize="none"
                    spellcheck="false"
                    class="form-field"
                >
            </label>

            <label class="mt-4 block">
                <span class="mb-1 block text-sm text-zinc-700 dark:text-zinc-300">Пароль</span>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="form-field">
            </label>

            <label class="mt-4 flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                <input name="remember" type="checkbox" class="rounded border-zinc-300 bg-white text-cyan-500 focus:ring-cyan-500 dark:border-zinc-700 dark:bg-zinc-950">
                Запомнить меня
            </label>

            <button class="mt-6 w-full rounded-md bg-cyan-500 px-4 py-3 text-sm font-semibold text-zinc-950 hover:bg-cyan-400">
                Войти
            </button>
        </form>
    </div>
@endsection
