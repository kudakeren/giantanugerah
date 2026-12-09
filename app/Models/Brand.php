<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use Localized;

    protected $fillable = ['slug', 'name', 'category_id', 'category_en', 'intro_id', 'intro_en', 'image', 'sort', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->where('active', true)->orderBy('sort')->orderBy('id');
    }

    public function scopeVisible($q)
    {
        return $q->where('active', true)->orderBy('sort')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
