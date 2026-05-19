<x-layout>
    <section class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="mt-2 text-gray-600">
                Track your pickleball matches and follow your progress over time.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <p class="text-sm text-gray-500">Total matches</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ $totalMatches }}</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <p class="text-sm text-gray-500">Wins</p>
                <p class="mt-2 text-2xl font-bold text-green-600">{{ $wins }}</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <p class="text-sm text-gray-500">Losses</p>
                <p class="mt-2 text-2xl font-bold text-red-600">{{ $losses }}</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <p class="text-sm text-gray-500">Win rate</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ $winRate }}%</p>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="text-xl font-semibold text-gray-900">Latest matches</h2>

            <div class="mt-4 space-y-3">
                @forelse ($latestMatches as $match)
                    <div class="flex items-center justify-between rounded-md border border-gray-200 px-4 py-3">
                        <div>
                            <p class="font-medium text-gray-900">
                                {{ $playerName }}@if ($match->match_type === 'double' && $match->partner_name) &amp; {{ $match->partner_name }}@endif
                                vs
                                {{ $match->opponent_name }}@if ($match->match_type === 'double' && $match->opponent_two_name) &amp; {{ $match->opponent_two_name }}@endif
                            </p>
                            <p class="text-sm text-gray-500">{{ $match->played_at }}</p>
                        </div>

                        <div class="text-right">
                            <p class="font-semibold text-gray-900">{{ $match->your_score }} - {{ $match->opponent_score }}</p>
                            <p class="text-sm {{ $match->your_score === $match->opponent_score ? 'text-gray-600' : ($match->your_score > $match->opponent_score ? 'text-green-600' : 'text-red-600') }}">
                                @if ($match->your_score === $match->opponent_score)
                                    Draw
                                @else
                                    {{ $match->your_score > $match->opponent_score ? 'Win' : 'Loss' }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">No matches added yet.</p>
                @endforelse
            </div>

            <a
                href="/add-match"
                class="mt-4 inline-block rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                Add match
            </a>
        </div>
    </section>
</x-layout>
