<x-layout>
    <section class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Profile</h1>
            <p class="mt-2 text-gray-600">
                Manage your account details and password.
            </p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </section>
</x-layout>
