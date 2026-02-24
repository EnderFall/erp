<x-guest-layout title="Register">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-input type="text" name="name" label="Name" value="{{ old('name') }}" required autofocus :error="$errors->first('name')" />
        <x-input type="email" name="email" label="Email" value="{{ old('email') }}" required :error="$errors->first('email')" />
        <x-input type="password" name="password" label="Password" required :error="$errors->first('password')" />
        <x-input type="password" name="password_confirmation" label="Confirm Password" required />
        <x-button type="submit" class="w-full justify-center">Register</x-button>
        <p class="text-center text-sm text-gray-600">Already have an account? <a href="{{ route('login') }}" class="text-indigo-700 hover:underline">Login</a></p>
    </form>
</x-guest-layout>
