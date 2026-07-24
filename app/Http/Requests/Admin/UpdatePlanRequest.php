<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $planId = $this->route('plan')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('plans', 'slug')->ignore($planId)],
            'duration_days' => ['required', 'integer', 'min:1'],
            'price_afn' => ['required', 'numeric', 'min:0'],
            'price_pkr' => ['required', 'numeric', 'min:0'],
            'max_students' => ['nullable', 'integer', 'min:1'],
            'max_branches' => ['nullable', 'integer', 'min:1'],
            'has_ai_assistant' => ['sometimes', 'boolean'],
            'has_advanced_analytics' => ['sometimes', 'boolean'],
            'is_recommended' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'has_ai_assistant' => $this->boolean('has_ai_assistant'),
            'has_advanced_analytics' => $this->boolean('has_advanced_analytics'),
            'is_recommended' => $this->boolean('is_recommended'),
        ]);
    }
}
