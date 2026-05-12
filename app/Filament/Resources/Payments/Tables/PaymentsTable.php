<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transaction.transaction_number')
                    ->label('Transaction No.')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('transaction.customer.customer_name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('transaction.balance')
                    ->label('Remaining Balance')
                    ->money('PHP')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success')
                    ->sortable(),

                TextColumn::make('payment_date')
                    ->label('Date Transaction')
                    ->date()
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('Amount Paid')
                    ->money('PHP')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label('Mode of Payment')
                    ->badge()
                    ->searchable()
                     ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('bank_name')
                    ->label('Bank Name')
                    ->placeholder('-')
                    ->searchable()
                     ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('check_number')
                    ->label('Cheque No.')
                    ->placeholder('-')
                    ->searchable()
                     ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('reference_no')
                    ->label('Reference No.')
                    ->placeholder('-')
                    ->searchable()
                     ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('remarks')
                    ->label('Remarks')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Paid' => 'success',
                        'Initial Payment' => 'warning',
                        'Check Payment' => 'info',
                        'For Deposit' => 'gray',
                        default => 'primary',
                    })
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                  ->disabled(fn ($record) => $record->transaction?->balance <= 0)
                    ->tooltip(fn ($record) => $record->transaction?->balance <= 0
                        ? 'This payment cannot be edited because the transaction balance is already zero.'
                        : null
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}