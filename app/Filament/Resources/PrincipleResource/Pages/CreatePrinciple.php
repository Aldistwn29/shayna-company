<?php

namespace App\Filament\Resources\PrincipleResource\Pages;

use App\Filament\Resources\PrincipleResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePrinciple extends CreateRecord
{
    protected static string $resource = PrincipleResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Principle berhasil dibuat')
            ->success();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

