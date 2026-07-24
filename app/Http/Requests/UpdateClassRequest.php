<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('school')->check();
    }

    public function rules(): array
    {
        $schoolId = auth('school')->user()->school_id;
        $classId = $this->route('class')?->id ?? $this->route('class');
        $sessionId = $this->input('academic_session_id');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('school_classes', 'name')
                    ->ignore($classId)
                    ->where('school_id', $schoolId)
                    ->where(fn ($q) => $sessionId
                        ? $q->where('academic_session_id', $sessionId)
                        : $q->whereNull('academic_session_id')),
            ],
            'monthly_fee' => ['nullable', 'numeric', 'min:0'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['required', 'string', 'max:50'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'academic_session_id' => ['nullable', 'exists:academic_sessions,id'],
            'status' => ['nullable', 'in:active,inactive'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('school.classes.class_name'),
            'monthly_fee' => __('school.classes.class_fee'),
            'sections.*' => __('school.classes.section_name'),
        ];
    }
}
