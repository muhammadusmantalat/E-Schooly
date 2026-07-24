<?php

namespace App\Services\Admin;

use App\Contracts\Repositories\SchoolAdminRepositoryInterface;
use App\Contracts\Repositories\SchoolRepositoryInterface;
use App\Contracts\Services\PlatformSchoolServiceInterface;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\Plan;
use App\Models\School;
use App\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlatformSchoolService implements PlatformSchoolServiceInterface
{
    public function __construct(
        private readonly SchoolRepositoryInterface $schools,
        private readonly SchoolAdminRepositoryInterface $admins,
    ) {
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = School::query()
            ->with(['subscription.plan', 'branches'])
            ->withCount(['branches', 'admins', 'students', 'teachers']);

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function create(array $data): School
    {
        $email = strtolower(trim($data['email'] ?? ''));

        if ($email !== '' && $this->schools->findByEmail($email)) {
            throw ValidationException::withMessages([
                'email' => [__('validation.unique', ['attribute' => 'email'])],
            ]);
        }

        $ownerEmail = strtolower(trim($data['owner_email'] ?? $email));
        if ($ownerEmail === '') {
            throw ValidationException::withMessages([
                'owner_email' => ['Owner email is required.'],
            ]);
        }

        if ($this->admins->findByEmail($ownerEmail, ['id'])) {
            throw ValidationException::withMessages([
                'owner_email' => [__('validation.unique', ['attribute' => 'email'])],
            ]);
        }

        $plan = isset($data['plan_id'])
            ? Plan::query()->find($data['plan_id'])
            : Plan::query()->where('is_recommended', true)->first()
                ?? Plan::query()->orderBy('price_afn')->first();

        return DB::transaction(function () use ($data, $email, $ownerEmail, $plan) {
            $school = $this->schools->createSchool([
                'name' => $data['name'],
                'email' => $email ?: null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'country' => $data['country'] ?? 'AF',
                'currency' => $data['currency'] ?? (($data['country'] ?? 'AF') === 'PK' ? 'PKR' : 'AFN'),
            ]);

            $this->admins->create([
                'school_id' => $school->id,
                'name' => $data['owner_name'] ?? $data['name'],
                'email' => $ownerEmail,
                'password' => $data['owner_password'],
                'country' => $school->country,
                'currency' => $school->currency,
                'role' => 'super_admin',
            ]);

            Branch::query()->create([
                'school_id' => $school->id,
                'name' => $data['branch_name'] ?? 'Main Campus',
                'city' => $data['branch_city'] ?? ($school->country === 'PK' ? 'Lahore' : 'Kabul'),
                'principal_name' => $data['owner_name'] ?? $data['name'],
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

            if ($plan) {
                Subscription::query()->create([
                    'school_id' => $school->id,
                    'plan_id' => $plan->id,
                    'starts_at' => now()->toDateString(),
                    'expires_at' => now()->addDays((int) $plan->duration_days)->toDateString(),
                    'status' => 'active',
                    'amount_paid' => 0,
                    'currency' => $school->currency,
                ]);
            }

            return $school->fresh(['subscription.plan', 'branches', 'admins']);
        });
    }

    public function update(School $school, array $data): School
    {
        $email = strtolower(trim($data['email'] ?? ''));

        if ($email !== '') {
            $existing = $this->schools->findByEmail($email);
            if ($existing && $existing->id !== $school->id) {
                throw ValidationException::withMessages([
                    'email' => [__('validation.unique', ['attribute' => 'email'])],
                ]);
            }
        }

        return DB::transaction(function () use ($school, $data, $email) {
            $this->schools->update($school, [
                'name' => $data['name'],
                'email' => $email ?: null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'country' => $data['country'] ?? $school->country,
                'currency' => $data['currency'] ?? $school->currency,
            ]);

            if (! empty($data['plan_id'])) {
                $plan = Plan::query()->findOrFail($data['plan_id']);
                $subscription = $school->subscription;

                if ($subscription) {
                    $subscription->update([
                        'plan_id' => $plan->id,
                        'expires_at' => now()->addDays((int) $plan->duration_days)->toDateString(),
                        'status' => $data['subscription_status'] ?? $subscription->status,
                        'currency' => $school->fresh()->currency,
                    ]);
                } else {
                    Subscription::query()->create([
                        'school_id' => $school->id,
                        'plan_id' => $plan->id,
                        'starts_at' => now()->toDateString(),
                        'expires_at' => now()->addDays((int) $plan->duration_days)->toDateString(),
                        'status' => $data['subscription_status'] ?? 'active',
                        'amount_paid' => 0,
                        'currency' => $school->fresh()->currency,
                    ]);
                }
            } elseif (! empty($data['subscription_status']) && $school->subscription) {
                $school->subscription->update([
                    'status' => $data['subscription_status'],
                ]);
            }

            return $school->fresh(['subscription.plan', 'branches', 'admins']);
        });
    }

    public function delete(School $school): void
    {
        DB::transaction(function () use ($school) {
            $this->schools->delete($school);
        });
    }
}
