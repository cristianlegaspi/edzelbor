<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Transaction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Carbon;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('transaction_number')
                    ->label('Transaction No.')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.customer_name')
                    ->searchable()
                    ->label('Customer Name')
                    ->sortable(),
                TextColumn::make('date_ordered')
                    ->date()
                    ->label('Date Ordered')
                    ->sortable(),
                TextColumn::make('delivery_date')
                    ->date()
                    ->label('Delivery Date')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('supplier')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Supplier'),
                TextColumn::make('fuel_type')
                    ->searchable()
                    ->label('Fuel Type'),
                TextColumn::make('liters')
                    ->numeric()
                    ->label('Total Liters')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state > 0) {
                            return 'success';
                        } elseif ($state < 0) {
                            return 'danger';
                        }

                        return 'primary';
                    }),
                TextColumn::make('freight')
                    ->numeric()
                    ->label('Freight')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cost_per_liter')
                    ->numeric()
                    ->label('Cost / Liter (₱)')
                    ->money('PHP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('selling_per_liter')
                    ->numeric()
                    ->label('Selling / Liter (₱)')
                    ->money('PHP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('collections')
                    ->numeric()
                    ->label('Collections')
                    ->money('PHP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ewt')
                    ->numeric()
                    ->label('EWT')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sub_total_cost')
                    ->money()
                    ->label('Sub Total Cost')
                    ->money('PHP')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state > 0) {
                            return 'success';
                        } elseif ($state < 0) {
                            return 'danger';
                        }

                        return 'primary';
                    }),
                TextColumn::make('with_freight')
                    ->numeric()
                    ->label('With Freight')
                    ->money('PHP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('selling_total')
                    ->numeric()
                    ->label('Selling Total')
                    ->money('PHP')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state > 0) {
                            return 'success';
                        } elseif ($state < 0) {
                            return 'danger';
                        }

                        return 'primary';
                    }),
                TextColumn::make('net_income')
                    ->numeric()
                    ->label('Net Income')
                    ->money('PHP')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state > 0) {
                            return 'success';
                        } elseif ($state < 0) {
                            return 'danger';
                        }

                        return 'primary';
                    }),
                TextColumn::make('total_paid')
                    ->numeric()
                    ->label('Amount Paid')
                    ->money('PHP')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state > 0) {
                            return 'success';
                        } elseif ($state < 0) {
                            return 'danger';
                        }

                        return 'primary';
                    }),

                TextColumn::make('balance')
                    ->numeric()
                    ->label('Remaining Balance')
                    ->money('PHP')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state > 0) {
                            return 'danger';
                        } elseif ($state < 0) {
                            return 'success';
                        }

                        return 'primary';
                    }),


                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('customer_id')
                    ->label('Customer')
                    ->relationship('customer', 'customer_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('month')
                    ->label('Month')
                    ->options(
                        fn() => Transaction::query()
                            ->whereNotNull('date_ordered')
                            ->selectRaw('MONTH(date_ordered) as month')
                            ->distinct()
                            ->orderBy('month')
                            ->pluck('month')
                            ->mapWithKeys(fn($month) => [
                                str_pad($month, 2, '0', STR_PAD_LEFT) => Carbon::create()->month($month)->format('F'),
                            ])
                            ->toArray()
                    )
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['value'] ?? null,
                            fn($query, $month) => $query->whereMonth('date_ordered', $month)
                        );
                    }),

            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
