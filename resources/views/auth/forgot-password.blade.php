@section('title', 'Forgot Password')
<x-guest-layout>
    <div class="flex flex-col items-center mb-6">
        <img src="{{ asset('img/GLEaTS.png') }}" alt="GLEaTS Logo" class="w-32 h-auto mb-4">
        <hr class="my-6 border-gray-300 w-full">
        <h2 class="text-2xl font-semibold text-gray-800">Reset Password</h2>
    </div>

    <div class="mb-4 text-sm text-gray-600 text-center">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full justify-center">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>

    <hr class="my-6 border-gray-300 w-full">

    <div class="text-center">
        <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">
            {{ __('Back to Login') }}
        </a>
    </div>
</x-guest-layout>

</html>