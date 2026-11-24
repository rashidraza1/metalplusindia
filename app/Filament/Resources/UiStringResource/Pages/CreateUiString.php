<?php

namespace App\Filament\Resources\UiStringResource\Pages;

use App\Filament\Resources\UiStringResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUiString extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = UiStringResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
