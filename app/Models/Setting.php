<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'company_name' => 'Giant Anugerah',
        'founded_year' => '',
        'address' => '[ALAMAT KANTOR]',
        'phone' => '',
        'email' => '',
        'whatsapp' => '',
        'hours_id' => 'Senin sampai Jumat, 08.00 sampai 17.00 WIB',
        'hours_en' => 'Monday to Friday, 08:00 to 17:00 WIB',
        'nib' => '[NOMOR NIB]',
        'notify_email' => '',
    ];

    public static function all_(): array
    {
        return Cache::remember('settings.all', 600, function () {
            try {
                return array_merge(self::DEFAULTS, self::query()->pluck('value', 'key')->map(fn ($v) => $v ?? '')->all());
            } catch (\Throwable) {
                return self::DEFAULTS;
            }
        });
    }

    public static function get(string $key, string $default = ''): string
    {
        return (string) (self::all_()[$key] ?? $default);
    }

    public static function put(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings.all');
    }
}
