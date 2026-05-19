<x-layout>
    <section class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Match</h1>
            <p class="mt-2 text-gray-600">
                Update the details for this pickleball match.
            </p>
        </div>

        <form method="POST" action="/matches/{{ $match->id }}" class="space-y-4 rounded-lg border border-gray-200 bg-white p-6" data-match-form>
            @csrf
            @method('PUT')

            <div class="rounded-md bg-gray-50 px-4 py-3">
                <p class="text-sm text-gray-500">Player</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $playerName }}</p>
            </div>

            <div>
                <label for="match_type" class="block text-sm font-medium text-gray-700">
                    Match type
                </label>
                <select
                    id="match_type"
                    name="match_type"
                    data-match-type
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
                    <option value="single" @selected(old('match_type', $match->match_type) === 'single')>Single</option>
                    <option value="double" @selected(old('match_type', $match->match_type) === 'double')>Double</option>
                </select>
                @error('match_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div data-double-fields class="{{ old('match_type', $match->match_type) === 'double' ? '' : 'hidden' }}">
                <label for="partner_name" class="block text-sm font-medium text-gray-700">
                    Partner name
                </label>
                <input
                    id="partner_name"
                    name="partner_name"
                    type="text"
                    value="{{ old('partner_name', $match->partner_name) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
                @error('partner_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="opponent_name" class="block text-sm font-medium text-gray-700">
                    Opponent name
                </label>
                <input
                    id="opponent_name"
                    name="opponent_name"
                    type="text"
                    value="{{ old('opponent_name', $match->opponent_name) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
                @error('opponent_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div data-double-fields class="{{ old('match_type', $match->match_type) === 'double' ? '' : 'hidden' }}">
                <label for="opponent_two_name" class="block text-sm font-medium text-gray-700">
                    Second opponent name
                </label>
                <input
                    id="opponent_two_name"
                    name="opponent_two_name"
                    type="text"
                    value="{{ old('opponent_two_name', $match->opponent_two_name) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
                @error('opponent_two_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="your_score" class="block text-sm font-medium text-gray-700">
                        Your score
                    </label>
                    <input
                        id="your_score"
                        name="your_score"
                        type="number"
                        value="{{ old('your_score', $match->your_score) }}"
                        class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                    >
                    @error('your_score')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="opponent_score" class="block text-sm font-medium text-gray-700">
                        Opponent score
                    </label>
                    <input
                        id="opponent_score"
                        name="opponent_score"
                        type="number"
                        value="{{ old('opponent_score', $match->opponent_score) }}"
                        class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                    >
                    @error('opponent_score')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="played_at" class="block text-sm font-medium text-gray-700">
                    Match date
                </label>
                <input
                    id="played_at"
                    name="played_at"
                    type="date"
                    value="{{ old('played_at', $match->played_at) }}"
                    max="{{ now()->toDateString() }}"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >
                @error('played_at')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">
                    Notes
                </label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2"
                >{{ old('notes', $match->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Update match
                </button>

                <a href="/matches" class="text-sm font-semibold text-gray-600 hover:text-gray-900">
                    Cancel
                </a>
            </div>
        </form>
    </section>

    <script>
        document.querySelectorAll('[data-match-form]').forEach((form) => {
            const matchType = form.querySelector('[data-match-type]');
            const doubleFields = form.querySelectorAll('[data-double-fields]');

            const toggleDoubleFields = () => {
                doubleFields.forEach((field) => {
                    field.classList.toggle('hidden', matchType.value !== 'double');
                });
            };

            matchType.addEventListener('change', toggleDoubleFields);
            toggleDoubleFields();
        });
    </script>
</x-layout>
