<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Components\MediaUpload;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    use Translatable;

    protected static ?string $model = Setting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Settings & Localization';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Site Settings';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Setting Configuration')
                ->schema([
                    Forms\Components\Select::make('group')
                        ->options([
                            'general' => 'General Branding',
                            'contact' => 'Contact Numbers & Office',
                            'social' => 'Social Links',
                            'hero' => 'Hero Media & Video',
                            'seo' => 'SEO Metadata',
                        ])
                        ->default('general')
                        ->required(),

                    Forms\Components\TextInput::make('key')
                        ->label('Setting Key (Identifier)')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->live()
                        ->maxLength(100),

                    Forms\Components\Textarea::make('value')
                        ->label('Setting Value (Text / Translatable)')
                        ->rows(4)
                        ->visible(fn (Forms\Get $get): bool => 
                            !str_contains(strtolower($get('key') ?? ''), 'video') &&
                            !str_contains(strtolower($get('key') ?? ''), 'image') &&
                            !str_contains(strtolower($get('key') ?? ''), 'logo') &&
                            !str_contains(strtolower($get('key') ?? ''), 'poster') &&
                            !str_contains(strtolower($get('key') ?? ''), 'favicon')
                        )
                        ->columnSpanFull(),

                    MediaUpload::image('value', 'images/settings')
                        ->label('Media Upload (Image / Logo / Poster)')
                        ->visible(fn (Forms\Get $get): bool => 
                            (str_contains(strtolower($get('key') ?? ''), 'image') ||
                            str_contains(strtolower($get('key') ?? ''), 'logo') ||
                            str_contains(strtolower($get('key') ?? ''), 'poster') ||
                            str_contains(strtolower($get('key') ?? ''), 'favicon')) &&
                            !str_contains(strtolower($get('key') ?? ''), 'video')
                        )
                        ->columnSpanFull(),

                    MediaUpload::video('value', 'videos/settings')
                        ->label('Media Upload (Video MP4 / WebM)')
                        ->visible(fn (Forms\Get $get): bool => 
                            str_contains(strtolower($get('key') ?? ''), 'video')
                        )
                        ->columnSpanFull(),

                    Forms\Components\Toggle::make('is_public')
                        ->label('Accessible in Public Frontend')
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('media_preview')
                    ->label('Preview')
                    ->getStateUsing(function (Setting $record) {
                        $val = $record->value;
                        if (is_string($val) && (str_contains($val, 'image') || str_contains($val, '.png') || str_contains($val, '.jpg') || str_contains($val, '.webp') || str_contains($val, '.svg') || str_contains($val, 'video') || str_contains($val, '.mp4'))) {
                            return media_url($val);
                        }
                        return null;
                    })
                    ->square(),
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
                Tables\Columns\IconColumn::make('is_public')
                    ->boolean(),
            ])
            ->defaultSort('group')
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'general' => 'General Branding',
                        'contact' => 'Contact Numbers & Office',
                        'social' => 'Social Links',
                        'hero' => 'Hero Media & Video',
                        'seo' => 'SEO Metadata',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
