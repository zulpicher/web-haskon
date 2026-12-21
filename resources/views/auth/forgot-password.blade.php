<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">Forgot Password?</h1>
        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Enter your registered email address and we will send you a password reset link.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" placeholder="name@haskon.co.id" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3 text-sm">
                Send Reset Link
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 hover:text-blue-700 transition">
                &larr; Back to sign in
            </a>
        </div>
    </form>
</x-guest-layout>
