<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatResource\Pages;
use App\Filament\Components\IconPicker;
use App\Models\Stat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StatResource extends Resource
{
    use Translatable;

    protected static ?string $model = Stat::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Homepage & Content';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Stats & Milestones';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Counter Details')
                ->schema([
                    Forms\Components\TextInput::make('value')
                        ->label('Value / Metric (e.g. 25+, 1200+, 100%, 30+)')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('label')
                        ->label('Primary Label')
                        ->required()
                        ->maxLength(100),
                    Forms\Components\TextInput::make('sublabel')
                        ->label('Sub-Label / Supporting Note')
                        ->maxLength(150),
                    Forms\Components\TextInput::make('badge')
                        ->label('Badge Tag')
                        ->placeholder('ISO 9001:2015')
                        ->maxLength(50),
                    IconPicker::make('icon')
                        ->label('FontAwesome Icon')
                        ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('value')
                    ->weight('black')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('label')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('sublabel'),
                IconPicker::tableColumn('icon', 'Icon'),
                Tables\Columns\TextColumn::make('badge')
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
            'index' => Pages\ListStats::route('/'),
            'create' => Pages\CreateStat::route('/create'),
            'edit' => Pages\EditStat::route('/{record}/edit'),
        ];
    }
}
