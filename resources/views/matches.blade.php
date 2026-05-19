<x-layout>
    <section class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Match History</h1>
                <p class="mt-2 text-gray-600">
                    View your previous pickleball matches.
                </p>
            </div>

            <a
                href="/add-match"
                class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                Add match
            </a>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Match</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Score</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Result</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($matches as $match)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $playerName }}@if ($match->match_type === 'double' && $match->partner_name) &amp; {{ $match->partner_name }}@endif
                                vs
                                {{ $match->opponent_name }}@if ($match->match_type === 'double' && $match->opponent_two_name) &amp; {{ $match->opponent_two_name }}@endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $match->your_score }} - {{ $match->opponent_score }}
                            </td>
                            <td class="px-4 py-3 text-sm font-medium {{ $match->your_score === $match->opponent_score ? 'text-gray-600' : ($match->your_score > $match->opponent_score ? 'text-green-600' : 'text-red-600') }}">
                                @if ($match->your_score === $match->opponent_score)
                                    Draw
                                @else
                                    {{ $match->your_score > $match->opponent_score ? 'Win' : 'Loss' }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $match->played_at }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-3">
                                    <a href="/matches/{{ $match->id }}/edit" class="font-semibold text-blue-600 hover:text-blue-800">
                                        Edit
                                    </a>

                                    <form method="POST" action="/matches/{{ $match->id }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="font-semibold text-red-600 hover:text-red-800">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                No matches added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
