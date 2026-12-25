@php
    $navUser ??= Auth::user();
    $unreadNotificationCount ??= $navUser->unreadNotifications()->count();
    $latestNotifications ??= $navUser->notifications()->latest()->take(8)->get();
    $navAvatarLabel = $navUser->initials ?: strtoupper(substr($navUser->name, 0, 1));

    $workspaceItems = [
        [
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'show' => true,
            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        ],
        [
            'label' => 'Cash Book',
            'href' => route('buku-kas.dashboard'),
            'active' => request()->routeIs('buku-kas.*'),
            'show' => $navUser->canAccessBukuKas(),
            'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'label' => 'Correspondence',
            'href' => route('correspondence.index'),
            'active' => request()->routeIs('correspondence.*'),
            'show' => true,
            'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        ],
        [
            'label' => 'Task Management',
            'href' => route('tasks.index'),
            'active' => request()->routeIs('tasks.*'),
            'show' => true,
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        ],
        [
            'label' => 'Daily Report',
            'href' => route('daily-reports.index'),
            'active' => request()->routeIs('daily-reports.*'),
            'show' => true,
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        ],
    ];

    $adminItems = [
        [
            'label' => 'Admin Overview',
            'href' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
            'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
        ],
        [
            'label' => 'User Management',
            'href' => route('admin.users.index'),
            'active' => request()->routeIs('admin.users.*'),
            'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
        ],
        [
            'label' => 'Group Management',
            'href' => route('admin.groups.index'),
            'active' => request()->routeIs('admin.groups.*'),
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label' => 'WhatsApp Gateway',
            'href' => route('admin.whatsapp.index'),
            'active' => request()->routeIs('admin.whatsapp.*'),
            'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
        ],
    ];
@endphp

{{-- ========================================================= --}}
{{-- 1. DESKTOP STATIC LEFT SIDEBAR (Bright Brand Blue)        --}}
{{-- ========================================================= --}}
<aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex lg:w-60 lg:flex-col haskon-sidebar-gradient text-white border-r border-white/15 select-none">
    {{-- Top Brand Header --}}
    <div class="h-20 px-5 flex items-center border-b border-white/15 shrink-0">
        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3.5 focus:outline-none min-w-0">
            <div class="w-10 h-10 rounded-xl bg-white p-1.5 shadow-md shadow-blue-950/20 flex items-center justify-center shrink-0 transition transform group-hover:scale-105">
                <x-application-logo class="block h-full w-full object-contain" />
            </div>

            <div class="min-w-0">
                <p class="text-sm font-extrabold tracking-tight text-white leading-tight truncate">
                    PT HASKON
                </p>
                <p class="text-[10px] font-semibold tracking-widest text-blue-100/80 uppercase truncate mt-0.5">
                    Citra Perdana
                </p>
            </div>
        </a>
    </div>

    {{-- Navigation Sections --}}
    <div class="flex-1 px-3.5 py-5 space-y-6 overflow-y-auto">
        {{-- SECTION: WORKSPACE --}}
        <div>
            <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-100/75">
                Workspace
            </p>

            <div class="space-y-1">
                @foreach ($workspaceItems as $item)
                    @if ($item['show'])
                        <a
                            href="{{ $item['href'] }}"
                            class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition duration-150 {{ $item['active'] ? 'bg-white text-blue-700 font-bold shadow-md shadow-blue-950/15' : 'text-blue-50/90 hover:bg-white/15 hover:text-white font-medium' }}"
                        >
                            <svg class="w-5 h-5 shrink-0 {{ $item['active'] ? 'text-blue-600' : 'text-blue-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- SECTION: ADMINISTRATION (Admin Only) --}}
        @if ($navUser->isAdmin())
            <div class="pt-4 border-t border-white/15">
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-100/75">
                    Administration
                </p>

                <div class="space-y-1">
                    @foreach ($adminItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition duration-150 {{ $item['active'] ? 'bg-white text-blue-700 font-bold shadow-md shadow-blue-950/15' : 'text-blue-50/90 hover:bg-white/15 hover:text-white font-medium' }}"
                        >
                            <svg class="w-5 h-5 shrink-0 {{ $item['active'] ? 'text-blue-600' : 'text-blue-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Bottom Sticky Account Identity & Log Out --}}
    <div class="border-t border-white/15 bg-slate-950/15 px-3.5 py-3 shrink-0">
        <div class="flex items-center justify-between gap-2.5">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-full bg-white text-blue-700 {{ strlen($navAvatarLabel) > 2 ? 'text-[10px]' : 'text-xs' }} font-extrabold flex items-center justify-center shrink-0 shadow-xs">
                    {{ $navAvatarLabel }}
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ $navUser->name }}</p>
                    <p class="text-[11px] text-blue-100/80 truncate">{{ $navUser->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf
                <button
                    type="submit"
                    title="Log Out"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/10 text-blue-100 hover:bg-rose-500 hover:text-white transition cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ========================================================= --}}
{{-- 2. MOBILE & TABLET TOP NAVBAR (Below 1024px)              --}}
{{-- ========================================================= --}}
<nav
    x-data="{ open: false, notifOpen: false }"
    class="lg:hidden bg-white/95 backdrop-blur-md border-b border-slate-200/90 text-slate-900 shadow-[0_1px_2px_rgba(15,23,42,0.03)] sticky top-0 z-40"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-2.5">
                    <div class="p-1.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs flex items-center justify-center">
                        <x-application-logo class="block h-7 w-auto" />
                    </div>
                    <span class="font-bold tracking-tight text-sm text-slate-900">
                        PT HASKON CITRA PERDANA
                    </span>
                </a>
            </div>

            <div class="-me-2 flex items-center gap-1.5">
                <button
                    type="button"
                    @click="notifOpen = !notifOpen; open = false"
                    class="relative inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-blue-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition"
                    title="Notifications"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>

                    @if ($unreadNotificationCount > 0)
                        <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold ring-2 ring-white">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </button>

                <button
                    @click="open = !open; notifOpen = false"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition duration-150"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MOBILE NOTIFICATION DRAWER --}}
    <div
        x-cloak
        x-show="notifOpen"
        @click.outside="notifOpen = false"
        class="border-t border-slate-200 bg-white text-slate-900 shadow-xl"
    >
        <div class="px-4 py-3 haskon-gradient-soft border-b border-slate-200/80 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold text-slate-900">Notifications</span>
                @if ($unreadNotificationCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-blue-600 text-white text-[11px] font-bold">
                        {{ $unreadNotificationCount }} new
                    </span>
                @endif
            </div>

            @if ($unreadNotificationCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
            @forelse ($latestNotifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                @endphp
                <a
                    href="{{ route('notifications.read', $notification->id) }}"
                    class="block px-4 py-3 hover:bg-slate-50 {{ $isUnread ? 'bg-blue-50/40' : 'bg-white' }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-bold text-slate-900">{{ $notification->data['title'] ?? 'Task Activity' }}</p>
                        @if ($isUnread)
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                        @endif
                    </div>
                    <p class="mt-0.5 text-xs text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                    <p class="mt-1 text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <div class="px-4 py-6 text-center text-xs text-slate-500">
                    No notifications yet.
                </div>
            @endforelse
        </div>
    </div>

    {{-- MOBILE HAMBURGER MENU --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-slate-200 bg-white">
        <div class="px-4 pt-3 pb-3 space-y-1">
            @foreach ($workspaceItems as $item)
                @if ($item['show'])
                    <a
                        href="{{ $item['href'] }}"
                        class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $item['active'] ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach

            @if ($navUser->isAdmin())
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.*') ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}"
                >
                    Admin Panel
                </a>
            @endif
        </div>

        <div class="pt-4 pb-3 border-t border-slate-200 bg-slate-50/50">
            <div class="px-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full haskon-avatar-blue {{ strlen($navAvatarLabel) > 2 ? 'text-xs' : 'text-sm' }} font-extrabold shadow-xs">
                        {{ $navAvatarLabel }}
                    </span>
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-slate-900 truncate">{{ $navUser->name }}</div>
                        <div class="text-xs text-slate-500 truncate">{{ $navUser->email }}</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 px-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
