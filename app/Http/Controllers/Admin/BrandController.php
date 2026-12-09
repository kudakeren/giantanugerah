<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class BrandController extends ResourceController
{
    protected function model(): string { return Brand::class; }
    protected function route(): string { return 'brands'; }
    protected function label(): string { return 'Brand'; }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama brand', 'type' => 'text', 'rules' => ['required', 'string', 'max:80']],
            ['name' => 'slug', 'label' => 'Alamat halaman (slug)', 'type' => 'text', 'hint' => 'Huruf kecil, angka, tanda minus. Kosongkan untuk dibuat otomatis.', 'rules' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/']],
            ['name' => 'category_id', 'label' => 'Kategori singkat (Indonesia)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
            ['name' => 'category_en', 'label' => 'Kategori singkat (English)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
            ['name' => 'intro_id', 'label' => 'Pengantar (Indonesia)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:600']],
            ['name' => 'intro_en', 'label' => 'Pengantar (English)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:600']],
            ['name' => 'image', 'label' => 'Foto brand (4:3)', 'type' => 'image', 'width' => 1600],
            ['name' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'rules' => ['required', 'integer', 'between:0,9999']],
            ['name' => 'active', 'label' => 'Tampilkan', 'type' => 'bool'],
        ];
    }

    protected function rulesFor(?Model $item): array
    {
        return ['slug' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('brands', 'slug')->ignore($item?->id)]];
    }

    protected function prepare(array $attrs, ?Model $item): array
    {
        $attrs['slug'] = $attrs['slug'] ?: $this->slugFrom($attrs['name'], 'brands', $item?->id);

        return $attrs;
    }

    protected function columns(): array
    {
        return [
            'Urutan' => fn ($m) => $m->sort,
            'Brand' => fn ($m) => $m->name,
            'Produk' => fn ($m) => (string) $m->products()->count(),
            'Status' => fn ($m) => $m->active ? 'Tampil' : 'Disembunyikan',
        ];
    }
}
