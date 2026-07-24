<?php

namespace App\Services\School;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\Teacher;
use App\Repositories\StaffRepository;
use App\Support\SchoolContext;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StaffService
{
    public function __construct(protected StaffRepository $staff)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $staff = $this->staff->listForSchool($schoolId, $search);

        return [
            'staff' => $staff,
            'stats' => $this->staff->statsForSchool($schoolId),
        ];
    }

    public function persist(StoreStaffRequest|UpdateStaffRequest $request, ?Teacher $teacher = null): Teacher
    {
        $admin = SchoolContext::admin();
        abort_unless($admin, 403);

        $isNew = ! $teacher;

        $payload = [
            'name' => $request->input('name'),
            'father_name' => $request->input('father_name'),
            'phone' => $request->input('phone'),
            'cnic' => $request->input('cnic'),
            'whatsapp' => $request->input('whatsapp'),
            'subject' => $request->input('subject'),
            'pay' => $request->input('pay'),
            'staff_type' => $request->input('role', 'teacher'),
            'role_title' => ucfirst($request->input('role', 'teacher')),
            'status' => $request->input('status', 'active'),
            'hire_date' => $request->input('hire_date'),
            'address' => $request->input('address'),
            'note' => $request->input('note'),
            'class_teacher' => $request->input('class_teacher'),
            'subjects_taught' => $request->input('subjects_taught'),
            'school_id' => $admin->school_id,
            'branch_id' => $request->input('branch_id') ?: $admin->branch_id,
        ];

        $email = trim((string) $request->input('email'));
        if ($email !== '') {
            $payload['email'] = $email;
        } elseif ($isNew) {
            $payload['email'] = 'staff.'.Str::lower(Str::random(10)).'@eschool.local';
        }

        if ($isNew) {
            $payload['password'] = Str::random(12);
            $payload['employee_id'] = 'STF-'.strtoupper(Str::random(6));
        }

        if ($request->hasFile('photo')) {
            if ($teacher?->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }
            $payload['photo'] = $request->file('photo')->store('staff/photos', 'public');
        }

        if ($teacher) {
            $teacher->update($payload);

            return $teacher->fresh();
        }

        return Teacher::create($payload);
    }

    public function delete(Teacher $teacher): void
    {
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }

        $teacher->delete();
    }
}
