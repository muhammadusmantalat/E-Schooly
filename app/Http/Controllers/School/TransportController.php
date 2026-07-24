<?php

namespace App\Http\Controllers\School;

use App\Services\School\SchoolTransportService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransportController extends SchoolController
{
    public function __construct(protected SchoolTransportService $transportService)
    {
    }

    // ── Vehicles ──

    public function vehiclesIndex(Request $request)
    {
        $data = $this->transportService->vehiclesIndex(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('transport.vehicles.index', array_merge([
            'pageTitle' => __('school.transport.vehicles.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.vehicles.title')),
        ], $data));
    }

    public function vehiclesCreate()
    {
        return $this->schoolView('transport.vehicles.create', [
            'pageTitle' => __('school.transport.vehicles.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.vehicles.title'), route('school.transport.vehicles.index'), __('school.transport.vehicles.add_title')),
        ]);
    }

    public function vehiclesStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:50'],
            'name' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $this->transportService->storeVehicle(SchoolContext::requireSchoolId(), $data);

        return redirect()->route('school.transport.vehicles.index')
            ->with('success', __('school.transport.saved'));
    }

    public function vehiclesDestroy(int $vehicle): RedirectResponse
    {
        $model = $this->transportService->findVehicle(SchoolContext::requireSchoolId(), $vehicle);
        $this->transportService->deleteVehicle($model);

        return redirect()->route('school.transport.vehicles.index')
            ->with('success', __('school.transport.deleted'));
    }

    // ── Drivers ──

    public function driversIndex(Request $request)
    {
        $data = $this->transportService->driversIndex(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('transport.drivers.index', array_merge([
            'pageTitle' => __('school.transport.drivers.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.drivers.title')),
        ], $data));
    }

    public function driversCreate()
    {
        $schoolId = SchoolContext::requireSchoolId();
        $vehicles = $this->transportService->vehiclesIndex($schoolId)['vehicles'];

        return $this->schoolView('transport.drivers.create', [
            'pageTitle' => __('school.transport.drivers.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.drivers.title'), route('school.transport.drivers.index'), __('school.transport.drivers.add_title')),
            'vehicleOptions' => $vehicles,
        ]);
    }

    public function driversStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'transport_vehicle_id' => ['nullable', 'integer', 'exists:transport_vehicles,id'],
            'driver_type' => ['nullable', 'string', 'max:50'],
        ]);

        $this->transportService->storeDriver(SchoolContext::requireSchoolId(), $data);

        return redirect()->route('school.transport.drivers.index')
            ->with('success', __('school.transport.saved'));
    }

    public function driversDestroy(int $driver): RedirectResponse
    {
        $model = $this->transportService->findDriver(SchoolContext::requireSchoolId(), $driver);
        $this->transportService->deleteDriver($model);

        return redirect()->route('school.transport.drivers.index')
            ->with('success', __('school.transport.deleted'));
    }

    // ── Routes ──

    public function routesIndex(Request $request)
    {
        $data = $this->transportService->routesIndex(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('transport.routes.index', array_merge([
            'pageTitle' => __('school.transport.routes.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.routes.title')),
        ], $data));
    }

    public function routesCreate()
    {
        $data = $this->transportService->routesCreateData(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.routes.create', array_merge([
            'pageTitle' => __('school.transport.routes.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.routes.title'), route('school.transport.routes.index'), __('school.transport.routes.add_title')),
        ], $data));
    }

    public function routesStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'transport_vehicle_id' => ['nullable', 'integer', 'exists:transport_vehicles,id'],
            'transport_driver_id' => ['nullable', 'integer', 'exists:transport_drivers,id'],
            'departure_time' => ['nullable', 'date_format:H:i'],
            'return_time' => ['nullable', 'date_format:H:i'],
            'monthly_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->transportService->storeRoute(SchoolContext::requireSchoolId(), $data);

        return redirect()->route('school.transport.routes.index')
            ->with('success', __('school.transport.saved'));
    }

    public function routesDestroy(int $route): RedirectResponse
    {
        $model = $this->transportService->findRoute(SchoolContext::requireSchoolId(), $route);
        $this->transportService->deleteRoute($model);

        return redirect()->route('school.transport.routes.index')
            ->with('success', __('school.transport.deleted'));
    }

    // ── Destinations ──

    public function destinationsIndex()
    {
        $data = $this->transportService->destinationsIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.destinations.index', array_merge([
            'pageTitle' => __('school.transport.destinations.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.destinations.title')),
        ], $data));
    }

    public function destinationsCreate()
    {
        $data = $this->transportService->destinationsCreateData(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.destinations.create', array_merge([
            'pageTitle' => __('school.transport.destinations.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.destinations.title'), route('school.transport.destinations.index'), __('school.transport.destinations.add_title')),
        ], $data));
    }

    public function destinationsStore(Request $request): RedirectResponse
    {
        $request->validate([
            'transport_route_id' => ['required', 'integer', 'exists:transport_routes,id'],
            'points' => ['required', 'array', 'min:1'],
            'points.*.name' => ['required', 'string', 'max:255'],
            'points.*.pickup_time' => ['nullable', 'date_format:H:i'],
            'points.*.drop_time' => ['nullable', 'date_format:H:i'],
            'points.*.fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $count = $this->transportService->storeDestinations(
            SchoolContext::requireSchoolId(),
            $request->only(['transport_route_id', 'points'])
        );

        return redirect()->route('school.transport.destinations.index')
            ->with('success', __('school.transport.destinations_saved', ['count' => $count]));
    }

    public function destinationsDestroy(int $destination): RedirectResponse
    {
        $this->transportService->deleteDestination(SchoolContext::requireSchoolId(), $destination);

        return redirect()->route('school.transport.destinations.index')
            ->with('success', __('school.transport.deleted'));
    }

    // ── Allocations ──

    public function allocationsIndex()
    {
        $data = $this->transportService->allocationsIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.allocations.index', array_merge([
            'pageTitle' => __('school.transport.allocations.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.allocations.title')),
        ], $data));
    }

    public function allocationsCreate()
    {
        $data = $this->transportService->allocationsCreateData(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.allocations.create', array_merge([
            'pageTitle' => __('school.transport.allocations.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.allocations.title'), route('school.transport.allocations.index'), __('school.transport.allocations.add_title')),
        ], $data));
    }

    public function allocationsStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'transport_route_id' => ['required', 'integer', 'exists:transport_routes,id'],
            'transport_destination_id' => ['nullable', 'integer', 'exists:transport_destinations,id'],
        ]);

        $this->transportService->storeAllocation(SchoolContext::requireSchoolId(), $data);

        return redirect()->route('school.transport.allocations.index')
            ->with('success', __('school.transport.saved'));
    }

    public function allocationsDestroy(int $allocation): RedirectResponse
    {
        $model = $this->transportService->findAllocation(SchoolContext::requireSchoolId(), $allocation);
        $this->transportService->deleteAllocation($model);

        return redirect()->route('school.transport.allocations.index')
            ->with('success', __('school.transport.deleted'));
    }

    // ── Settings & Tracking ──

    public function settingsIndex()
    {
        $data = $this->transportService->settingsIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.settings.index', array_merge([
            'pageTitle' => __('school.transport.settings.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.settings.title')),
        ], $data));
    }

    public function settingsCreate()
    {
        return $this->schoolView('transport.settings.create', [
            'pageTitle' => __('school.transport.settings.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.settings.title'), route('school.transport.settings.index'), __('school.transport.settings.add_title')),
        ]);
    }

    public function trackingIndex()
    {
        $data = $this->transportService->trackingIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('transport.tracking.index', array_merge([
            'pageTitle' => __('school.transport.tracking.title'),
            'breadcrumb' => $this->breadcrumb(__('school.transport.tracking.title')),
        ], $data));
    }

    private function breadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
            ['label' => __('school.transport.menu_title')],
        ];

        if ($current) {
            $items[] = ['label' => $section, 'url' => $sectionUrl];
            $items[] = ['label' => $current];
        } else {
            $items[] = ['label' => $section];
        }

        return $items;
    }
}
