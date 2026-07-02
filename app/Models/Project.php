<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'project_type',
        'status',
        'owner_id',
        'deadline',
        'budget_plan',
        'actual_cost',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'budget_plan' => 'decimal:2',
            'actual_cost' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
