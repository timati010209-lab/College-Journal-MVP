@php
    $links = [
        ['label' => 'Обзор', 'route' => 'admin.dashboard'],
        ['label' => 'Пользователи', 'route' => 'admin.users.index'],
        ['label' => 'Группы', 'route' => 'admin.groups.index'],
        ['label' => 'Предметы', 'route' => 'admin.subjects.index'],
        ['label' => 'Доступы', 'route' => 'admin.teacher-assignments.index'],
    ];
@endphp

<nav class="mb-6 overflow-x-auto border-b border-zinc-800">
    <div class="flex min-w-max gap-2 pb-3">
        @foreach ($links as $link)
            <a
                href="{{ route($link['route']) }}"
                class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs($link['route']) ? 'bg-cyan-500 text-zinc-950' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }}"
            >
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</nav>
