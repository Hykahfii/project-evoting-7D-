<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'voter_token_id',
        'candidate_id',
        'voted_at',
    ];

    protected function casts(): array
    {
        return [
            'voted_at' => 'datetime',
        ];
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function voterToken()
    {
        return $this->belongsTo(VoterToken::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
