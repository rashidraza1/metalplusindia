<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Components\MediaUpload;
use App\Filament\Components\IconPicker;
use App\Filament\Components\TailwindColorPicker;
use App\Models\Service;
use App\Models\ServiceCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    use Translatable;

    protected static ?string $model = Service::class;
    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationGroup = 'Services & Products';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Services Catalog';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Service Editor')
                ->tabs([

                    // Tab 1: General Info
                    Forms\Components\Tabs\Tab::make('General Information')
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            Forms\Components\Select::make('category_id')
                                ->relationship('category', 'name')
                                ->label('Engineering Division / Category')
                                ->required()
                                ->searchable()
                                ->preload(),

                            Forms\Components\TextInput::make('title')
                                ->label('Service Title (Full Name)')
                                ->required()
                                ->maxLength(200),

                            Forms\Components\TextInput::make('slug')
                                ->label('URL Slug')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(120),

                            Forms\Components\TextInput::make('short_name')
                                ->label('Short Display Name')
                                ->maxLength(100),

                            Forms\Components\TextInput::make('rfq_name')
                                ->label('RFQ Reference Label')
                                ->placeholder('e.g. Fire Hydrant')
                                ->maxLength(150),

                            IconPicker::make('icon')
                                ->label('Service Icon')
                                ->columnSpanFull(),

                            TailwindColorPicker::make('badge_color')
                                ->label('Badge Color Class')
                                ->asBackground()
                                ->columnSpanFull(),

                            MediaUpload::image('image', 'images/services')
                                ->label('Main Featured / Cover Image'),

                            MediaUpload::image('card_image', 'images/services')
                                ->label('Grid Card Image (Optional fallback to cover image)'),

                            Forms\Components\TextInput::make('image_caption')
                                ->label('Image Caption / Technical View Label')
                                ->maxLength(255),

                            Forms\Components\Textarea::make('subtitle')
                                ->label('Subtitle / Tagline')
                                ->rows(2)
                                ->columnSpanFull(),

                            Forms\Components\Textarea::make('card_description')
                                ->label('Brief Card Description (for grids & teasers)')
                                ->rows(3)
                                ->columnSpanFull(),

                            Forms\Components\RichEditor::make('overview')
                                ->label('Engineering Detailed Overview')
                                ->columnSpanFull(),
                        ])->columns(2),

                    // Tab 2: Technical Data Matrix (Specs)
                    Forms\Components\Tabs\Tab::make('Technical Data Matrix')
                        ->icon('heroicon-o-table-cells')
                        ->schema([
                            Forms\Components\Repeater::make('specs')
                                ->relationship('specs')
                                ->schema([
                                    Forms\Components\TextInput::make('label')
                                        ->label('Parameter / Specification')
                                        ->required(),
                                    Forms\Components\TextInput::make('value')
                                        ->label('Engineering Value / Metric')
                                        ->required(),
                                    Forms\Components\TextInput::make('sort_order')
                                        ->numeric()
                                        ->default(0),
                                ])
                                ->columns(3)
                                ->defaultItems(0)
                                ->collapsible()
                                ->reorderable('sort_order')
                                ->itemLabel(fn (array $state): ?string => ($state['label'] ?? null) . ': ' . ($state['value'] ?? null))
                                ->columnSpanFull(),
                        ]),

                    // Tab 3: Highlights & Components
                    Forms\Components\Tabs\Tab::make('Highlights & Components')
                        ->icon('heroicon-o-sparkles')
                        ->schema([
                            Forms\Components\Repeater::make('highlights')
                                ->relationship('highlights')
                                ->schema([
                                    IconPicker::make('icon')
                                        ->label('Highlight Icon')
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('title')
                                        ->label('Highlight Title')
                                        ->required(),
                                    Forms\Components\Textarea::make('description')
                                        ->label('Engineering Detail')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->collapsible()
                                ->label('Key Engineering Highlights'),

                            Forms\Components\Repeater::make('components')
                                ->relationship('components')
                                ->schema([
                                    Forms\Components\TextInput::make('text')
                                        ->label('Component Name / Description')
                                        ->required(),
                                    Forms\Components\TextInput::make('sort_order')
                                        ->numeric()
                                        ->default(0),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->collapsible()
                                ->reorderable('sort_order')
                                ->label('Precision Components List'),
                        ]),

                    // Tab 4: Reference Standards & Applications
                    Forms\Components\Tabs\Tab::make('Standards & Applications')
                        ->icon('heroicon-o-shield-check')
                        ->schema([
                            Forms\Components\Repeater::make('standards')
                                ->relationship('standards')
                                ->schema([
                                    Forms\Components\TextInput::make('text')
                                        ->label('Standard Code / Description (e.g. IS 5290, NFPA 14)')
                                        ->required(),
                                    Forms\Components\TextInput::make('sort_order')
                                        ->numeric()
                                        ->default(0),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->collapsible()
                                ->reorderable('sort_order')
                                ->label('Accredited Technical Standards'),

                            Forms\Components\Repeater::make('applications')
                                ->relationship('applications')
                                ->schema([
                                    Forms\Components\TextInput::make('text')
                                        ->label('Industry / Application')
                                        ->required(),
                                    Forms\Components\TextInput::make('sort_order')
                                        ->numeric()
                                        ->default(0),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->collapsible()
                                ->reorderable('sort_order')
                                ->label('Sector Applications'),
                        ]),

                    // Tab 5: Publishing & Visibility
                    Forms\Components\Tabs\Tab::make('Publishing')
                        ->icon('heroicon-o-check-badge')
                        ->schema([
                            Forms\Components\TextInput::make('sort_order')
                                ->numeric()
                                ->default(0),
                            Forms\Components\Toggle::make('is_active')
                                ->label('Active on Website')
                                ->default(true),
                            Forms\Components\Toggle::make('is_featured')
                                ->label('Featured in Home Grid')
                                ->default(false),
                            Forms\Components\TextInput::make('external_url')
                                ->label('External Brochure / URL (Optional)')
                                ->maxLength(255),
                        ])->columns(2),

                    // Tab 6: SEO Metadata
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
                            MediaUpload::image('og_image', 'images/services')
                                ->label('Social Share Image (OG Image)'),
                        ]),

                ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                MediaUpload::tableColumn('image', 'Thumbnail')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Service $record): ?string => $record->subtitle),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Division')
                    ->badge()
                    ->sortable(),
                IconPicker::tableColumn('icon', 'Icon'),
                TailwindColorPicker::tableColumn('badge_color', 'Badge'),
                Tables\Columns\TextColumn::make('specs_count')
                    ->counts('specs')
                    ->label('Specs Matrix'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Division'),
                Tables\Filters\TernaryFilter::make('is_active'),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
