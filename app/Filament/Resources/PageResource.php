<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Components\MediaUpload;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageResource extends Resource
{
    use Translatable;

    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Homepage & Content';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Custom Pages & Legal';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Page Editor')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Content')
                        ->icon('heroicon-o-document')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->maxLength(200),
                            Forms\Components\TextInput::make('slug')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(120),
                            Forms\Components\RichEditor::make('content')
                                ->columnSpanFull(),
                            Forms\Components\Toggle::make('is_active')
                                ->default(true),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('SEO Metadata')
                        ->icon('heroicon-o-globe-alt')
                        ->schema([
                            Forms\Components\TextInput::make('meta_title')
                                ->label('Custom Meta Title')
                                ->maxLength(200),
                            Forms\Components\Textarea::make('meta_description')
                                ->label('Custom Meta Description')
                                ->rows(3)
                                ->columnSpanFull(),
                            MediaUpload::image('og_image', 'images/pages')
                                ->label('Social Share Image (OG Image)'),
                        ]),
                ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
