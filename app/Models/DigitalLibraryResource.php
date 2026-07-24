<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DigitalLibraryResource extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'digital_library_category_id',
        'uploaded_by',
        'title',
        'description',
        'school_class_id',
        'subject_id',
        'file_path',
        'access_type',
        'downloads',
        'views',
        'allow_download',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'allow_download' => 'boolean',
            'downloads' => 'integer',
            'views' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DigitalLibraryCategory::class, 'digital_library_category_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'uploaded_by');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::disk('public')->url($this->file_path) : null;
    }
}
