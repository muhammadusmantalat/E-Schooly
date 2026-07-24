<?php

namespace App\Services\School;

use App\Models\Student;
use App\Models\TransportAllocation;
use App\Models\TransportDestination;
use App\Models\TransportDriver;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use App\Repositories\TransportAllocationRepository;
use App\Repositories\TransportDriverRepository;
use App\Repositories\TransportRouteRepository;
use App\Repositories\TransportVehicleRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SchoolTransportService
{
    public function __construct(
        protected TransportVehicleRepository $vehicles,
        protected TransportDriverRepository $drivers,
        protected TransportRouteRepository $routes,
        protected TransportAllocationRepository $allocations,
    ) {
    }

    // ── Vehicles ──

    public function vehiclesIndex(int $schoolId, ?string $search = null): array
    {
        $items = $this->vehicles->listForSchool($schoolId, $search);

        return [
            'vehicles' => $items->map(fn (TransportVehicle $v) => [
                'id' => $v->id,
                'number' => $v->plate_number ?: $v->name,
                'seats' => (int) ($v->capacity ?? 0),
                'max' => (int) (($v->capacity ?? 0) + 5),
                'type' => $v->model ?: $v->name,
                'fee_type' => ucfirst($v->status === 'active' ? 'Monthly' : 'Quarterly'),
            ])->all(),
        ];
    }

    public function findVehicle(int $schoolId, int $id): TransportVehicle
    {
        return $this->vehicles->findOrFailForSchool($schoolId, $id);
    }

    public function storeVehicle(int $schoolId, array $data): TransportVehicle
    {
        return $this->vehicles->create([
            'school_id' => $schoolId,
            'name' => $data['name'] ?? $data['plate_number'],
            'plate_number' => $data['plate_number'],
            'model' => $data['model'] ?? null,
            'capacity' => (int) $data['capacity'],
            'status' => 'active',
        ]);
    }

    public function deleteVehicle(TransportVehicle $vehicle): void
    {
        $this->vehicles->delete($vehicle);
    }

    // ── Drivers ──

    public function driversIndex(int $schoolId, ?string $search = null): array
    {
        $items = $this->drivers->listForSchool($schoolId, $search);

        return [
            'drivers' => $items->map(fn (TransportDriver $d) => [
                'id' => $d->id,
                'name' => $d->name,
                'vehicle' => $d->vehicle?->plate_number ?? $d->vehicle?->name ?? '—',
                'licence' => $d->license_number ?? '—',
                'phone' => $d->phone ?? '—',
                'type' => ucfirst($d->status ?: 'Regular'),
            ])->all(),
        ];
    }

    public function findDriver(int $schoolId, int $id): TransportDriver
    {
        return $this->drivers->findOrFailForSchool($schoolId, $id);
    }

    public function storeDriver(int $schoolId, array $data): TransportDriver
    {
        return $this->drivers->create([
            'school_id' => $schoolId,
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'license_number' => $data['license_number'] ?? null,
            'transport_vehicle_id' => ! empty($data['transport_vehicle_id']) ? (int) $data['transport_vehicle_id'] : null,
            'status' => $data['driver_type'] ?? 'active',
        ]);
    }

    public function deleteDriver(TransportDriver $driver): void
    {
        $this->drivers->delete($driver);
    }

    // ── Routes ──

    public function routesIndex(int $schoolId, ?string $search = null): array
    {
        $items = $this->routes->listForSchool($schoolId, $search);

        return [
            'routes' => $items->map(fn (TransportRoute $r) => [
                'id' => $r->id,
                'name' => $r->name,
                'vehicle' => $r->vehicle?->plate_number ?? $r->vehicle?->name ?? '—',
                'start' => $r->destinations->sortBy('sort_order')->first()?->name ?? '—',
                'stop' => 'Main Campus',
            ])->all(),
        ];
    }

    public function routesCreateData(int $schoolId): array
    {
        $vehicles = $this->vehicles->listForSchool($schoolId);

        return [
            'vehicleOptions' => $vehicles->map(fn (TransportVehicle $v) => [
                'id' => $v->id,
                'label' => $v->plate_number ?: $v->name,
            ])->all(),
            'driverOptions' => $this->drivers->listForSchool($schoolId)->map(fn (TransportDriver $d) => [
                'id' => $d->id,
                'label' => $d->name,
            ])->all(),
        ];
    }

    public function storeRoute(int $schoolId, array $data): TransportRoute
    {
        return $this->routes->create([
            'school_id' => $schoolId,
            'name' => $data['name'],
            'transport_vehicle_id' => ! empty($data['transport_vehicle_id']) ? (int) $data['transport_vehicle_id'] : null,
            'transport_driver_id' => ! empty($data['transport_driver_id']) ? (int) $data['transport_driver_id'] : null,
            'departure_time' => $data['departure_time'] ?? null,
            'return_time' => $data['return_time'] ?? null,
            'monthly_fee' => ! empty($data['monthly_fee']) ? (float) $data['monthly_fee'] : null,
            'status' => 'active',
        ]);
    }

    public function findRoute(int $schoolId, int $id): TransportRoute
    {
        return $this->routes->findOrFailForSchool($schoolId, $id);
    }

    public function deleteRoute(TransportRoute $route): void
    {
        $this->routes->delete($route);
    }

    // ── Destinations ──

    public function destinationsIndex(int $schoolId): array
    {
        $destinations = TransportDestination::query()
            ->whereHas('route', fn ($q) => $q->where('school_id', $schoolId))
            ->with('route:id,name')
            ->orderBy('sort_order')
            ->limit(500)
            ->get();

        return [
            'destinations' => $destinations->map(fn (TransportDestination $d) => [
                'id' => $d->id,
                'route' => $d->route?->name ?? $d->name,
                'name' => $d->name,
                'pickup' => $this->formatTime($d->pickup_time),
                'drop' => $this->formatTime($d->drop_time),
                'fee' => 'PKR '.number_format((float) ($d->fee ?? 0)),
            ])->all(),
        ];
    }

    public function destinationsCreateData(int $schoolId): array
    {
        return [
            'routeOptions' => $this->routes->listForSchool($schoolId)->map(fn (TransportRoute $r) => [
                'id' => $r->id,
                'label' => $r->name,
            ])->all(),
        ];
    }

    public function storeDestinations(int $schoolId, array $data): int
    {
        $route = $this->findRoute($schoolId, (int) $data['transport_route_id']);
        $points = $data['points'] ?? [];
        $saved = 0;

        foreach ($points as $i => $point) {
            if (empty($point['name'])) {
                continue;
            }

            TransportDestination::query()->create([
                'transport_route_id' => $route->id,
                'name' => $point['name'],
                'pickup_time' => $point['pickup_time'] ?? null,
                'drop_time' => $point['drop_time'] ?? null,
                'fee' => ! empty($point['fee']) ? (float) $point['fee'] : 0,
                'sort_order' => $i + 1,
            ]);

            $saved++;
        }

        return $saved;
    }

    public function deleteDestination(int $schoolId, int $id): void
    {
        $dest = TransportDestination::query()
            ->whereHas('route', fn ($q) => $q->where('school_id', $schoolId))
            ->whereKey($id)
            ->firstOrFail();

        $dest->delete();
    }

    // ── Allocations ──

    public function allocationsIndex(int $schoolId): array
    {
        $items = $this->allocations->listForSchool($schoolId);

        return [
            'allocations' => $items->map(fn (TransportAllocation $a) => [
                'id' => $a->id,
                'vehicle' => $a->route?->vehicle?->plate_number ?? $a->route?->vehicle?->name ?? '—',
                'route' => $a->route?->name ?? '—',
                'point' => ($a->destination?->name ?? '—').' - Main Campus',
                'student' => $a->student?->name ?? '—',
                'students' => 1,
            ])->all(),
        ];
    }

    public function allocationsCreateData(int $schoolId): array
    {
        $routes = $this->routes->listForSchool($schoolId);

        return [
            'routeOptions' => $routes->map(fn (TransportRoute $r) => [
                'id' => $r->id,
                'label' => $r->name,
            ])->all(),
            'destinationOptions' => TransportDestination::query()
                ->whereIn('transport_route_id', $routes->pluck('id'))
                ->orderBy('name')
                ->get(['id', 'name', 'transport_route_id'])
                ->map(fn ($d) => ['id' => $d->id, 'label' => $d->name, 'route_id' => $d->transport_route_id])
                ->all(),
            'studentOptions' => Student::query()
                ->where('school_id', $schoolId)
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn ($s) => ['id' => $s->id, 'label' => $s->name])
                ->all(),
        ];
    }

    public function storeAllocation(int $schoolId, array $data): TransportAllocation
    {
        return $this->allocations->create([
            'school_id' => $schoolId,
            'student_id' => (int) $data['student_id'],
            'transport_route_id' => (int) $data['transport_route_id'],
            'transport_destination_id' => ! empty($data['transport_destination_id']) ? (int) $data['transport_destination_id'] : null,
            'starts_on' => $data['starts_on'] ?? now()->toDateString(),
            'ends_on' => $data['ends_on'] ?? null,
            'status' => 'active',
        ]);
    }

    public function findAllocation(int $schoolId, int $id): TransportAllocation
    {
        return $this->allocations->findOrFailForSchool($schoolId, $id);
    }

    public function deleteAllocation(TransportAllocation $allocation): void
    {
        $this->allocations->delete($allocation);
    }

    // ── Settings ──

    public function settingsIndex(int $schoolId): array
    {
        $routes = $this->routes->listForSchool($schoolId);

        return [
            'settings' => $routes->map(fn (TransportRoute $r) => [
                'id' => $r->id,
                'name' => $r->name,
                'mobile' => $r->driver?->phone ?? '—',
                'distance' => $r->destinations->max('distance_km')
                    ? '0 - '.(int) $r->destinations->max('distance_km').' km'
                    : '—',
                'fee_type' => $r->monthly_fee ? 'Monthly' : 'Quarterly',
                'fee' => $r->monthly_fee ? 'PKR '.number_format((float) $r->monthly_fee) : '—',
            ])->all(),
        ];
    }

    // ── Tracking ──

    public function trackingIndex(int $schoolId): array
    {
        $vehicle = $this->vehicles->listForSchool($schoolId)->first();
        $driver = $vehicle
            ? $this->drivers->listForSchool($schoolId)->firstWhere('transport_vehicle_id', $vehicle->id)
            : null;
        $route = $vehicle
            ? $this->routes->listForSchool($schoolId)->firstWhere('transport_vehicle_id', $vehicle->id)
            : null;

        $plate = $vehicle?->plate_number ?? $vehicle?->name ?? '—';
        $type = $vehicle?->model ?: 'School Van';

        return [
            'vehicles' => $this->vehiclesIndex($schoolId)['vehicles'],
            'tracking' => [
                'vehicle' => "{$plate} ({$type})",
                'location' => '—',
                'speed' => '—',
                'eta' => '—',
                'eta_mins' => 0,
                'route' => $route?->name ?? '—',
                'driver' => $driver?->name ?? '—',
                'driver_phone' => $driver?->phone ?? '—',
                'last_updated' => now()->format('h:i:s A'),
                'joined' => '0 / '.((int) ($vehicle?->capacity ?? 0)),
                'rate' => 0,
            ],
        ];
    }

    protected function formatTime(?string $time): string
    {
        if (! $time) {
            return '—';
        }

        return Carbon::parse($time)->format('h:i A');
    }
}
