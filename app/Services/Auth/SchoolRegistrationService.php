<?php

namespace App\Services\Auth;

use App\Contracts\Repositories\SchoolAdminRepositoryInterface;
use App\Contracts\Repositories\SchoolRepositoryInterface;
use App\Contracts\Services\SchoolRegistrationServiceInterface;
use App\Models\AcademicSession;
use App\Models\Admin;
use App\Models\Branch;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchoolRegistrationService implements SchoolRegistrationServiceInterface
{
    public function __construct(
        private readonly SchoolRepositoryInterface $schools,
        private readonly SchoolAdminRepositoryInterface $admins,
    ) {
    }

    public function register(array $data): Admin
    {
        $email = strtolower(trim($data['email']));

        if ($this->admins->findByEmail($email, ['id'])) {
            throw ValidationException::withMessages([
                'email' => [__('validation.unique', ['attribute' => 'email'])],
            ]);
        }

        $plan = isset($data['plan_id'])
            ? Plan::query()->find($data['plan_id'])
            : Plan::query()->where('is_recommended', true)->first() ?? Plan::query()->orderBy('price_afn')->first();

        if (! $plan) {
            throw ValidationException::withMessages([
                'email' => ['No subscription plan is configured. Please run database seeders.'],
            ]);
        }

        $country = $data['country'] ?? 'AF';
        $currency = \App\Support\Currency::forCountry($country, $data['currency'] ?? null);
        $ownerName = trim($data['name']);

        return DB::transaction(function () use ($data, $email, $plan, $country, $currency, $ownerName) {
            $school = $this->schools->createSchool([
                'name' => $ownerName.' School',
                'email' => $email,
                'country' => $country,
                'currency' => $currency,
            ]);

            /** @var Admin $admin */
            $admin = $this->admins->create([
                'school_id' => $school->id,
                'name' => $ownerName,
                'email' => $email,
                'password' => $data['password'],
                'country' => $country,
                'currency' => $currency,
                'role' => 'super_admin',
            ]);

            Branch::query()->create([
                'school_id' => $school->id,
                'name' => 'Main Campus',
                'city' => $country === 'PK' ? 'Lahore' : 'Kabul',
                'principal_name' => $ownerName,
                'status' => 'active',
            ]);

            $year = (int) now()->year;
            AcademicSession::query()->create([
                'school_id' => $school->id,
                'title' => $year.'-'.($year + 1),
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->addYear()->startOfYear()->subDay()->toDateString(),
                'is_active' => true,
            ]);

            // Payment gateway not integrated yet — activate subscription with zero paid amount.
            Subscription::query()->create([
                'school_id' => $school->id,
                'plan_id' => $plan->id,
                'starts_at' => now()->toDateString(),
                'expires_at' => now()->addDays((int) $plan->duration_days)->toDateString(),
                'status' => 'active',
                'amount_paid' => 0,
                'currency' => $currency,
            ]);

            return $admin->fresh(['school']);
        });
    }
}
