<?php

namespace App\Http\Controllers\Admin;

class TransportController extends AdminController
{
    public function vehiclesIndex()
    {
        return $this->adminView('transport.vehicles.index', [
            'pageTitle' => __('admin.transport.vehicles.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.vehicles.title')),
            'vehicles' => $this->vehicles(),
        ]);
    }

    public function vehiclesCreate()
    {
        return $this->adminView('transport.vehicles.create', [
            'pageTitle' => __('admin.transport.vehicles.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.vehicles.title'), route('admin.transport.vehicles.index'), __('admin.transport.vehicles.add_title')),
        ]);
    }

    public function driversIndex()
    {
        return $this->adminView('transport.drivers.index', [
            'pageTitle' => __('admin.transport.drivers.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.drivers.title')),
            'drivers' => $this->drivers(),
        ]);
    }

    public function driversCreate()
    {
        return $this->adminView('transport.drivers.create', [
            'pageTitle' => __('admin.transport.drivers.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.drivers.title'), route('admin.transport.drivers.index'), __('admin.transport.drivers.add_title')),
        ]);
    }

    public function routesIndex()
    {
        return $this->adminView('transport.routes.index', [
            'pageTitle' => __('admin.transport.routes.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.routes.title')),
            'routes' => $this->routes(),
        ]);
    }

    public function routesCreate()
    {
        return $this->adminView('transport.routes.create', [
            'pageTitle' => __('admin.transport.routes.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.routes.title'), route('admin.transport.routes.index'), __('admin.transport.routes.add_title')),
            'vehicles' => $this->vehicles(),
            'places' => $this->places(),
        ]);
    }

    public function destinationsIndex()
    {
        return $this->adminView('transport.destinations.index', [
            'pageTitle' => __('admin.transport.destinations.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.destinations.title')),
            'destinations' => $this->destinations(),
        ]);
    }

    public function destinationsCreate()
    {
        return $this->adminView('transport.destinations.create', [
            'pageTitle' => __('admin.transport.destinations.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.destinations.title'), route('admin.transport.destinations.index'), __('admin.transport.destinations.add_title')),
            'routes' => $this->routes(),
        ]);
    }

    public function allocationsIndex()
    {
        return $this->adminView('transport.allocations.index', [
            'pageTitle' => __('admin.transport.allocations.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.allocations.title')),
            'allocations' => $this->allocations(),
        ]);
    }

    public function allocationsCreate()
    {
        return $this->adminView('transport.allocations.create', [
            'pageTitle' => __('admin.transport.allocations.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.allocations.title'), route('admin.transport.allocations.index'), __('admin.transport.allocations.add_title')),
            'vehicles' => $this->vehicles(),
            'routes' => $this->routes(),
            'points' => $this->destinations(),
        ]);
    }

    public function settingsIndex()
    {
        return $this->adminView('transport.settings.index', [
            'pageTitle' => __('admin.transport.settings.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.settings.title')),
            'settings' => $this->settings(),
        ]);
    }

    public function settingsCreate()
    {
        return $this->adminView('transport.settings.create', [
            'pageTitle' => __('admin.transport.settings.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.settings.title'), route('admin.transport.settings.index'), __('admin.transport.settings.add_title')),
        ]);
    }

    public function trackingIndex()
    {
        return $this->adminView('transport.tracking.index', [
            'pageTitle' => __('admin.transport.tracking.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.transport.tracking.title')),
            'vehicles' => $this->vehicles(),
            'tracking' => $this->trackingSample(),
        ]);
    }

    private function breadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
            ['label' => __('admin.transport.menu_title')],
        ];

        if ($current) {
            $items[] = ['label' => $section, 'url' => $sectionUrl];
            $items[] = ['label' => $current];
        } else {
            $items[] = ['label' => $section];
        }

        return $items;
    }

    private function vehicles(): array
    {
        return [
            ['number' => 'ABC-1234', 'seats' => 40, 'max' => 45, 'type' => 'School Bus', 'fee_type' => 'Monthly'],
            ['number' => 'DEF-5678', 'seats' => 30, 'max' => 35, 'type' => 'School Van', 'fee_type' => 'Monthly'],
            ['number' => 'GHI-9101', 'seats' => 25, 'max' => 30, 'type' => 'School Van', 'fee_type' => 'Monthly'],
            ['number' => 'JKL-2468', 'seats' => 40, 'max' => 45, 'type' => 'School Bus', 'fee_type' => 'Monthly'],
            ['number' => 'MNO-3344', 'seats' => 45, 'max' => 50, 'type' => 'School Bus', 'fee_type' => 'Quarterly'],
            ['number' => 'PQR-5566', 'seats' => 30, 'max' => 35, 'type' => 'School Van', 'fee_type' => 'Monthly'],
            ['number' => 'STU-7788', 'seats' => 35, 'max' => 40, 'type' => 'School Bus', 'fee_type' => 'Half Yearly'],
            ['number' => 'VAN-1234', 'seats' => 20, 'max' => 25, 'type' => 'School Van', 'fee_type' => 'Monthly'],
        ];
    }

    private function drivers(): array
    {
        return [
            ['name' => 'Asif Khan', 'vehicle' => 'LEA-18-1234', 'licence' => 'LHR-1234567890123', 'phone' => '0300-1234567', 'type' => 'Regular'],
            ['name' => 'Rashid Mahmood', 'vehicle' => 'LEB-20-5678', 'licence' => 'LHR-9876543210987', 'phone' => '0301-2345678', 'type' => 'Regular'],
            ['name' => 'Naeem Akhtar', 'vehicle' => 'LES-21-1357', 'licence' => 'LHR-3216549873210', 'phone' => '0304-5678901', 'type' => 'Relief'],
            ['name' => 'Ali Raza', 'vehicle' => 'VAN-1234', 'licence' => 'LHR-4567891234567', 'phone' => '0300-1234567', 'type' => 'Regular'],
            ['name' => 'Imran Hussain', 'vehicle' => 'ABC-1234', 'licence' => 'LHR-7891234567890', 'phone' => '0302-3456789', 'type' => 'Contract Base'],
            ['name' => 'Kamran Siddique', 'vehicle' => 'MNO-3344', 'licence' => 'LHR-6543219876543', 'phone' => '0303-4567890', 'type' => 'Regular'],
            ['name' => 'Faisal Iqbal', 'vehicle' => 'GHI-9101', 'licence' => 'LHR-1472583691472', 'phone' => '0305-6789012', 'type' => 'Relief'],
            ['name' => 'Tariq Mehmood', 'vehicle' => 'STU-7788', 'licence' => 'LHR-9638527419638', 'phone' => '0306-7890123', 'type' => 'Regular'],
        ];
    }

    private function routes(): array
    {
        return [
            ['name' => 'Route 01', 'vehicle' => 'LEA-18-7234', 'start' => 'Green Town', 'stop' => 'Main Campus'],
            ['name' => 'Route 02', 'vehicle' => 'LEB-20-5678', 'start' => 'DHA Phase 5', 'stop' => 'Main Campus'],
            ['name' => 'Route 03', 'vehicle' => 'VAN-1234', 'start' => 'Model Town', 'stop' => 'Main Campus'],
            ['name' => 'Route 04', 'vehicle' => 'ABC-1234', 'start' => 'Johar Town', 'stop' => 'Main Campus'],
            ['name' => 'Route 05', 'vehicle' => 'MNO-3344', 'start' => 'Bahria Town', 'stop' => 'Main Campus'],
        ];
    }

    private function places(): array
    {
        return ['Green Town', 'DHA Phase 5', 'Model Town', 'Johar Town', 'Bahria Town', 'Faisal Town', 'Main Campus', 'Valencia Town'];
    }

    private function destinations(): array
    {
        return [
            ['route' => 'Greenwood Society', 'pickup' => '07:00 AM', 'drop' => '02:15 PM', 'fee' => 'PKR 4,000'],
            ['route' => 'Faisal Town', 'pickup' => '07:20 AM', 'drop' => '02:35 PM', 'fee' => 'PKR 4,500'],
            ['route' => 'DHA Phase 5', 'pickup' => '07:10 AM', 'drop' => '02:25 PM', 'fee' => 'PKR 5,000'],
            ['route' => 'Johar Town', 'pickup' => '07:30 AM', 'drop' => '02:45 PM', 'fee' => 'PKR 4,200'],
            ['route' => 'Model Town', 'pickup' => '07:05 AM', 'drop' => '02:20 PM', 'fee' => 'PKR 4,300'],
            ['route' => 'Wapda Town', 'pickup' => '07:25 AM', 'drop' => '02:40 PM', 'fee' => 'PKR 4,600'],
            ['route' => 'Bahria Town', 'pickup' => '07:15 AM', 'drop' => '02:30 PM', 'fee' => 'PKR 5,200'],
            ['route' => 'Valencia Town', 'pickup' => '07:35 AM', 'drop' => '02:50 PM', 'fee' => 'PKR 4,800'],
        ];
    }

    private function allocations(): array
    {
        return [
            ['vehicle' => 'LEA-18-7234', 'route' => 'Route 01', 'point' => 'Green Town - Main Campus', 'students' => 32],
            ['vehicle' => 'LEB-20-5678', 'route' => 'Route 02', 'point' => 'DHA Phase 5 - Main Campus', 'students' => 28],
            ['vehicle' => 'VAN-1234', 'route' => 'Route 03', 'point' => 'Model Town - Main Campus', 'students' => 18],
            ['vehicle' => 'ABC-1234', 'route' => 'Route 04', 'point' => 'Johar Town - Main Campus', 'students' => 35],
            ['vehicle' => 'MNO-3344', 'route' => 'Route 05', 'point' => 'Bahria Town - Main Campus', 'students' => 40],
            ['vehicle' => 'GHI-9101', 'route' => 'Route 01', 'point' => 'Faisal Town - Main Campus', 'students' => 22],
            ['vehicle' => 'STU-7788', 'route' => 'Route 02', 'point' => 'Valencia Town - Main Campus', 'students' => 26],
            ['vehicle' => 'JKL-2468', 'route' => 'Route 03', 'point' => 'Wapda Town - Main Campus', 'students' => 30],
            ['vehicle' => 'PQR-5566', 'route' => 'Route 04', 'point' => 'Greenwood Society - Main Campus', 'students' => 24],
            ['vehicle' => 'DEF-5678', 'route' => 'Route 05', 'point' => 'DHA Phase 5 - Main Campus', 'students' => 19],
        ];
    }

    private function settings(): array
    {
        return [
            ['mobile' => '0300-1234567', 'distance' => '0 - 5 km', 'fee_type' => 'Monthly'],
            ['mobile' => '0301-2345678', 'distance' => '5 - 10 km', 'fee_type' => 'Monthly'],
            ['mobile' => '0302-3456789', 'distance' => '10 - 15 km', 'fee_type' => 'Quarterly'],
            ['mobile' => '0303-4567890', 'distance' => '15 - 20 km', 'fee_type' => 'Monthly'],
            ['mobile' => '0304-5678901', 'distance' => '20 - 30 km', 'fee_type' => 'Quarterly'],
            ['mobile' => '0305-6789012', 'distance' => '30+ km', 'fee_type' => 'Monthly'],
            ['mobile' => '0306-7890123', 'distance' => '0 - 5 km', 'fee_type' => 'Half Yearly'],
            ['mobile' => '0307-8901234', 'distance' => '5 - 10 km', 'fee_type' => 'Monthly'],
        ];
    }

    private function trackingSample(): array
    {
        return [
            'vehicle' => 'VAN-1234 (School Van)',
            'location' => 'Main Boulevard, Gulberg III, Lahore, Punjab',
            'speed' => '32 km/h',
            'eta' => '10:35 AM',
            'eta_mins' => 11,
            'route' => 'Route 3',
            'driver' => 'Ali Raza',
            'driver_phone' => '0300-1234567',
            'last_updated' => '10:24:36 AM',
            'joined' => '28 / 32',
            'rate' => 87,
        ];
    }
}
