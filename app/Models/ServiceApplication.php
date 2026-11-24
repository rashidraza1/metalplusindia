<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ServiceApplication extends Model
{
    use HasTranslations;

    protected $fillable = [
        'service_id',
        'text',
        'sort_order',
    ];

    public $translatable = ['text'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
