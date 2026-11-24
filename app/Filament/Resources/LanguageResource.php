<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LanguageResource\Pages;
use App\Models\Language;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LanguageResource extends Resource
{
    protected static ?string $model = Language::class;
    protected static ?string $navigationIcon = 'heroicon-o-language';
    protected static ?string $navigationGroup = 'Settings & Localization';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Languages & Locales';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Language Configuration')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->label('ISO 639-1 Language Code (e.g. en, hi, de, es, ar)')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(10),
                    Forms\Components\TextInput::make('name')
                        ->label('English Name')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('native_name')
                        ->label('Native Script Name (e.g. हिन्दी, Deutsch, العربية)')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\Select::make('direction')
                        ->options([
                            'ltr' => 'LTR (Left to Right)',
                            'rtl' => 'RTL (Right to Left - Arabic)',
                        ])
                        ->default('ltr')
                        ->required(),
                    Forms\Components\TextInput::make('flag')
                        ->label('Flag Emoji or Code')
                        ->placeholder('🇮🇳 / 🇩🇪 / 🇪🇸 / 🇦🇪 / 🇬🇧')
                        ->maxLength(20),
                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_default')
                        ->label('Default Website Language')
                        ->default(false),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Active on Website')
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->badge()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('native_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('direction')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'rtl' ? 'warning' : 'gray')
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
                Tables\Columns\IconColumn::make('is_default')
                    ->label('Default')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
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
            'index' => Pages\ListLanguages::route('/'),
            'create' => Pages\CreateLanguage::route('/create'),
            'edit' => Pages\EditLanguage::route('/{record}/edit'),
        ];
    }
}
