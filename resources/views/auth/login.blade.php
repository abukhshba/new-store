@extends('layouts.storefront')

@section('title', 'Login - ' . config('app.name'))

@section('content')
<div class="max-w-md mx-auto px-4 py-24">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-serif text-stone-900 mb-4">Welcome Back</h1>
        <p class="text-stone-500 font-light">Please enter your details to sign in to your account.</p>
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-6 p-4 bg-stone-100 text-stone-700 text-sm font-light border border-stone-200">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-2">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none @error('email') border-red-500 @enderror">
            @error('email')
                <p class="mt-2 text-xs text-red-600 font-light">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-sm uppercase tracking-widest font-semibold text-stone-900">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-stone-500 hover:text-stone-900 transition-colors font-light">Forgot?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none @error('password') border-red-500 @enderror">
            @error('password')
                <p class="mt-2 text-xs text-red-600 font-light">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="rounded-none border-stone-300 text-stone-900 focus:ring-0">
            <label for="remember_me" class="ml-2 text-sm text-stone-500 font-light">Remember me</label>
        </div>

        <div>
            <button type="submit" class="w-full bg-stone-900 text-white px-8 py-4 uppercase tracking-widest text-sm font-semibold hover:bg-stone-800 transition-colors">
                Sign In
            </button>
        </div>
    </form>

    <div class="mt-12 pt-8 border-t border-stone-200 text-center">
        <p class="text-stone-500 font-light text-sm">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-stone-900 font-semibold hover:text-stone-600 transition-colors ml-1">Create one now</a>
        </p>
    </div>
</div>
@endsection
