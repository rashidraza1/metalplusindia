<?php

namespace App\Filament\Resources\HeroMiniCardResource\Pages;

use App\Filament\Resources\HeroMiniCardResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHeroMiniCards extends ListRecords
{
    use ListRecords\Concerns\Translatable;

    protected static string $resource = HeroMiniCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
            Actions\CreateAction::make(),
        ];
    }
}
