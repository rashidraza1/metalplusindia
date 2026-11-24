<?php

namespace App\Filament\Resources\HeroMiniCardResource\Pages;

use App\Filament\Resources\HeroMiniCardResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHeroMiniCard extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = HeroMiniCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
