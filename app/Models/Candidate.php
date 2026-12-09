<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'number',
        'chairman_name',
        'chairman_class',
        'chairman_photo',
        'vice_name',
        'vice_class',
        'vice_photo',
        'motto',
        'vision',
        'mission',
        'program_kerja',
        'chairman_experience',
        'vice_experience',
    ];

    protected function casts(): array
    {
        return [
            'mission' => 'array',
            'program_kerja' => 'array',
            'chairman_experience' => 'array',
            'vice_experience' => 'array',
        ];
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
