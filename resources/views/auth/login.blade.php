
@section('title', 'Login')
<x-guest-layout>
    <div class="flex flex-col items-center mb-6">
        <img src="{{ asset('img/GLEaTS.png') }}" alt="GLEaTS Logo" class="w-32 h-auto mb-4">
        <hr class="my-6 border-gray-300 w-full">
        <h2 class="text-2xl font-semibold text-gray-800">Login</h2>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>
        <div class="flex items-center justify-end mt-4 ">
            <x-primary-button class="w-full justify-center">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    
    <div class="mt-4 text-center">
        @if (Route::has('password.request'))
            <a class="text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                {{ __('Forgot your password?') }}
            </a>
        @endif
    </div>

    <hr class="my-6 border-gray-300 w-full">

    <div class="text-center">
        <span class="text-sm text-gray-600">Don't have an account?</span>
        <a href="{{ route('register') }}" class="ml-1 text-sm text-indigo-600 hover:text-indigo-800 font-semibold">
            {{ __('Register') }}
        </a>
    </div>
</x-guest-layout>


</html>