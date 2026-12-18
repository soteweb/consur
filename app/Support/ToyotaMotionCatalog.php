<?php

namespace App\Support;

class ToyotaMotionCatalog
{
    /**
     * Calibración de fotos de perfil 90° (ruedas circulares) y ópticas LED en vista 3/4
     * para los modelos oficiales de Toyota (usado en /toyota y Home #destacados-0km).
     *
     * @return array<string, array{
     *     lateral: string,
     *     wheels: list<array{cx: float, cy: float, rH: float}>,
     *     headlights: list<array{x: float, y: float, s: float}>
     * }>
     */
    public static function all(): array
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
                    ['cx' => 0.1902, 'cy' => 0.7136, 'rH' => 0.100],
                    ['cx' => 0.7598, 'cy' => 0.7159, 'rH' => 0.100],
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
}
