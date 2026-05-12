<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Payment Information')
                    ->description('Select transaction and record payment details.')
                    ->schema([
                        Select::make('transaction_id')
                            ->label('Transaction Number')
                            ->relationship(
                                name: 'transaction',
                                titleAttribute: 'transaction_number',
                                modifyQueryUsing: fn ($query) => $query->where('balance', '>', 0)
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('payment_date')
                            ->label('Date Transaction')
                            ->required(),

                        TextInput::make('amount')
                            ->label('Amount')
                            ->numeric()
                            ->prefix('₱')
                            ->required(),

                        Select::make('payment_method')
                            ->label('Mode of Payment')
                            ->options([
                                'Cash Deposit' => 'Cash Deposit',
                                'Check Local / Other Bank' => 'Check Local / Other Bank - Cleared after 3 working days',
                                'Check On Us / BDO to BDO' => 'Check On Us / BDO to BDO',
                                'Bank Transfer' => 'Bank Transfer',
                                'E-Wallet' => 'E-Wallet',
                            ])
                            ->searchable()
                            ->required(),

                        TextInput::make('bank_name')
                            ->label('Bank Name')
                            ->placeholder('Example: BDO, BPI, Metrobank'),

                        TextInput::make('check_number')
                            ->label('Cheque Number')
                            ->placeholder('Enter cheque number'),

                        TextInput::make('reference_no')
                            ->label('Reference Number')
                            ->placeholder('Enter reference number'),

                        Select::make('remarks')
                            ->label('Remarks')
                            ->options([
                                'Paid' => 'Paid',
                                'Initial Payment' => 'Initial Payment',
                                'Check Payment' => 'Check Payment',
                                'For Deposit' => 'For Deposit',
                            ])
                            ->searchable(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }
}