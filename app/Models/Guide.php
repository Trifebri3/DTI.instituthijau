<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = [
        'digital_service_id', 'category', 'title', 'slug', 'format',
        'summary', 'content', 'pdf_path', 'pdf_url', 'video_url',
        'views_count', 'is_popular', 'is_active',
    ];

    protected function casts(): array
    {
        return ['views_count' => 'integer', 'is_popular' => 'boolean', 'is_active' => 'boolean'];
    }

    public function service()
    {
        return $this->belongsTo(DigitalService::class, 'digital_service_id');
    }
}
