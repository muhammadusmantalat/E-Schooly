<?php

namespace App\Services\School;

use App\Models\Family;
use App\Repositories\FamilyRepository;
use App\Support\SchoolContext;

class FamilyService
{
    public function __construct(protected FamilyRepository $families)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $families = $this->families->listForSchool($schoolId, $search);

        return [
            'families' => $families,
        ];
    }

    public function store(int $schoolId, array $data): Family
    {
        $admin = SchoolContext::admin();

        $family = $this->families->create([
            'school_id' => $schoolId,
            'branch_id' => $admin?->branch_id,
            'guardian_name' => $data['guardian_name'],
            'email' => $data['email'] ?? null,
            'cnic' => $data['cnic'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => 'active',
        ]);

        $family->update([
            'family_code' => 'FAM-'.str_pad((string) $family->id, 4, '0', STR_PAD_LEFT),
        ]);

        return $family->fresh();
    }

    public function update(Family $family, array $data): Family
    {
        $this->families->update($family, [
            'guardian_name' => $data['guardian_name'] ?? $family->guardian_name,
            'email' => $data['email'] ?? $family->email,
            'cnic' => $data['cnic'] ?? $family->cnic,
            'phone' => $data['phone'] ?? $family->phone,
            'address' => $data['address'] ?? $family->address,
            'status' => $data['status'] ?? $family->status,
        ]);

        return $family->fresh(['students']);
    }

    public function delete(Family $family): void
    {
        abort_if($family->students()->exists(), 422, 'Cannot delete family with students.');
        $this->families->delete($family);
    }
}
