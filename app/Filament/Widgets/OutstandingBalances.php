<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class OutstandingBalances extends TableWidget
{
    protected static ?string $heading = 'Outstanding Balances';

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 6;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::query()
                    ->with('customer')
                    ->where('balance', '!=', 0)
                    ->orderByDesc('balance')
                    ->limit(10)
            )
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('customer.customer_name')
                            ->label('Customer')
                            ->weight('bold')
                            ->searchable(false),

                        TextColumn::make('transaction_info')
                            ->label('')
                            ->state(fn ($record) =>
                                $record->date_ordered?->format('Y-m-d') .
                                ' · ' .
                                ($record->fuel_type ?? '-') .
                                ' · ' .
                                ($record->transaction_number ?? '-')
                            )
                            ->size('xs')
                            ->color('gray'),
                    ]),

                    TextColumn::make('balance')
                        ->label('Balance')
                        ->money('PHP')
                        ->alignEnd()
                        ->color(fn ($state) => $state > 0 ? 'warning' : 'danger'),
                ]),
            ])
            ->paginated(false)
            ->searchable(false);
    }
}