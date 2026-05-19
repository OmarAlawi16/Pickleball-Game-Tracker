<?php

namespace App\Http\Controllers;

use App\Models\PickleballMatch;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return view('dashboard', [
                'totalMatches' => 0,
                'wins' => 0,
                'losses' => 0,
                'winRate' => 0,
                'latestMatches' => collect(),
                'playerName' => null,
            ]);
        }

        $matches = $user->pickleballMatches();

        $totalMatches = (clone $matches)->count();
        $wins = (clone $matches)->whereColumn('your_score', '>', 'opponent_score')->count();
        $losses = (clone $matches)->whereColumn('your_score', '<', 'opponent_score')->count();
        $winRate = $totalMatches > 0 ? round(($wins / $totalMatches) * 100) : 0;
        $latestMatches = (clone $matches)->latest()->take(3)->get();

        return view('dashboard', [
            'totalMatches' => $totalMatches,
            'wins' => $wins,
            'losses' => $losses,
            'winRate' => $winRate,
            'latestMatches' => $latestMatches,
            'playerName' => $user->displayName(),
        ]);
    }
}
