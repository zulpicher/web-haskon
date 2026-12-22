@php
    $navUser = Auth::user();
    $unreadNotificationCount = $navUser->unreadNotifications()->count();
    $latestNotifications = $navUser->notifications()->latest()->take(8)->get();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#f8fafd] text-slate-900">
            @include('layouts.navigation')

            {{-- Right Workspace Area (Pure Static Offset on Desktop — Zero Layout Shift) --}}
            <div class="min-h-screen flex flex-col lg:pl-60">
                @isset($header)
                    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-[0_1px_2px_rgba(15,23,42,0.03)] sticky top-0 z-30">
                        <div class="max-w-7xl mx-auto py-4 sm:py-5 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                {{ $header }}
                            </div>

                            {{-- Desktop Notification Bell --}}
                            <div
                                x-data="{ desktopNotifOpen: false }"
                                class="hidden lg:flex items-center gap-3 shrink-0 pl-3 border-l border-slate-200/80"
                            >
                                <div class="relative" @click.outside="desktopNotifOpen = false">
                                    <button
                                        type="button"
                                        @click="desktopNotifOpen = !desktopNotifOpen"
                                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50/90 hover:bg-blue-50 text-slate-600 hover:text-blue-600 border border-slate-200/90 hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition cursor-pointer"
                                        title="Notifications"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>

                                        @if ($unreadNotificationCount > 0)
                                            <span class="absolute -top-1.5 -right-1.5 inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold ring-2 ring-white">
                                                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                                            </span>
                                        @endif
                                    </button>

                                    <div
                                        x-cloak
                                        x-show="desktopNotifOpen"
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
                            </div>
                        </div>
                    </header>
                @endisset

                <main class="py-6 flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
