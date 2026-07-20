<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $schoolId = auth('admin')->user()->school_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'roll_no' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'roll_no')->where('school_id', $schoolId),
            ],
            'class' => ['required', 'string', 'max:50'],
            'section' => ['nullable', 'string', 'max:50'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'religion' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female'],
            'fee_starts_from' => ['required', 'date'],
            'cnic' => ['nullable', 'string', 'max:20'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'previous_class' => ['nullable', 'string', 'max:100'],
            'previous_result' => ['nullable', 'string', 'max:100'],
            'reference' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
            'discount_type' => ['nullable', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
            'admission_fee' => ['nullable', 'numeric', 'min:0'],
            'fund' => ['nullable', 'numeric', 'min:0'],
            'security' => ['nullable', 'numeric', 'min:0'],
            'pending_dues' => ['nullable', 'numeric', 'min:0'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'documents' => ['nullable', 'array'],
            'documents.*.name' => ['required_with:documents.*.file', 'nullable', 'string', 'max:255'],
            'documents.*.file' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpeg,jpg,png,doc,docx'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('admin.students.name'),
            'roll_no' => __('admin.students.roll_no'),
            'class' => __('admin.table.class'),
            'date_of_birth' => __('admin.students.dob'),
            'religion' => __('admin.students.religion'),
            'gender' => __('admin.students.gender'),
            'fee_starts_from' => __('admin.students.fee_starts_from'),
            'cnic' => __('admin.students.cnic'),
            'guardian_name' => __('admin.students.guardian'),
            'photo' => __('admin.students.photo'),
        ];
    }
}
