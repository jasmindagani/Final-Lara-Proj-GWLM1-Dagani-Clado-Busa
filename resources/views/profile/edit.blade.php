<x-app-layout>
    <x-slot name="header">Profile</x-slot>

    <div class="card pad profile-page">@include('profile.partials.update-profile-information-form')</div>
    <div class="card pad profile-page">@include('profile.partials.update-password-form')</div>
</x-app-layout>
