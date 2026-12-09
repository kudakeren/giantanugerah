<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const STATUSES = ['new', 'contacted', 'quoted', 'closed'];

    protected $fillable = ['name', 'company', 'email', 'phone', 'notes', 'items', 'locale', 'status', 'ip_hash'];

    protected $casts = ['items' => 'array'];
}
