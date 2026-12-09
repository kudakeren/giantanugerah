<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;

class ServiceController extends ResourceController
{
    protected function model(): string { return Service::class; }
    protected function route(): string { return 'services'; }
    protected function label(): string { return 'Layanan Managed Services'; }

    protected function fields(): array
    {
        return [
            ['name' => 'title_id', 'label' => 'Judul (Indonesia)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'title_en', 'label' => 'Judul (English)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'text_id', 'label' => 'Keterangan (Indonesia)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'text_en', 'label' => 'Keterangan (English)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'rules' => ['required', 'integer', 'between:0,9999']],
            ['name' => 'active', 'label' => 'Tampilkan', 'type' => 'bool'],
        ];
    }

    protected function columns(): array
    {
        return ['Urutan' => fn ($m) => $m->sort, 'Judul' => fn ($m) => $m->title_id, 'Status' => fn ($m) => $m->active ? 'Tampil' : 'Disembunyikan'];
    }
}
