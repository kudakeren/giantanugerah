<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use Localized;

    protected $fillable = ['title_id', 'title_en', 'text_id', 'text_en', 'cta_id', 'cta_en', 'cta_url', 'caption', 'image', 'sort', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function scopeVisible($q)
    {
        return $q->where('active', true)->orderBy('sort')->orderBy('id');
    }
}
