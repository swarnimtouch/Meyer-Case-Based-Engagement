<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseStudy extends Model
{
    protected $fillable = [
        'case_number',
        'title',
        'clinical_focus',
        'slides',
        'participant_instructions',
        'participant_disclaimer',
        'moderator_brief',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'case_number' => 'integer',
            'slides' => 'array',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'case_number', 'case_number');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(DoctorResponse::class, 'case_number', 'case_number');
    }
}
