<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\Product;

class ProductController extends ResourceController
{
    protected function model(): string { return Product::class; }
    protected function route(): string { return 'products'; }
    protected function label(): string { return 'Produk'; }

    protected function query()
    {
        return Product::query()->with('brand')->orderBy('brand_id')->orderBy('sort')->orderBy('id');
    }

    protected function fields(): array
    {
        return [
            ['name' => 'brand_id', 'label' => 'Brand', 'type' => 'select', 'options' => Brand::query()->orderBy('sort')->pluck('name', 'id')->all()],
            ['name' => 'name_id', 'label' => 'Nama (Indonesia)', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
            ['name' => 'name_en', 'label' => 'Nama (English)', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
            ['name' => 'summary_id', 'label' => 'Keterangan (Indonesia)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500']],
            ['name' => 'summary_en', 'label' => 'Keterangan (English)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500']],
            ['name' => 'image', 'label' => 'Foto produk (4:3, latar polos)', 'type' => 'image', 'width' => 1400],
            ['name' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'rules' => ['required', 'integer', 'between:0,9999']],
            ['name' => 'active', 'label' => 'Tampilkan', 'type' => 'bool'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Brand' => fn ($m) => $m->brand?->name ?? '-',
            'Urutan' => fn ($m) => $m->sort,
            'Nama' => fn ($m) => $m->name_id,
            'Status' => fn ($m) => $m->active ? 'Tampil' : 'Disembunyikan',
        ];
    }
}
