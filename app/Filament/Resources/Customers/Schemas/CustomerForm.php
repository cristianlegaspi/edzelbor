<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Customer Details')
                    ->schema([
                        TextInput::make('customer_name')
                            ->placeholder('Juan Dela Cruz')
                            ->required(),
                    ]),

            ])->columns(1);
    }
}
