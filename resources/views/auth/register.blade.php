@extends('layouts.storefront')

@section('title', 'Register - ' . config('app.name'))

@section('content')
<div class="max-w-md mx-auto px-4 pt-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-serif text-stone-900 mb-4">Create Account</h1>
        <p class="text-stone-500 font-light">Join us to experience the best of curated shopping.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-2">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-2 text-xs text-red-600 font-light">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-2">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none @error('email') border-red-500 @enderror">
            @error('email')
                <p class="mt-2 text-xs text-red-600 font-light">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone Number -->
        <div>
            <label for="phone" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-2">Phone Number</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none @error('phone') border-red-500 @enderror">
            @error('phone')
                <p class="mt-2 text-xs text-red-600 font-light">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none @error('password') border-red-500 @enderror">
            @error('password')
                <p class="mt-2 text-xs text-red-600 font-light">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-2">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                   class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
        </div>

        <div>
            <button type="submit" class="w-full bg-stone-900 text-white px-8 py-4 uppercase tracking-widest text-sm font-semibold hover:bg-stone-800 transition-colors">
                Create Account
            </button>
        </div>
    </form>

    <div class="mt-12 pt-8 border-t border-stone-200 text-center">
        <p class="text-stone-500 font-light text-sm">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-stone-900 font-semibold hover:text-stone-600 transition-colors ml-1">Sign in instead</a>
        </p>
    </div>
</div>
@endsection
