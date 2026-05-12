<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Customer Information')
                    ->schema([
                        TextEntry::make('customer.customer_name')
                            ->label('Customer'),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),

                Section::make('Transaction Details')
                    ->schema([
                        TextEntry::make('date_ordered')
                            ->label('Date Ordered')
                            ->date(),

                        TextEntry::make('delivery_date')
                            ->label('Delivery Date')
                            ->date()
                            ->placeholder('-'),

                        TextEntry::make('supplier')
                            ->label('Supplier')
                            ->placeholder('-'),

                        TextEntry::make('fuel_type')
                            ->label('Fuel Type'),

                        TextEntry::make('liters')
                            ->label('Total Liters')
                            ->numeric()
                             ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('freight')
                            ->label('Freight')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),
                        

                        TextEntry::make('cost_per_liter')
                            ->label('Cost / Liter')
                            ->money('PHP')
                             ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('selling_per_liter')
                            ->label('Selling / Liter')
                            ->money('PHP')
                             ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),


                        TextEntry::make('ewt')
                            ->label('EWT')
                            ->money('PHP')
                             ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Computed Summary')
                    ->schema([
                        TextEntry::make('sub_total_cost')
                            ->label('Sub-total Cost')
                            ->money('PHP')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('with_freight')
                            ->label('With Freight')
                            ->money('PHP')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('collections')
                            ->label('Collections')
                            ->money('PHP')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('selling_total')
                            ->label('Selling Total')
                            ->money('PHP')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('net_income')
                            ->label('Net Income')
                            ->money('PHP')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),


                        TextEntry::make('total_paid')
                            ->label('Total Paid')
                            ->money('PHP')->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'success';
                                } elseif ($state < 0) {
                                    return 'danger';
                                }

                                return 'primary';
                            }),

                        TextEntry::make('balance')
                            ->label('Balance')
                            ->money('PHP')
                            ->badge()
                            ->color(function ($state) {
                                if ($state > 0) {
                                    return 'danger';
                                } elseif ($state < 0) {
                                    return 'success';
                                }

                                return 'primary';
                            }),

                    ])
                    ->columns(4)
                    ->columnSpanFull(),

            ]);
    }
}
