<?php

namespace App\Filament\Components;

use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;

class MediaUpload
{
    /**
     * Create a standard Filament FileUpload instance configured for images.
     */
    public static function image(string $name = 'image', string $directory = 'images/general'): FileUpload
    {
        return FileUpload::make($name)
            ->disk('public')
            ->directory($directory)
            ->image()
            ->imageEditor()
            ->acceptedFileTypes([
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/svg+xml',
            ])
            ->maxSize(10240) // 10MB
            ->downloadable()
            ->openable()
            ->previewable()
            ->deletable()
            ->helperText('Allowed formats: JPG, PNG, WebP, SVG. Max size: 10MB.');
    }

    /**
     * Create a standard Filament FileUpload instance configured for videos.
     */
    public static function video(string $name = 'video_file', string $directory = 'videos/hero'): FileUpload
    {
        return FileUpload::make($name)
            ->disk('public')
            ->directory($directory)
            ->acceptedFileTypes([
                'video/mp4',
                'video/webm',
                'video/quicktime',
            ])
            ->maxSize(102400) // 100MB
            ->downloadable()
            ->openable()
            ->deletable()
            ->helperText('Allowed formats: MP4, WebM. Max size: 100MB.');
    }

    /**
     * Create an ImageColumn for Filament tables that resolves legacy and uploaded media.
     */
    public static function tableColumn(string $name = 'image', ?string $label = null): ImageColumn
    {
        $column = ImageColumn::make($name)
            ->getStateUsing(function ($record) use ($name) {
                $val = $record?->{$name};
                return $val ? media_url($val) : null;
            });

        if ($label) {
            $column->label($label);
        }

        return $column;
    }
}
