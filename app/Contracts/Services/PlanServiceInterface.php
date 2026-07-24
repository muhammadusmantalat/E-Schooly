<?php

namespace App\Contracts\Services;

use App\Models\Plan;
use Illuminate\Support\Collection;

interface PlanServiceInterface
{
    public function all(): Collection;

    public function create(array $data): Plan;

    public function update(Plan $plan, array $data): Plan;

    public function delete(Plan $plan): void;
}
