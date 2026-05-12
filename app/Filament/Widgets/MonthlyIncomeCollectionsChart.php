<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;

class MonthlyIncomeCollectionsChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Income vs Collections';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $year = now()->year;

        $netIncome = [];
        $collections = [];

        for ($month = 1; $month <= 12; $month++) {
            $netIncome[] = Transaction::whereYear('date_ordered', $year)
                ->whereMonth('date_ordered', $month)
                ->sum('net_income');

            $collections[] = Transaction::whereYear('date_ordered', $year)
                ->whereMonth('date_ordered', $month)
                ->sum('collections');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Net Income',
                    'data' => $netIncome,
                    'backgroundColor' => '#1e3a8a',
                ],
                [
                    'label' => 'Collections',
                    'data' => $collections,
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}