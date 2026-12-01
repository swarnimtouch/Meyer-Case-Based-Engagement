<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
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
