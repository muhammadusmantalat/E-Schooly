<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class School extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'whatsapp',
        'address',
        'logo',
        'subdomain',
        'country',
        'currency',
        'status',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings ?? [], $key, $default);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function academicSessions(): HasMany
    {
        return $this->hasMany(AcademicSession::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function activeSession(): HasOne
    {
        return $this->hasOne(AcademicSession::class)->where('is_active', true);
    }

    /**
     * Currency for panel display (from school record, else derived from country).
     */
    public function displayCurrency(): string
    {
        return \App\Support\Currency::resolve($this->currency, $this->country);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class);
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function feeCharges(): HasMany
    {
        return $this->hasMany(FeeCharge::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function timetableEntries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }

    public function chatThreads(): HasMany
    {
        return $this->hasMany(ChatThread::class);
    }

    public function syllabusUnits(): HasMany
    {
        return $this->hasMany(SyllabusUnit::class);
    }

    public function onlineClasses(): HasMany
    {
        return $this->hasMany(OnlineClass::class);
    }

    public function digitalLibraryCategories(): HasMany
    {
        return $this->hasMany(DigitalLibraryCategory::class);
    }

    public function transportVehicles(): HasMany
    {
        return $this->hasMany(TransportVehicle::class);
    }
}
