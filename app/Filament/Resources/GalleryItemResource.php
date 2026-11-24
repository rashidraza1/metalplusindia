<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryItemResource\Pages;
use App\Filament\Components\MediaUpload;
use App\Models\GalleryItem;
use App\Models\GalleryCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryItemResource extends Resource
{
    use Translatable;

    protected static ?string $model = GalleryItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Media & Portfolio';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Gallery Photos';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Photo & Media Details')
                ->schema([
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name')
                        ->label('Gallery Album / Category')
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('type')
                        ->options([
                            'image' => 'Photo / Image',
                            'video' => 'Video Clip (MP4 / WebM)',
                        ])
                        ->default('image')
                        ->live()
                        ->required(),
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(200)
                        ->columnSpanFull(),
                    MediaUpload::image('file_path', 'images/gallery')
                        ->label('Gallery Image File')
                        ->visible(fn (Forms\Get $get) => $get('type') === 'image' || empty($get('type')))
                        ->required(fn (Forms\Get $get) => $get('type') === 'image' || empty($get('type')))
                        ->columnSpanFull(),
                    MediaUpload::video('file_path', 'videos/gallery')
                        ->label('Gallery Video File')
                        ->visible(fn (Forms\Get $get) => $get('type') === 'video')
                        ->required(fn (Forms\Get $get) => $get('type') === 'video')
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('caption')
                        ->rows(2)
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
                MediaUpload::tableColumn('file_path', 'Preview')
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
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
            'index' => Pages\ListGalleryItems::route('/'),
            'create' => Pages\CreateGalleryItem::route('/create'),
            'edit' => Pages\EditGalleryItem::route('/{record}/edit'),
        ];
    }
}
