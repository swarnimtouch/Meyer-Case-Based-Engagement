<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorResponse extends Model
{
    protected $fillable = [
        'doctor_id',
        'question_id',
        'case_number',
        'answer',
        'is_correct',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'case_number' => 'integer',
            'answer' => 'array',
            'is_correct' => 'boolean',
            'answered_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
