<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    // user_id is NOT fillable: the owner is always set by the controller.
    protected $fillable = [
        'name',
        'description',
        'duration',
        'fee',
        'difficulty',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'fee'       => 'decimal:2',
        ];
    }

    /**
     * The user who owns this course.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
