@extends('layouts.storefront')

@section('title', 'Your Profile - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-serif text-stone-900 mb-12 border-b border-stone-200 pb-4">Account Settings</h1>

    <div class="max-w-3xl space-y-12">
        <div class="bg-white p-8 border border-stone-200">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bg-white p-8 border border-stone-200">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bg-white p-8 border border-stone-200">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
