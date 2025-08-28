<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PollingStation extends Model
{
    protected $fillable = [
        'election_year',
        'district',
        'constituency',
        'sub_county',
        'parish',
        'station_name',
        'station_code',
        'registered_voters',
        'valid_votes',
        'invalid_votes',
        'total_votes',
        'notes'
    ];

    protected $casts = [
        'election_year' => 'integer',
        'registered_voters' => 'integer',
        'valid_votes' => 'integer',
        'invalid_votes' => 'integer',
        'total_votes' => 'integer',
    ];

    public function votingResults(): HasMany
    {
        return $this->hasMany(VotingResult::class);
    }

    public function getVoteTurnoutPercentageAttribute(): ?float
    {
        if (!$this->registered_voters || $this->registered_voters == 0) {
            return null;
        }

        return round(($this->total_votes / $this->registered_voters) * 100, 2);
    }
}
