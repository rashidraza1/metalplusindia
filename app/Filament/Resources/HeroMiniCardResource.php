<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroMiniCardResource\Pages;
use App\Filament\Components\IconPicker;
use App\Models\HeroMiniCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroMiniCardResource extends Resource
{
    use Translatable;

    protected static ?string $model = HeroMiniCard::class;
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationGroup = 'Homepage & Content';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Hero Mini Cards';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Card Details')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(100),
                    Forms\Components\TextInput::make('subtitle')
                        ->maxLength(150),
                    IconPicker::make('icon')
                        ->label('FontAwesome Icon')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('url')
                        ->label('Target Anchor or Route Link')
                        ->placeholder('#services')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_active')
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subtitle'),
                IconPicker::tableColumn('icon', 'Icon'),
                Tables\Columns\TextColumn::make('url')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order'),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHeroMiniCards::route('/'),
            'create' => Pages\CreateHeroMiniCard::route('/create'),
            'edit' => Pages\EditHeroMiniCard::route('/{record}/edit'),
        ];
    }
}
