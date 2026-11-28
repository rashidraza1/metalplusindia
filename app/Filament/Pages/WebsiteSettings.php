<?php

namespace App\Filament\Pages;

use App\Filament\Components\MediaUpload;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page as FilamentPage;

class WebsiteSettings extends FilamentPage implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';
    protected static ?string $navigationGroup = 'Website Settings';
    protected static ?string $navigationLabel = 'Header / Branding';
    protected static ?string $title = 'Website Settings';
    protected static ?string $slug = 'website-settings';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.website-settings';

    public ?array $data = [];

    public function mount(): void
    {
        // If header_title record doesn't exist yet, initialize it once
        if (!Setting::where('key', 'header_title')->exists()) {
            Setting::set('header_title', 'Metal Plus India', 'branding');
        }

        $siteLogo = setting('site_logo');
        $headerTitle = setting('header_title');

        $this->form->fill([
            'site_logo' => !empty($siteLogo) ? $siteLogo : null,
            'header_title' => $headerTitle !== null ? $headerTitle : null,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Website Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Header / Branding')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Forms\Components\Section::make('Header & Branding Configuration')
                                    ->description('Manage frontend logo and optional header title displayed across all pages.')
                                    ->schema([
                                        MediaUpload::image('site_logo', 'images/settings')
                                            ->label('Website Logo')
                                            ->helperText('Upload or replace website logo. Leave empty to use default shield logo.')
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('header_title')
                                            ->label('Header Title')
                                            ->required(false)
                                            ->nullable()
                                            ->maxLength(100)
                                            ->placeholder('e.g. Metal Plus India')
                                            ->helperText('Optional. Leave blank to display only the logo.')
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        // 1. Process Logo
        $logo = $state['site_logo'] ?? null;
        if (is_array($logo)) {
            $logo = reset($logo);
        }

        $logoValue = !empty($logo) ? (string) $logo : '';
        Setting::set('site_logo', $logoValue, 'branding');

        // 2. Process Header Title (nullable / optional)
        $title = $state['header_title'] ?? null;
        $titleValue = filled($title) ? trim((string) $title) : '';
        Setting::set('header_title', $titleValue, 'branding');

        cache()->flush();

        Notification::make()
            ->title('Website settings saved successfully')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_live')
                ->label('View Website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url('/' . (app()->getLocale() ?? 'en')))
                ->openUrlInNewTab(),
            Action::make('save')
                ->label('Save Changes')
                ->icon('heroicon-o-check')
                ->action('save'),
        ];
    }
}
