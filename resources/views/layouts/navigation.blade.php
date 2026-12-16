@php
    $navUser = Auth::user();
    $unreadNotificationCount = $navUser->unreadNotifications()->count();
    $latestNotifications = $navUser->notifications()->latest()->take(8)->get();
@endphp

<nav
    x-data="{ open: false, notifOpen: false }"
    class="bg-zinc-900 border-b border-zinc-800 text-white shadow-sm relative z-40"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- LEFT SIDE --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="p-1 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center">
                            <x-application-logo class="block h-7 w-auto" />
                        </div>
                        <span class="hidden sm:block font-bold tracking-wider text-sm text-white">
                            PT HASKON CITRA PERDANA
                        </span>
                    </a>
                </div>

                {{-- Navigation Links --}}
                <div class="hidden sm:flex sm:items-center sm:ms-10 sm:gap-2">
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-zinc-800 text-amber-400 font-semibold border border-zinc-700/80 shadow-inner' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}"
                    >
                        Beranda
                    </a>

                    @if ($navUser->canAccessBukuKas())
                        <a
                            href="{{ route('buku-kas.dashboard') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('buku-kas.*') ? 'bg-zinc-800 text-amber-400 font-semibold border border-zinc-700/80 shadow-inner' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}"
                        >
                            Buku Kas
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-medium text-zinc-500 cursor-not-allowed bg-zinc-900/50">
                            Buku Kas
                            <svg class="w-3.5 h-3.5 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                    @endif

                    <a
                        href="{{ route('tasks.index') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('tasks.*') ? 'bg-zinc-800 text-amber-400 font-semibold border border-zinc-700/80 shadow-inner' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}"
                    >
                        Task Management
                    </a>

                    <a
                        href="{{ route('daily-reports.index') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('daily-reports.*') ? 'bg-zinc-800 text-amber-400 font-semibold border border-zinc-700/80 shadow-inner' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}"
                    >
                        Daily Report
                    </a>

                    @if ($navUser->isAdmin())
                        <a
                            href="{{ route('admin.groups.index') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.groups.*') ? 'bg-zinc-800 text-amber-400 font-semibold border border-zinc-700/80 shadow-inner' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}"
                        >
                            Kelola Group
                        </a>
                    @endif
                </div>
            </div>

            {{-- RIGHT SIDE (DESKTOP: BELL + PROFILE) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-3">
                <div class="relative" @click.outside="notifOpen = false">
                    <button
                        type="button"
                        @click="notifOpen = !notifOpen"
                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-lg bg-zinc-800/90 hover:bg-zinc-800 text-zinc-300 hover:text-white border border-zinc-700/70 focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
                        title="Notifikasi"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>

                        @if ($unreadNotificationCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold ring-2 ring-zinc-900">
                                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                            </span>
                        @endif
                    </button>

                    <div
                        x-cloak
                        x-show="notifOpen"
                        x-transition.origin.top.right
                        class="absolute right-0 mt-2 w-96 rounded-2xl bg-white text-zinc-900 shadow-2xl border border-zinc-200 overflow-hidden z-50"
                    >
                        <div class="px-4 py-3 bg-zinc-900 text-white flex items-center justify-between border-b border-zinc-800">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold">Notifikasi</span>
                                @if ($unreadNotificationCount > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-zinc-950 text-[11px] font-bold">
                                        {{ $unreadNotificationCount }} baru
                                    </span>
                                @endif
                            </div>

                            @if ($unreadNotificationCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-amber-400 hover:text-amber-300 transition">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-96 overflow-y-auto divide-y divide-zinc-100">
                            @forelse ($latestNotifications as $notification)
                                @php
                                    $isUnread = is_null($notification->read_at);
                                    $nType = $notification->data['type'] ?? 'assigned';
                                @endphp
                                <a
                                    href="{{ route('notifications.read', $notification->id) }}"
                                    class="flex items-start gap-3 px-4 py-3.5 hover:bg-zinc-50 transition {{ $isUnread ? 'bg-amber-50/40' : 'bg-white' }}"
                                >
                                    <div class="mt-0.5 flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center {{ $nType === 'assigned' ? 'bg-zinc-900 text-amber-400' : ($nType === 'status_changed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') }}">
                                        @if ($nType === 'assigned')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        @elseif ($nType === 'status_changed')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-xs font-bold text-zinc-900 truncate">
                                                {{ $notification->data['title'] ?? 'Aktivitas Task' }}
                                            </p>
                                            @if ($isUnread)
                                                <span class="w-2 h-2 rounded-full bg-amber-500 flex-shrink-0"></span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-xs text-zinc-600 line-clamp-2 leading-relaxed">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                        <p class="mt-1 text-[10px] font-medium text-zinc-400">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <div class="px-4 py-8 text-center">
                                    <p class="text-xs font-semibold text-zinc-700">Belum ada notifikasi</p>
                                    <p class="text-[11px] text-zinc-400 mt-0.5">Pemberitahuan tugas dan komentar baru akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <x-dropdown align="right" width="48" content-classes="py-1.5 bg-zinc-900 border border-zinc-700/90 rounded-xl shadow-xl">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-sm font-medium text-zinc-200 bg-zinc-800/90 hover:bg-zinc-800 hover:text-white border border-zinc-700/70 focus:outline-none focus:ring-2 focus:ring-amber-400 transition duration-150">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-400 text-zinc-950 text-xs font-bold shadow-xs">
                                {{ strtoupper(substr($navUser->name, 0, 1)) }}
                            </span>
                            <span class="font-medium text-zinc-200">{{ $navUser->name }}</span>
                            <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if ($navUser->isAdmin())
                            <x-dropdown-link :href="route('admin.groups.index')" class="text-amber-400 hover:bg-zinc-800 hover:text-amber-300 font-semibold">
                                Kelola Group
                            </x-dropdown-link>
                        @endif
                        <x-dropdown-link :href="route('profile.edit')" class="text-zinc-200 hover:bg-zinc-800 hover:text-white">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" class="text-red-400 hover:bg-zinc-800 hover:text-red-300" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- MOBILE BUTTONS --}}
            <div class="-me-2 flex items-center gap-1.5 sm:hidden">
                <button
                    type="button"
                    @click="notifOpen = !notifOpen; open = false"
                    class="relative inline-flex items-center justify-center p-2 rounded-lg text-zinc-300 hover:text-white hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
                    title="Notifikasi"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>

                    @if ($unreadNotificationCount > 0)
                        <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold ring-2 ring-zinc-900">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </button>

                <button
                    @click="open = !open; notifOpen = false"
                    class="inline-flex items-center justify-center p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-400 transition duration-150"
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
        class="sm:hidden border-t border-zinc-800 bg-white text-zinc-900 shadow-2xl"
    >
        <div class="px-4 py-3 bg-zinc-950 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold">Notifikasi</span>
                @if ($unreadNotificationCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-zinc-950 text-[11px] font-bold">
                        {{ $unreadNotificationCount }} baru
                    </span>
                @endif
            </div>

            @if ($unreadNotificationCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-amber-400">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-zinc-100">
            @forelse ($latestNotifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                @endphp
                <a
                    href="{{ route('notifications.read', $notification->id) }}"
                    class="block px-4 py-3 hover:bg-zinc-50 {{ $isUnread ? 'bg-amber-50/40' : 'bg-white' }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-bold text-zinc-900">{{ $notification->data['title'] ?? 'Aktivitas Task' }}</p>
                        @if ($isUnread)
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        @endif
                    </div>
                    <p class="mt-0.5 text-xs text-zinc-600">{{ $notification->data['message'] ?? '' }}</p>
                    <p class="mt-1 text-[10px] text-zinc-400">{{ $notification->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <div class="px-4 py-6 text-center text-xs text-zinc-500">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </div>

    {{-- MOBILE NAVIGATION --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden border-t border-zinc-800 bg-zinc-900">
        <div class="px-4 pt-3 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-zinc-800 text-amber-400 border border-zinc-700/80' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}">
                Beranda
            </a>

            @if ($navUser->canAccessBukuKas())
                <a href="{{ route('buku-kas.dashboard') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('buku-kas.*') ? 'bg-zinc-800 text-amber-400 border border-zinc-700/80' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}">
                    Buku Kas
                </a>
            @else
                <span class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-zinc-600 bg-zinc-900/50 cursor-not-allowed">
                    Buku Kas
                    <svg class="w-3.5 h-3.5 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
            @endif

            <a href="{{ route('tasks.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('tasks.*') ? 'bg-zinc-800 text-amber-400 border border-zinc-700/80' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}">
                Task Management
            </a>

            <a href="{{ route('daily-reports.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('daily-reports.*') ? 'bg-zinc-800 text-amber-400 border border-zinc-700/80' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}">
                Daily Report
            </a>

            @if ($navUser->isAdmin())
                <a href="{{ route('admin.groups.index') }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.groups.*') ? 'bg-zinc-800 text-amber-400 border border-zinc-700/80' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60' }}">
                    Kelola Group
                </a>
            @endif
        </div>

        <div class="pt-4 pb-3 border-t border-zinc-800">
            <div class="px-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-amber-400 text-zinc-950 text-sm font-bold">
                        {{ strtoupper(substr($navUser->name, 0, 1)) }}
                    </span>
                    <div>
                        <div class="font-semibold text-sm text-zinc-100">{{ $navUser->name }}</div>
                        <div class="text-xs text-zinc-400">{{ $navUser->email }}</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 px-4 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 rounded-lg text-sm font-medium text-red-400 hover:bg-zinc-800 hover:text-red-300 transition">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>