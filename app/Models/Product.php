<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use Localized;

    protected $fillable = ['brand_id', 'name_id', 'name_en', 'summary_id', 'summary_en', 'image', 'sort', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}
