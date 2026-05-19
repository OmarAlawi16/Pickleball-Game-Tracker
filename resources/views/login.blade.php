<x-layout>
    <section class="mx-auto max-w-md space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Login</h1>
            <p class="mt-2 text-gray-600">
                Sign in to continue tracking your matches.
            </p>
        </div>

        <form class="space-y-4 rounded-lg border border-gray-200 bg-white p-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                Login
            </button>
        </form>
    </section>
</x-layout>
