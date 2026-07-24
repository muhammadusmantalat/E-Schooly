<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Teacher extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'father_name',
        'email',
        'password',
        'employee_id',
        'department',
        'role_title',
        'staff_type',
        'status',
        'phone',
        'cnic',
        'whatsapp',
        'subject',
        'pay',
        'hire_date',
        'address',
        'note',
        'photo',
        'class_teacher',
        'subjects_taught',
        'blood_group',
        'date_of_birth',
        'emergency_contact',
        'school_id',
        'branch_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'initial',
        'role',
        'father',
        'subjects',
        'photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'hire_date' => 'date',
            'pay' => 'decimal:2',
        ];
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name ?? 'S', 0, 1));
    }

    public function getRoleAttribute(): string
    {
        return $this->staff_type ?? 'teacher';
    }

    public function getFatherAttribute(): string
    {
        return $this->father_name ?: '—';
    }

    public function getSubjectsAttribute(): string
    {
        return $this->subjects_taught ?: ($this->subject ?: '—');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return Storage::disk('public')->url($this->photo);
    }

    public function balance(): float
    {
        $payments = (float) $this->transactions()->whereIn('type', ['payment', 'salary', 'loan'])->sum('amount');
        $withdrawals = (float) $this->transactions()->where('type', 'withdrawal')->sum('amount');

        return $payments - $withdrawals;
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TeacherTransaction::class);
    }

    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(ClassSubjectAssignment::class);
    }

    public function sectionsAsClassTeacher(): HasMany
    {
        return $this->hasMany(Section::class, 'class_teacher_id');
    }

    public function timetableEntries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }

    public function lessonPlans(): HasMany
    {
        return $this->hasMany(LessonPlan::class);
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function examQuestions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class, 'created_by');
    }

    public function questionBanks(): HasMany
    {
        return $this->hasMany(QuestionBank::class, 'created_by');
    }

    public function attendancesMarked(): HasMany
    {
        return $this->hasMany(Attendance::class, 'marked_by');
    }

    public function teacherAttendances(): HasMany
    {
        return $this->hasMany(TeacherAttendance::class);
    }

    public function studentDiaries(): HasMany
    {
        return $this->hasMany(StudentDiary::class);
    }

    public function onlineClasses(): HasMany
    {
        return $this->hasMany(OnlineClass::class);
    }

    public function digitalLibraryResources(): HasMany
    {
        return $this->hasMany(DigitalLibraryResource::class, 'uploaded_by');
    }
}
