<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">Sign In</h1>
        <p class="text-xs text-slate-500 mt-1">Sign in to PT HASKON CITRA PERDANA internal operations portal.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email"
                class="block w-full"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="name@haskon.co.id"
                required
                autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <x-text-input id="password"
                class="block w-full"
                type="password"
                name="password"
                placeholder="••••••••"
                required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded-md border-slate-300 text-blue-600 shadow-2xs focus:ring-blue-500 focus:ring-offset-0 h-4 w-4"
                    name="remember">
                <span class="ms-2 text-xs font-medium text-slate-600">Remember me</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3 text-sm">
                Sign In
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <div class="pt-4 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700 transition">
                        Create an account
                    </a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>
