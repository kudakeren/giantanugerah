<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use Localized;

    protected $fillable = ['title_id', 'title_en', 'text_id', 'text_en', 'sort', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function scopeVisible($q)
    {
        return $q->where('active', true)->orderBy('sort')->orderBy('id');
    }
}
