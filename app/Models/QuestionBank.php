<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionBank extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'subject_id',
        'school_class_id',
        'created_by',
        'title',
        'description',
        'status',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'created_by');
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(ExamQuestion::class, 'question_bank_question');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }
}
