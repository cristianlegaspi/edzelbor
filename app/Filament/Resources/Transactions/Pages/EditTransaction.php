<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditTransaction extends EditRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // ViewAction::make(),
            // DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
   
    {
        return static::getResource()::getUrl('index');
    }
   
    protected function getSavedNotification(): ?Notification
    
    {
        return Notification::make()
        ->success()
        ->title('Transaction Updated')
        ->body('The Transaction has been updated successfully');
    }
}
