<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Services\School\SchoolOptionsService;
use App\Support\Currency;
use App\Support\SchoolContext;

abstract class SchoolController extends Controller
{
    protected function schoolView(string $view, array $data = [])
    {
        $admin = auth('school')->user();
        $school = $admin?->school;

        $schoolCurrency = Currency::resolve(
            $school?->currency ?? $admin?->currency,
            $school?->country ?? $admin?->country
        );

        if ($school && $school->currency !== $schoolCurrency) {
            $school->forceFill(['currency' => $schoolCurrency])->saveQuietly();
        }
        if ($admin && $admin->currency !== $schoolCurrency) {
            $admin->forceFill(['currency' => $schoolCurrency])->saveQuietly();
        }

        $options = [];
        $schoolId = $school?->id ?? SchoolContext::schoolId();
        if ($schoolId) {
            $options = app(SchoolOptionsService::class)->forSchool((int) $schoolId);
        }

        // Explicit page data wins over shared options
        return view("web.school.{$view}", array_merge([
            'pageTitle' => '',
            'breadcrumb' => [],
            'schoolCurrency' => $schoolCurrency,
            'adminSchool' => $school,
        ], $options, $data));
    }
}
