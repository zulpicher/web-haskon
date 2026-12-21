@php
    $navUser = Auth::user();
    $unreadNotificationCount = $navUser->unreadNotifications()->count();
    $latestNotifications = $navUser->notifications()->latest()->take(8)->get();
@endphp

<nav
    x-data="{ open: false, notifOpen: false }"
    class="bg-white/95 backdrop-blur-md border-b border-slate-200/90 text-slate-900 shadow-[0_1px_2px_rgba(15,23,42,0.03)] sticky top-0 z-40"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- LEFT SIDE --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
                        <div class="p-1.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs group-hover:border-blue-300 transition flex items-center justify-center">
                            <x-application-logo class="block h-7 w-auto" />
                        </div>
                        <span class="hidden sm:block font-bold tracking-tight text-sm text-slate-900 group-hover:text-blue-700 transition">
                            PT HASKON CITRA PERDANA
                        </span>
                    </a>
                </div>

                {{-- Navigation Links (Google Workspace Soft Pill Style) --}}
                <div class="hidden sm:flex sm:items-center sm:ms-9 sm:gap-1.5">
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-full text-sm transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-50 to-indigo-50/80 text-blue-700 font-semibold ring-1 ring-inset ring-blue-200/80 shadow-2xs' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}"
                    >
                        Dashboard
                    </a>

                    @if ($navUser->canAccessBukuKas())
                        <a
                            href="{{ route('buku-kas.dashboard') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-full text-sm transition duration-150 {{ request()->routeIs('buku-kas.*') ? 'bg-gradient-to-r from-blue-50 to-indigo-50/80 text-blue-700 font-semibold ring-1 ring-inset ring-blue-200/80 shadow-2xs' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}"
                        >
                            Cash Book
                        </a>
                    @else
                        <span
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-sm font-medium text-slate-400 cursor-not-allowed bg-slate-50 border border-slate-100"
                            title="Restricted to Accountant & Admin"
                        >
                            Cash Book
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                    @endif

                    <a
                        href="{{ route('tasks.index') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-full text-sm transition duration-150 {{ request()->routeIs('tasks.*') ? 'bg-gradient-to-r from-blue-50 to-indigo-50/80 text-blue-700 font-semibold ring-1 ring-inset ring-blue-200/80 shadow-2xs' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}"
                    >
                        Task Management
                    </a>

                    <a
                        href="{{ route('daily-reports.index') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-full text-sm transition duration-150 {{ request()->routeIs('daily-reports.*') ? 'bg-gradient-to-r from-blue-50 to-indigo-50/80 text-blue-700 font-semibold ring-1 ring-inset ring-blue-200/80 shadow-2xs' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}"
                    >
                        Daily Report
                    </a>

                    @if ($navUser->isAdmin())
                        <a
                            href="{{ route('admin.groups.index') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-full text-sm transition duration-150 {{ request()->routeIs('admin.groups.*') ? 'bg-gradient-to-r from-blue-50 to-indigo-50/80 text-blue-700 font-semibold ring-1 ring-inset ring-blue-200/80 shadow-2xs' : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}"
                        >
                            Manage Groups
                        </a>
                    @endif
                </div>
            </div>

            {{-- RIGHT SIDE (DESKTOP: BELL + PROFILE) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-2.5">
                <div class="relative" @click.outside="notifOpen = false">
                    <button
                        type="button"
                        @click="notifOpen = !notifOpen"
                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-white hover:bg-slate-100 text-slate-600 hover:text-blue-600 border border-slate-200/90 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition"
                        title="Notifications"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>

                        @if ($unreadNotificationCount > 0)
                            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold ring-2 ring-white">
                                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                            </span>
                        @endif
                    </button>

                    <div
                        x-cloak
                        x-show="notifOpen"
                        x-transition.origin.top.right
                        class="absolute right-0 mt-2.5 w-96 rounded-2xl bg-white text-slate-900 shadow-xl shadow-slate-900/10 border border-slate-200/90 overflow-hidden z-50"
                    >
                        <div class="px-4 py-3.5 haskon-gradient-soft flex items-center justify-between border-b border-slate-200/80">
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
                                    <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition cursor-pointer">
                                        Mark all read
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-96 overflow-y-auto divide-y divide-slate-100">
                            @forelse ($latestNotifications as $notification)
                                @php
                                    $isUnread = is_null($notification->read_at);
                                    $nType = $notification->data['type'] ?? 'assigned';
                                @endphp
                                <a
                                    href="{{ route('notifications.read', $notification->id) }}"
                                    class="flex items-start gap-3 px-4 py-3.5 hover:bg-slate-50 transition {{ $isUnread ? 'bg-blue-50/40' : 'bg-white' }}"
                                >
                                    <div class="mt-0.5 flex-shrink-0 w-8 h-8 rounded-lg border flex items-center justify-center {{ $nType === 'assigned' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($nType === 'status_changed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-indigo-50 text-indigo-600 border-indigo-100') }}">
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
                                            <p class="text-xs font-bold text-slate-900 truncate">
                                                {{ $notification->data['title'] ?? 'Task Activity' }}
                                            </p>
                                            @if ($isUnread)
                                                <span class="w-2 h-2 rounded-full bg-blue-600 flex-shrink-0"></span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                        <p class="mt-1 text-[10px] font-medium text-slate-400">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <div class="px-4 py-8 text-center">
                                    <p class="text-xs font-semibold text-slate-700">No notifications yet</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">New task updates and comments will appear here.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <x-dropdown align="right" width="48" content-classes="py-1.5 bg-white border border-slate-200/90 rounded-xl shadow-xl shadow-slate-900/10">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-200/90 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition duration-150 cursor-pointer">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full haskon-avatar-blue text-xs font-bold shadow-2xs">
                                {{ strtoupper(substr($navUser->name, 0, 1)) }}
                            </span>
                            <span class="font-semibold text-slate-700">{{ $navUser->name }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if ($navUser->isAdmin())
                            <x-dropdown-link :href="route('admin.groups.index')" class="text-blue-700 hover:bg-blue-50 font-semibold">
                                Manage Groups
                            </x-dropdown-link>
                        @endif
                        <x-dropdown-link :href="route('profile.edit')" class="text-slate-700 hover:bg-slate-50 hover:text-slate-900">
                            Profile
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" class="text-rose-600 hover:bg-rose-50 hover:text-rose-700 font-medium" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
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
        class="sm:hidden border-t border-slate-200 bg-white text-slate-900 shadow-xl"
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

    {{-- MOBILE NAVIGATION --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden border-t border-slate-200 bg-white">
        <div class="px-4 pt-3 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                Dashboard
            </a>

            @if ($navUser->canAccessBukuKas())
                <a href="{{ route('buku-kas.dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('buku-kas.*') ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Cash Book
                </a>
            @else
                <span class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 bg-slate-50 cursor-not-allowed">
                    Cash Book
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
            @endif

            <a href="{{ route('tasks.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('tasks.*') ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                Task Management
            </a>

            <a href="{{ route('daily-reports.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('daily-reports.*') ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                Daily Report
            </a>

            @if ($navUser->isAdmin())
                <a href="{{ route('admin.groups.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.groups.*') ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Manage Groups
                </a>
            @endif
        </div>

        <div class="pt-4 pb-3 border-t border-slate-200 bg-slate-50/50">
            <div class="px-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full haskon-avatar-blue text-sm font-bold shadow-xs">
                        {{ strtoupper(substr($navUser->name, 0, 1)) }}
                    </span>
                    <div>
                        <div class="font-bold text-sm text-slate-900">{{ $navUser->name }}</div>
                        <div class="text-xs text-slate-500">{{ $navUser->email }}</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 px-4 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-white hover:text-blue-700 transition">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
