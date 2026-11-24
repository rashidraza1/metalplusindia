<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ServiceSpec extends Model
{
    use HasTranslations;

    protected $fillable = [
        'service_id',
        'label',
        'value',
        'sort_order',
    ];

    public $translatable = ['label', 'value'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
