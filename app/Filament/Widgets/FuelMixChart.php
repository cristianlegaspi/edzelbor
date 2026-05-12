<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;

class FuelMixChart extends ChartWidget
{
    protected ?string $heading = 'Fuel Mix (Liters)';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Liters',
                    'data' => [
                        Transaction::where('fuel_type', 'Diesel')->sum('liters'),
                        Transaction::where('fuel_type', 'Regular')->sum('liters'),
                        Transaction::where('fuel_type', 'Premium')->sum('liters'),
                    ],
                    'backgroundColor' => [
                        '#1e3a8a',
                        '#f59e0b',
                        '#059669',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => [
                'Diesel',
                'Regular',
                'Premium',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}