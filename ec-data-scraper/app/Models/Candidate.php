<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    protected $fillable = [
        'election_year',
        'candidate_name',
        'party',
        'position'
    ];

    protected $casts = [
        'election_year' => 'integer',
        'position' => 'integer',
    ];

    public function votingResults(): HasMany
    {
        return $this->hasMany(VotingResult::class);
    }

    public function getTotalVotesAttribute(): int
    {
        return $this->votingResults()->sum('votes');
    }

    public function getTotalVotePercentageAttribute(): float
    {
        $totalVotes = VotingResult::whereHas('pollingStation', function($query) {
            $query->where('election_year', $this->election_year);
        })->sum('votes');

        if ($totalVotes == 0) {
            return 0;
        }

        return round(($this->total_votes / $totalVotes) * 100, 2);
    }
}
