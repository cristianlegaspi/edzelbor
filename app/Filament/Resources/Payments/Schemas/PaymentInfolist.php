<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Payment Information')
                    ->schema([
                        TextEntry::make('transaction.transaction_number')
                            ->label('Transaction Number')
                            ->placeholder('-'),

                        TextEntry::make('payment_date')
                            ->label('Date Transaction')
                            ->date(),

                        TextEntry::make('amount')
                            ->label('Amount')
                            ->badge()
                            ->color(fn ($state) => $state > 0 ? 'success' : 'danger')
                            ->money('PHP'),

                        TextEntry::make('payment_method')
                            ->label('Mode of Payment')
                            ->placeholder('-'),

                        TextEntry::make('bank_name')
                            ->label('Bank Name')
                            ->placeholder('-'),

                        TextEntry::make('check_number')
                            ->label('Cheque Number')
                            ->placeholder('-'),

                        TextEntry::make('reference_no')
                            ->label('Reference Number')
                            ->placeholder('-'),

                        TextEntry::make('remarks')
                            ->label('Remarks')
                            ->badge()
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            
            ]);
    }
}