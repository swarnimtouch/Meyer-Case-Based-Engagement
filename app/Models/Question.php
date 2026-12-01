<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'case_number',
        'question_title',
        'question_text',
        'answer_type',
        'options',
        'correct_answer',
        'correct_answer_description',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'case_number' => 'integer',
            'options' => 'array',
            'correct_answer' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function responses(): HasMany
    {
        return $this->hasMany(DoctorResponse::class);
    }
}
