<?php

namespace App\Http\Controllers;

use App\Models\PickleballMatch;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user();

        $matches = $user
            ? $user->pickleballMatches()->latest()->get()
            : collect();

        return view('matches', [
            'matches' => $matches,
            'playerName' => $user?->displayName(),
        ]);
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('add-match', [
            'playerName' => $user->displayName(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedMatchData($request);

        /** @var User $user */
        $user = Auth::user();

        $user->pickleballMatches()->create($validated);

        return redirect('/matches');
    }

    public function edit(PickleballMatch $match)
    {
        $this->authorizeMatchOwner($match);

        /** @var User $user */
        $user = Auth::user();

        return view('edit-match', [
            'match' => $match,
            'playerName' => $user->displayName(),
        ]);
    }

    public function update(Request $request, PickleballMatch $match)
    {
        $this->authorizeMatchOwner($match);

        $validated = $this->validatedMatchData($request);

        $match->update($validated);

        return redirect('/matches');
    }

    public function destroy(PickleballMatch $match)
    {
        $this->authorizeMatchOwner($match);

        $match->delete();

        return redirect('/matches');
    }

    private function rules()
    {
        return [
            'match_type' => 'required|in:single,double',
            'partner_name' => 'nullable|required_if:match_type,double|string|max:255',
            'opponent_name' => 'required|string|max:255',
            'opponent_two_name' => 'nullable|required_if:match_type,double|string|max:255',
            'your_score' => 'required|integer|min:0|different:opponent_score',
            'opponent_score' => 'required|integer|min:0',
            'played_at' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string',
        ];
    }

    private function messages()
    {
        return [
            'partner_name.required_if' => 'Partner name is required for double matches.',
            'opponent_two_name.required_if' => 'Second opponent name is required for double matches.',
            'your_score.different' => 'The scores cannot be the same because pickleball matches cannot end in a draw.',
            'played_at.before_or_equal' => 'The match date cannot be in the future.',
        ];
    }

    private function validatedMatchData(Request $request): array
    {
        $validated = $request->validate($this->rules(), $this->messages());

        if ($validated['match_type'] === 'single') {
            $validated['partner_name'] = null;
            $validated['opponent_two_name'] = null;
        }

        return $validated;
    }

    private function authorizeMatchOwner(PickleballMatch $match): void
    {
        abort_unless($match->user_id === Auth::id(), 403);
    }
}
