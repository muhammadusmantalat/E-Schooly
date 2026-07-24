<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    protected $fillable = [
        'school_id',
        'branch_id',
        'family_id',
        'school_class_id',
        'section_id',
        'name',
        'roll_no',
        'class',
        'section',
        'date_of_birth',
        'religion',
        'gender',
        'fee_starts_from',
        'cnic',
        'guardian_name',
        'previous_school',
        'previous_class',
        'previous_result',
        'reference',
        'note',
        'discount_type',
        'photo',
        'admission_fee',
        'fund',
        'security',
        'pending_dues',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'fee_starts_from' => 'date',
            'admission_fee' => 'decimal:2',
            'fund' => 'decimal:2',
            'security' => 'decimal:2',
            'pending_dues' => 'decimal:2',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function sectionModel(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function feeCharges(): HasMany
    {
        return $this->hasMany(FeeCharge::class);
    }

    public function examResults(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function transportAllocations(): HasMany
    {
        return $this->hasMany(TransportAllocation::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    public function getCodeAttribute(): string
    {
        return 'S'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getDiscountLabelAttribute(): string
    {
        if (! $this->discount_type || $this->discount_type === 'none') {
            return '0%';
        }

        return ucfirst(str_replace('_', ' ', $this->discount_type));
    }
}
