<?php

namespace App\Filament\Resources\UiStringResource\Pages;

use App\Filament\Resources\UiStringResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUiStrings extends ListRecords
{
    use ListRecords\Concerns\Translatable;

    protected static string $resource = UiStringResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
            Actions\CreateAction::make(),
        ];
    }
}
