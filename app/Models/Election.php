<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'transaction_id',
        'title',
        'slug',
        'school_name',
        'period',
        'location',
        'start_time',
        'end_time',
        'panitia_token',
        'is_active',
        'is_result_published',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'is_active' => 'boolean',
            'is_result_published' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class)->orderBy('number');
    }

    public function voterTokens()
    {
        return $this->hasMany(VoterToken::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function canAddCandidate(): bool
    {
        return $this->candidates()->count() < ($this->package->max_candidates ?? 4);
    }

    public function canAddVoterToken(): bool
    {
        return $this->voterTokens()->count() < ($this->package->max_voters ?? 10);
    }

    public function remainingCandidateSlots(): int
    {
        return max(0, ($this->package->max_candidates ?? 4) - $this->candidates()->count());
    }

    public function remainingVoterSlots(): int
    {
        return max(0, ($this->package->max_voters ?? 10) - $this->voterTokens()->count());
    }
}
