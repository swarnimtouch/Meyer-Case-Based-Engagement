<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'degree',
        'mobile_number',
        'email',
        'city',
        'state',
        'selected_case',
        'is_active',
        'last_login_at',
    ];

    protected function casts(): array
    {
        return [
            'selected_case' => 'integer',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function responses(): HasMany
    {
        return $this->hasMany(DoctorResponse::class);
    }

    public function caseLabel(): string
    {
        $cases = $this->responses
            ->map(fn (DoctorResponse $response) => $response->case_number ?? $response->question?->case_number)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($cases->isEmpty() && $this->selected_case) {
            $cases = collect([$this->selected_case]);
        }

        if ($cases->isEmpty()) {
            return 'Not selected';
        }

        return $cases->map(fn (int $case) => "Case {$case}")->implode(', ');
    }
}
