<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VotingResult extends Model
{
    protected $fillable = [
        'polling_station_id',
        'candidate_id',
        'votes',
        'vote_percentage'
    ];

    protected $casts = [
        'votes' => 'integer',
        'vote_percentage' => 'decimal:2',
    ];

    public function pollingStation(): BelongsTo
    {
        return $this->belongsTo(PollingStation::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
