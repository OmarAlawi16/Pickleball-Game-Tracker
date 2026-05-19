<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickleballMatch extends Model
{
    protected $fillable = [
        'match_type',
        'partner_name',
        'opponent_name',
        'opponent_two_name',
        'your_score',
        'opponent_score',
        'played_at',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
