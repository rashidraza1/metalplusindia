<?php

namespace App\Filament\Resources\StatResource\Pages;

use App\Filament\Resources\StatResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStat extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = StatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
