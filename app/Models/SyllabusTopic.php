<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SyllabusTopic extends Model
{
    protected $fillable = [
        'syllabus_unit_id',
        'title',
        'sort_order',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(SyllabusUnit::class, 'syllabus_unit_id');
    }
}
