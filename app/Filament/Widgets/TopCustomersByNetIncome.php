<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopCustomersByNetIncome extends TableWidget
{
    protected static ?string $heading = 'Top Customers by Net Income';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Customer::query()
                    ->withSum('transactions as total_net_income', 'net_income')
                    ->orderByDesc('total_net_income')
                    ->limit(5)
            )
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('customer_name')
                            ->label('')
                            ->weight('bold'),

                        TextColumn::make('customer_info')
                            ->label('')
                            ->state(fn ($record) => 'Total Net Income')
                            ->size('xs')
                            ->color('gray'),
                    ]),

                    TextColumn::make('total_net_income')
                        ->label('')
                        ->money('PHP')
                        ->color('success')
                        ->alignEnd()
                        ->weight('bold'),
                ]),
            ])
            ->paginated(false)
            ->searchable(false);
    }
}