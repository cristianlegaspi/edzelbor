<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Create New Transaction'),
        ];
    }

    protected ?string $heading = 'Transaction Management';
    protected ?string $subheading = 'Overview of All Transactions';
}
    