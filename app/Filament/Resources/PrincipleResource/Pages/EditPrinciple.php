<?php

namespace App\Filament\Resources\PrincipleResource\Pages;

use App\Filament\Resources\PrincipleResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPrinciple extends EditRecord
{
    protected static string $resource = PrincipleResource::class;

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Perubahan tersimpan')
            ->success();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

