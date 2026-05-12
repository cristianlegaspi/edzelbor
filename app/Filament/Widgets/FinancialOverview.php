<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinancialOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $netIncome = Transaction::sum('net_income');
        $collections = Transaction::sum('collections');
        $outstandingBalance = Transaction::sum('balance');
        $totalLiters = Transaction::sum('liters');

        return [
            Stat::make('Net Income', '₱' . number_format($netIncome, 2))
                ->description('Total net income')
                ->color('success')
                ->icon('heroicon-o-chart-bar'),

            Stat::make('Collections', '₱' . number_format($collections, 2))
                ->description('Total collections')
                ->color('info')
                ->icon('heroicon-o-wallet'),

            Stat::make('Outstanding Balance', '₱' . number_format($outstandingBalance, 2))
                ->description('Total unpaid balance')
                ->color($outstandingBalance > 0 ? 'danger' : 'success')
                ->icon('heroicon-o-exclamation-triangle'),

            Stat::make('Total Liters Sold', number_format($totalLiters, 0) . ' L')
                ->description('Total liters sold')
                ->color('warning')
                ->icon('heroicon-o-beaker'),
        ];
    }
}