<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $navigationGroup = 'Enquiries & RFQs';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Enquiries & RFQ Inbox';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'new')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Enquiry Content')
                    ->schema([
                        Forms\Components\TextInput::make('type')
                            ->label('Inquiry Type')
                            ->disabled(),
                        Forms\Components\TextInput::make('created_at')
                            ->label('Received At')
                            ->disabled(),
                        Forms\Components\TextInput::make('name')
                            ->label('Contact Person')
                            ->disabled(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->disabled(),
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone / WhatsApp')
                            ->disabled(),
                        Forms\Components\TextInput::make('company')
                            ->label('Company / Organization')
                            ->disabled(),
                        Forms\Components\TextInput::make('subject')
                            ->label('Subject / Project Code')
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('message')
                            ->label('Detailed Requirements / Scope')
                            ->rows(6)
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('attachment')
                            ->label('Attachment File (Drawing / Specification Document)')
                            ->disk('public')
                            ->directory('rfq_attachments')
                            ->downloadable()
                            ->openable()
                            ->disabled()
                            ->columnSpanFull(),
                    ])->columns(2),
            ])->columnSpan(['lg' => 2]),

            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Status & Management')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'new' => 'New / Unread',
                                'read' => 'Reviewed / Under Estimation',
                                'replied' => 'Proposal Sent',
                                'closed' => 'Closed / Won / Lost',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Internal Engineering Notes')
                            ->placeholder('Add internal notes, quotation numbers, or customer follow-up status here...')
                            ->rows(8),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'rfq' => 'warning',
                        'contact' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('company')
                    ->searchable()
                    ->limit(20),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('service.title')
                    ->label('Product / Division')
                    ->placeholder('General Enquiry')
                    ->limit(25),
                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Under Review',
                        'replied' => 'Proposal Sent',
                        'closed' => 'Closed',
                    ])
                    ->sortable(),
                Tables\Columns\IconColumn::make('attachment')
                    ->label('File')
                    ->boolean()
                    ->trueIcon('heroicon-o-paper-clip')
                    ->falseIcon('heroicon-o-minus')
                    ->getStateUsing(fn (ContactMessage $record): bool => !empty($record->attachment)),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'contact' => 'Contact Enquiries',
                        'rfq' => 'RFQs (Quotes)',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Under Review',
                        'replied' => 'Proposal Sent',
                        'closed' => 'Closed',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Review'),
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
            'index' => Pages\ListContactMessages::route('/'),
            'edit' => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }
}
