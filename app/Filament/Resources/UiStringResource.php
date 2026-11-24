<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UiStringResource\Pages;
use App\Models\UiString;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UiStringResource extends Resource
{
    use Translatable;

    protected static ?string $model = UiString::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Settings & Localization';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'UI Translations Dictionary';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('UI Phrase / Label')
                ->schema([
                    Forms\Components\TextInput::make('group')
                        ->placeholder('general, nav, buttons, footer, rfq')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('key')
                        ->label('Translation Key')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(100),
                    Forms\Components\Textarea::make('value')
                        ->label('Localized String Value')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('key')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('value')
                    ->limit(60)
                    ->searchable(),
            ])
            ->defaultSort('group')
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'nav' => 'Navigation',
                        'buttons' => 'Buttons & CTAs',
                        'hero' => 'Hero Section',
                        'services' => 'Services Section',
                        'rfq' => 'RFQ & Contact',
                        'footer' => 'Footer',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUiStrings::route('/'),
            'create' => Pages\CreateUiString::route('/create'),
            'edit' => Pages\EditUiString::route('/{record}/edit'),
        ];
    }
}
