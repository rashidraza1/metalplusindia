<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSlideResource\Pages;
use App\Filament\Components\MediaUpload;
use App\Models\HeroSlide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSlideResource extends Resource
{
    use Translatable;

    protected static ?string $model = HeroSlide::class;
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';
    protected static ?string $navigationGroup = 'Homepage & Content';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Hero Slide & Video';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Hero Text & Headline')
                ->schema([
                    Forms\Components\TextInput::make('badge_text')
                        ->label('Live Status Pill Text')
                        ->placeholder('e.g. LIVE AUTOMATED MANUFACTURING')
                        ->maxLength(100),
                    Forms\Components\TextInput::make('title')
                        ->label('Main H1 Headline (HTML formatting allowed)')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description')
                        ->label('Hero Description')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Background Media & Video Autoplay')
                ->schema([
                    Forms\Components\Select::make('media_type')
                        ->options([
                            'video' => 'MP4 Video (Autoplay)',
                            'image' => 'Static Image Banner',
                        ])
                        ->default('video')
                        ->live()
                        ->required(),

                    MediaUpload::video('video_file', 'videos/hero')
                        ->label('Hero Background Video')
                        ->visible(fn (Forms\Get $get) => $get('media_type') === 'video')
                        ->columnSpanFull(),

                    Forms\Components\Placeholder::make('hero_video_poster_notice')
                        ->label('Hero Video Poster Image')
                        ->content('Managed centrally in Home Page CMS -> Hero Banner -> Hero Video Poster Image so the homepage always uses a single source of truth.')
                        ->visible(fn (Forms\Get $get) => $get('media_type') === 'video'),

                    MediaUpload::image('image', 'images/hero')
                        ->label('Hero Banner Image')
                        ->visible(fn (Forms\Get $get) => $get('media_type') === 'image'),
                ])->columns(2),

            Forms\Components\Section::make('Call To Action Buttons')
                ->schema([
                    Forms\Components\TextInput::make('button1_label')
                        ->label('Primary CTA Button Text')
                        ->placeholder('Explore Products'),
                    Forms\Components\TextInput::make('button1_url')
                        ->label('Primary CTA Link')
                        ->placeholder('#services'),
                    Forms\Components\TextInput::make('button2_label')
                        ->label('Secondary CTA Button Text')
                        ->placeholder('Request a Quote'),
                    Forms\Components\TextInput::make('button2_url')
                        ->label('Secondary CTA Link')
                        ->placeholder('javascript:openRfqModal()'),
                ])->columns(2),

            Forms\Components\Section::make('Status')
                ->schema([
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
                MediaUpload::tableColumn('image', 'Banner')->square(),
                MediaUpload::tableColumn('video_poster', 'Poster')->square(),
                Tables\Columns\TextColumn::make('title')
                    ->limit(40)
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('media_type')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'video' ? 'info' : 'gray'),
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
            'index' => Pages\ListHeroSlides::route('/'),
            'create' => Pages\CreateHeroSlide::route('/create'),
            'edit' => Pages\EditHeroSlide::route('/{record}/edit'),
        ];
    }
}
