<?php

namespace App\Services\Admin;

use App\Contracts\Services\PlanServiceInterface;
use App\Models\Plan;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlanService implements PlanServiceInterface
{
    public function all(): Collection
    {
        return Plan::query()->orderBy('price_afn')->get();
    }

    public function create(array $data): Plan
    {
        $slug = $data['slug'] ?? Str::slug($data['name']);

        if (Plan::query()->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages([
                'slug' => [__('validation.unique', ['attribute' => 'slug'])],
            ]);
        }

        if (! empty($data['is_recommended'])) {
            Plan::query()->update(['is_recommended' => false]);
        }

        return Plan::query()->create([
            'name' => $data['name'],
            'slug' => $slug,
            'duration_days' => (int) $data['duration_days'],
            'price_afn' => $data['price_afn'],
            'price_pkr' => $data['price_pkr'],
            'max_students' => $data['max_students'] ?: null,
            'max_branches' => $data['max_branches'] ?: null,
            'has_ai_assistant' => (bool) ($data['has_ai_assistant'] ?? false),
            'has_advanced_analytics' => (bool) ($data['has_advanced_analytics'] ?? false),
            'is_recommended' => (bool) ($data['is_recommended'] ?? false),
            'description' => $data['description'] ?? null,
        ]);
    }

    public function update(Plan $plan, array $data): Plan
    {
        $slug = $data['slug'] ?? Str::slug($data['name']);

        $exists = Plan::query()
            ->where('slug', $slug)
            ->where('id', '!=', $plan->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'slug' => [__('validation.unique', ['attribute' => 'slug'])],
            ]);
        }

        if (! empty($data['is_recommended'])) {
            Plan::query()->where('id', '!=', $plan->id)->update(['is_recommended' => false]);
        }

        $plan->update([
            'name' => $data['name'],
            'slug' => $slug,
            'duration_days' => (int) $data['duration_days'],
            'price_afn' => $data['price_afn'],
            'price_pkr' => $data['price_pkr'],
            'max_students' => $data['max_students'] !== '' && $data['max_students'] !== null
                ? (int) $data['max_students']
                : null,
            'max_branches' => $data['max_branches'] !== '' && $data['max_branches'] !== null
                ? (int) $data['max_branches']
                : null,
            'has_ai_assistant' => (bool) ($data['has_ai_assistant'] ?? false),
            'has_advanced_analytics' => (bool) ($data['has_advanced_analytics'] ?? false),
            'is_recommended' => (bool) ($data['is_recommended'] ?? false),
            'description' => $data['description'] ?? null,
        ]);

        return $plan->fresh();
    }

    public function delete(Plan $plan): void
    {
        if ($plan->subscriptions()->exists()) {
            throw ValidationException::withMessages([
                'plan' => ['This plan has active subscriptions and cannot be deleted.'],
            ]);
        }

        $plan->delete();
    }
}
