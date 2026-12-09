<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'logo', 'sort', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function scopeVisible($q)
    {
        return $q->where('active', true)->orderBy('sort')->orderBy('id');
    }
}
