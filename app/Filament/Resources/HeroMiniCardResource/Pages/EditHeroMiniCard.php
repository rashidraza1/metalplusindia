<?php

namespace App\Filament\Resources\HeroMiniCardResource\Pages;

use App\Filament\Resources\HeroMiniCardResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHeroMiniCard extends EditRecord
{
    use EditRecord\Concerns\Translatable;

    protected static string $resource = HeroMiniCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
