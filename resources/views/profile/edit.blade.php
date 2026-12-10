<x-app-layout title="Profile">
    <div class="page max-w-3xl space-y-6 py-8">
        <x-page-header title="Profile settings" subtitle="Manage your account details, delivery defaults and password." />
        <div class="card card-pad"><div class="max-w-xl">@include('profile.partials.update-profile-information-form')</div></div>
        <div class="card card-pad"><div class="max-w-xl">@include('profile.partials.update-password-form')</div></div>
        <div class="card card-pad"><div class="max-w-xl">@include('profile.partials.delete-user-form')</div></div>
    </div>
</x-app-layout>
