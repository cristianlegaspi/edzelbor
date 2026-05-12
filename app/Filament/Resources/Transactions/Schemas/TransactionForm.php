<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\Transaction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        $computeTotals = function (Get $get, Set $set): void {
            $liters = (float) ($get('liters') ?? 0);
            $freight = (float) ($get('freight') ?? 0);
            $costPerLiter = (float) ($get('cost_per_liter') ?? 0);
            $sellingPerLiter = (float) ($get('selling_per_liter') ?? 0);
            $expenses = (float) ($get('expenses') ?? 0);
            $totalPaid = (float) ($get('total_paid') ?? 0);
            $ewtRate = (float) ($get('ewt_rate') ?? 0);

            $subTotalCost = $liters * $costPerLiter;
            $freightTotal = $liters * $freight;
            $withFreight = $subTotalCost + $freightTotal;

            $sellingTotal = $liters * $sellingPerLiter;

            $vat = ($sellingTotal / 1.12) * 0.12;
            $netOfVat = $sellingTotal - $vat;
            $ewt = $netOfVat * $ewtRate;

            $collections = $sellingTotal - $ewt;
            $balance = $collections - $totalPaid;
            $netIncome = $collections - $withFreight - $expenses;

            $set('sub_total_cost', round($subTotalCost, 2));
            $set('with_freight', round($withFreight, 2));
            $set('selling_total', round($sellingTotal, 2));
            $set('ewt', round($ewt, 2));
            $set('collections', round($collections, 2));
            $set('balance', round($balance, 2));
            $set('net_income', round($netIncome, 2));
        };

       return $schema
    ->components([

        Section::make('Transaction Information')
            ->schema([
                TextInput::make('transaction_number')
                    ->label('Transaction No.')
                    ->default(function () {
                        $nextId = (Transaction::max('id') ?? 0) + 1;

                        return 'TRX-' . now()->format('Y') . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
                    })
                    ->readOnly()
                    ->dehydrated()
                    ->columnSpanFull(),

                Select::make('customer_id')
                    ->label('Customer')
                    ->relationship('customer', 'customer_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('supplier')
                    ->label('Supplier'),
                   

                DatePicker::make('date_ordered')
                    ->label('Date Ordered')
                    ->required(),

                DatePicker::make('delivery_date')
                    ->label('Delivery Date'),

          
            ])
            ->columns(2)
              ->columnSpanFull(),

        Section::make('Fuel Details')
            ->schema([
                Select::make('fuel_type')
                    ->label('Fuel Type')
                    ->options([
                        'Diesel' => 'Diesel',
                        'Regular' => 'Regular',
                        'Premium' => 'Premium',
                    ])
                    ->required(),
                  

                TextInput::make('liters')
                    ->label('Total Liters')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated($computeTotals),

                TextInput::make('freight')
                    ->label('Freight')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated($computeTotals),

                TextInput::make('cost_per_liter')
                    ->label('Cost / Liter (₱)')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated($computeTotals),

                TextInput::make('selling_per_liter')
                    ->label('Selling / Liter (₱)')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated($computeTotals),
            ])
            ->columns(5)
            ->columnSpanFull(),

        Section::make('Tax & Expenses')
            ->schema([
                Select::make('ewt_rate')
                    ->label('EWT Rate')
                    ->options([
                        '0.005' => '0.5%',
                        '0.01' => '1%',
                    ])
                    ->default('0.005')
                    ->required()
                    ->live()
                    ->afterStateUpdated($computeTotals),

                TextInput::make('ewt')
                    ->label('EWT')
                    ->prefix('₱')
                    ->numeric()
                    ->default(0)
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('expenses')
                    ->label('Expenses')
                    ->prefix('₱')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated($computeTotals),
            ])
            ->columns(3)
            ->columnSpanFull(),

        Section::make('Computed Summary')
            ->schema([
                TextInput::make('sub_total_cost')
                    ->label('Sub-total (cost)')
                    ->prefix('₱')
                    ->numeric()
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('with_freight')
                    ->label('With Freight')
                    ->prefix('₱')
                    ->numeric()
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('selling_total')
                    ->label('Selling Total')
                    ->prefix('₱')
                    ->numeric()
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('collections')
                    ->label('Total Amount Due')
                    ->prefix('₱')
                    ->numeric()
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('total_paid')
                    ->label('Total Paid')
                    ->prefix('₱')
                    ->numeric()
                    ->default(0)
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('balance')
                    ->label('Balance')
                    ->prefix('₱')
                    ->numeric()
                    ->default(0)
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('net_income')
                    ->label('Net Income')
                    ->prefix('₱')
                    ->numeric()
                    ->readOnly()
                    ->dehydrated(),
            ])
            ->columns(4)
            ->columnSpanFull(),
    ]);
    }
}