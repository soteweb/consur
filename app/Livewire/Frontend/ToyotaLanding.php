<?php

namespace App\Livewire\Frontend;

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ToyotaLanding extends Component
{
    public string $selectedCategory = 'all';

    // Formulario de Cotización Rápida
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $city = '';
    public string $vehicleInterest = 'Toyota Hilux';
    public string $message = '';
    public bool $sentSuccess = false;

    protected $rules = [
        'name' => 'required|min:3|max:100',
        'phone' => 'required|min:6|max:25',
        'email' => 'nullable|email',
        'city' => 'nullable|string|max:100',
        'vehicleInterest' => 'required|string',
        'message' => 'nullable|string|max:1000',
    ];

    public function selectCategory(string $categorySlug)
    {
        $this->selectedCategory = $categorySlug;
    }

    public function submitQuotation()
    {
        $this->validate();

        $formConfig = \App\Models\FormConfig::getByKey('home_cotizacion');

        Lead::create([
            'type' => 'cotizacion',
            'full_name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'city' => $this->city,
            'message' => 'Interés en Toyota 0 Km: ' . $this->vehicleInterest . ($this->message ? ' | Mensaje: ' . $this->message : ''),
            'status' => 'nuevo',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->reset(['name', 'phone', 'email', 'city', 'message']);
        $this->sentSuccess = true;

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => '¡Tu solicitud fue enviada con éxito! Un asesor oficial de CONSUR S.A. te contactará en breve.',
        ]);
    }

    /**
     * Calibración de fotos de perfil 90° (ruedas circulares) y ópticas LED en vista 3/4
     * para los modelos oficiales de /toyota.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function vehicleMotionMap(): array
    {
        return [
            'hilux' => [
                'lateral' => '/images/vehicles/perfil-90/hilux.webp',
                'wheels' => [
                    ['cx' => 0.1922, 'cy' => 0.7009, 'rH' => 0.111],
                    ['cx' => 0.7626, 'cy' => 0.7018, 'rH' => 0.111],
                ],
                'headlights' => [
                    ['x' => 0.055, 'y' => 0.440, 's' => 0.85],
                    ['x' => 0.215, 'y' => 0.445, 's' => 1.15],
                ],
            ],
            'corolla-cross' => [
                'lateral' => '/images/vehicles/perfil-90/corolla-cross.webp',
                'wheels' => [
                    ['cx' => 0.209, 'cy' => 0.720, 'rH' => 0.132],
                    ['cx' => 0.799, 'cy' => 0.720, 'rH' => 0.132],
                ],
                'headlights' => [
                    ['x' => 0.075, 'y' => 0.470, 's' => 0.80],
                    ['x' => 0.385, 'y' => 0.490, 's' => 1.15],
                ],
            ],
            'yaris-cross' => [
                'lateral' => '/images/vehicles/perfil-90/yaris-cross.webp',
                'wheels' => [
                    ['cx' => 0.209, 'cy' => 0.712, 'rH' => 0.132],
                    ['cx' => 0.795, 'cy' => 0.712, 'rH' => 0.132],
                ],
                'headlights' => [
                    ['x' => 0.095, 'y' => 0.435, 's' => 0.80],
                    ['x' => 0.345, 'y' => 0.440, 's' => 1.15],
                ],
            ],
            'corolla' => [
                'lateral' => '/images/vehicles/perfil-90/corolla.webp',
                'wheels' => [
                    ['cx' => 0.209, 'cy' => 0.675, 'rH' => 0.125],
                    ['cx' => 0.785, 'cy' => 0.675, 'rH' => 0.125],
                ],
                'headlights' => [
                    ['x' => 0.175, 'y' => 0.490, 's' => 0.85],
                    ['x' => 0.440, 'y' => 0.525, 's' => 1.15],
                ],
            ],
            'agya' => [
                'lateral' => '/images/vehicles/perfil-90/agya.webp',
                'wheels' => [
                    ['cx' => 0.1935, 'cy' => 0.7682, 'rH' => 0.115],
                    ['cx' => 0.8348, 'cy' => 0.7709, 'rH' => 0.115],
                ],
                'headlights' => [
                    ['x' => 0.165, 'y' => 0.490, 's' => 0.80],
                    ['x' => 0.425, 'y' => 0.505, 's' => 1.10],
                ],
            ],
            'rav4' => [
                'lateral' => '/images/vehicles/perfil-90/rav4.webp',
                'wheels' => [
                    ['cx' => 0.200, 'cy' => 0.728, 'rH' => 0.132],
                    ['cx' => 0.789, 'cy' => 0.728, 'rH' => 0.132],
                ],
                'headlights' => [
                    ['x' => 0.095, 'y' => 0.445, 's' => 0.85],
                    ['x' => 0.215, 'y' => 0.460, 's' => 1.15],
                ],
            ],
            'hilux-cabina-simple' => [
                'lateral' => '/images/vehicles/perfil-90/hilux-cabina-simple.webp',
                'wheels' => [
                    ['cx' => 0.1974, 'cy' => 0.7009, 'rH' => 0.096],
                    ['cx' => 0.7626, 'cy' => 0.7036, 'rH' => 0.096],
                ],
                'headlights' => [
                    ['x' => 0.090, 'y' => 0.455, 's' => 0.80],
                    ['x' => 0.220, 'y' => 0.455, 's' => 1.10],
                ],
            ],
            'raize' => [
                'lateral' => '/images/vehicles/perfil-90/raize.webp',
                'wheels' => [
                    ['cx' => 0.196, 'cy' => 0.746, 'rH' => 0.134],
                    ['cx' => 0.818, 'cy' => 0.746, 'rH' => 0.134],
                ],
                'headlights' => [
                    ['x' => 0.125, 'y' => 0.425, 's' => 0.80],
                    ['x' => 0.400, 'y' => 0.425, 's' => 1.15],
                ],
            ],
            'land-cruiser-prado' => [
                'lateral' => '/images/vehicles/perfil-90/land-cruiser-prado.webp',
                'wheels' => [
                    ['cx' => 0.188, 'cy' => 0.726, 'rH' => 0.140],
                    ['cx' => 0.785, 'cy' => 0.726, 'rH' => 0.140],
                ],
                'headlights' => [
                    ['x' => 0.045, 'y' => 0.425, 's' => 0.85],
                    ['x' => 0.175, 'y' => 0.425, 's' => 1.15],
                ],
            ],
            'rush' => [
                'lateral' => '/images/vehicles/perfil-90/rush.webp',
                'wheels' => [
                    ['cx' => 0.184, 'cy' => 0.750, 'rH' => 0.136],
                    ['cx' => 0.778, 'cy' => 0.750, 'rH' => 0.136],
                ],
                'headlights' => [
                    ['x' => 0.055, 'y' => 0.490, 's' => 0.80],
                    ['x' => 0.245, 'y' => 0.495, 's' => 1.15],
                ],
            ],
            'land-cruiser-300' => [
                'lateral' => '/images/vehicles/perfil-90/land-cruiser-300.webp',
                'wheels' => [
                    ['cx' => 0.191, 'cy' => 0.748, 'rH' => 0.130],
                    ['cx' => 0.771, 'cy' => 0.748, 'rH' => 0.130],
                ],
                'headlights' => [
                    ['x' => 0.095, 'y' => 0.460, 's' => 0.85],
                    ['x' => 0.365, 'y' => 0.465, 's' => 1.15],
                ],
            ],
            'fortuner' => [
                'lateral' => '/images/vehicles/perfil-90/fortuner.webp',
                'wheels' => [
                    ['cx' => 0.2117, 'cy' => 0.7291, 'rH' => 0.115],
                    ['cx' => 0.7843, 'cy' => 0.7291, 'rH' => 0.115],
                ],
                'headlights' => [
                    ['x' => 0.155, 'y' => 0.425, 's' => 0.85],
                    ['x' => 0.425, 'y' => 0.425, 's' => 1.15],
                ],
            ],
            'hiace' => [
                'lateral' => '/images/vehicles/perfil-90/hiace.webp',
                'wheels' => [
                    ['cx' => 0.232, 'cy' => 0.766, 'rH' => 0.128],
                    ['cx' => 0.768, 'cy' => 0.766, 'rH' => 0.128],
                ],
                'headlights' => [
                    ['x' => 0.105, 'y' => 0.505, 's' => 0.85],
                    ['x' => 0.265, 'y' => 0.515, 's' => 1.15],
                ],
            ],
        ];
    }

    public function render()
    {
        $brand = Brand::where('slug', 'toyota')->first();

        $categories = VehicleCategory::where('is_active', true)
            ->whereHas('vehicles', fn($v) => $v->where('condition', '0km')->where('status', 'disponible'))
            ->orderBy('sort_order', 'asc')
            ->get();

        $vehiclesQuery = Vehicle::with(['brand', 'category', 'images'])
            ->available()
            ->newVehicles();

        if ($this->selectedCategory !== 'all') {
            if ($this->selectedCategory === 'electrificados' || $this->selectedCategory === 'hibridos') {
                $vehiclesQuery->where(function ($q) {
                    $q->where('is_hybrid', true)
                      ->orWhereHas('category', fn($c) => $c->whereIn('slug', ['electrificados', 'hibridos']));
                });
            } elseif ($this->selectedCategory === 'pick-up' || $this->selectedCategory === 'camioneta') {
                $vehiclesQuery->whereHas('category', fn($c) => $c->whereIn('slug', ['pick-up', 'camioneta']));
            } elseif ($this->selectedCategory === 'utilitario' || $this->selectedCategory === 'comercial') {
                $vehiclesQuery->whereHas('category', fn($c) => $c->whereIn('slug', ['utilitario', 'comercial']));
            } else {
                $vehiclesQuery->whereHas('category', function ($q) {
                    $q->where('slug', $this->selectedCategory);
                });
            }
        }

        $vehicles = $vehiclesQuery->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $branches = Branch::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        return view('livewire.frontend.toyota-landing', [
            'brand' => $brand,
            'categories' => $categories,
            'vehicles' => $vehicles,
            'branches' => $branches,
            'motionMap' => $this->vehicleMotionMap(),
        ])->layoutData([
            'title' => 'Toyota Paraguay • Modelos 0 Km | CONSUR S.A. Concesionario Oficial',
            'description' => 'Descubrí todos los modelos 0 Km de Toyota en CONSUR S.A.: Hilux, Corolla Cross, RAV4, Fortuner, Land Cruiser Prado y más. Servicio técnico oficial y sucursales en Paraguay.',
        ]);
    }
}

