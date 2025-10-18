<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <h2 class="text-2xl font-bold text-center mb-6">
   <strong> Blog App Login</strong>
</h2>


        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <!-- Login Button -->
        <div class="mt-6 flex justify-center">
    <x-primary-button class="w-1/2 text-center px-4 py-2 text-sm">
        {{ __('Login') }}
    </x-primary-button>
</div>


        <!-- Links -->
        <div class="mt-4 text-center space-y-2">
            @if (Route::has('password.request'))
                <div>
                    <a class="text-sm text-gray-600 hover:text-gray-900 font-medium" href="{{ route('password.request') }}">
                        {{ __('Forgot Password?') }}
                    </a>
                </div>
            @endif

            @if (Route::has('register'))
                <div>
                    <span class="text-sm text-gray-600">Don't have an account?</span>
                    <a class="text-sm text-indigo-600 hover:text-indigo-900 font-medium" href="{{ route('register') }}">
                        {{ __('Register') }}
                    </a>
                </div>
            @endif
        </div>

    </form>
</x-guest-layout>
