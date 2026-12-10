<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalService extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'short_description', 'functions',
        'target_users', 'access_requirements', 'app_url',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function guides()
    {
        return $this->hasMany(Guide::class)->where('is_active', true);
    }
}
