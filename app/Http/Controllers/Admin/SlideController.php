<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slide;

class SlideController extends ResourceController
{
    protected function model(): string { return Slide::class; }
    protected function route(): string { return 'slides'; }
    protected function label(): string { return 'Slide beranda'; }

    protected function fields(): array
    {
        return [
            ['name' => 'title_id', 'label' => 'Judul (Indonesia)', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
            ['name' => 'title_en', 'label' => 'Judul (English)', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
            ['name' => 'text_id', 'label' => 'Teks pendek (Indonesia)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'text_en', 'label' => 'Teks pendek (English)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'cta_id', 'label' => 'Label tombol (Indonesia)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
            ['name' => 'cta_en', 'label' => 'Label tombol (English)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
            ['name' => 'cta_url', 'label' => 'Tujuan tombol', 'type' => 'text', 'hint' => 'Contoh: /products/apple atau /contact (tanpa /id atau /en), atau alamat https lengkap.',
                'rules' => ['nullable', 'string', 'max:190', 'regex:#^(/(?!/)[A-Za-z0-9/_\-\#?=&.]*|https?://[^\s<>"\']+)$#']],
            ['name' => 'image', 'label' => 'Gambar latar (disarankan 1920x900, JPG/PNG/WebP)', 'type' => 'image', 'width' => 2200],
            ['name' => 'caption', 'label' => 'Keterangan placeholder (hanya tampil bila belum ada gambar)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
            ['name' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'rules' => ['required', 'integer', 'between:0,9999']],
            ['name' => 'active', 'label' => 'Tampilkan', 'type' => 'bool'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Urutan' => fn ($m) => $m->sort,
            'Judul' => fn ($m) => $m->title_id,
            'Gambar' => fn ($m) => $m->image ? 'Ya' : 'Placeholder',
            'Status' => fn ($m) => $m->active ? 'Tampil' : 'Disembunyikan',
        ];
    }
}
