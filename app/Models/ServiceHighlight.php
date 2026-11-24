<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ServiceHighlight extends Model
{
    use HasTranslations;

    protected $fillable = [
        'service_id',
        'icon',
        'title',
        'description',
        'sort_order',
    ];

    public $translatable = ['title', 'description'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
