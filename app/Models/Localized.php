<?php

namespace App\Models;

/**
 * Locale helper for models that store *_id / *_en columns.
 */
trait Localized
{
    public function tr(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->{$field.'_'.$locale} ?? null;

        return ($value !== null && $value !== '') ? $value : ($this->{$field.'_id'} ?? null);
    }
}
