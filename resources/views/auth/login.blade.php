<x-guest-layout title="Login">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-input type="email" name="email" label="Email" value="{{ old('email') }}" required autofocus :error="$errors->first('email')" />
        <x-input type="password" name="password" label="Password" required :error="$errors->first('password')" />
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-300">
            Remember me
        </label>
        <x-button type="submit" class="w-full justify-center">Login</x-button>
        <p class="text-center text-sm text-gray-600">No account? <a href="{{ route('register') }}" class="text-indigo-700 hover:underline">Register</a></p>
    </form>
</x-guest-layout>
