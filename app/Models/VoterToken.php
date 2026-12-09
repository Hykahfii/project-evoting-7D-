<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoterToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'token',
        'student_name',
        'kelas',
        'is_used',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'is_used' => 'boolean',
            'used_at' => 'datetime',
        ];
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function vote()
    {
        return $this->hasOne(Vote::class);
    }
}
