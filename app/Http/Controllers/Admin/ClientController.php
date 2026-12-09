<?php

namespace App\Http\Controllers\Admin;

use App\Models\Client;

class ClientController extends ResourceController
{
    protected function model(): string { return Client::class; }
    protected function route(): string { return 'clients'; }
    protected function label(): string { return 'Klien'; }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama klien', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'logo', 'label' => 'Logo (PNG/WebP/JPG, latar transparan lebih baik)', 'type' => 'image', 'width' => 600],
            ['name' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'rules' => ['required', 'integer', 'between:0,9999']],
            ['name' => 'active', 'label' => 'Tampilkan', 'type' => 'bool'],
        ];
    }

    protected function columns(): array
    {
        return ['Urutan' => fn ($m) => $m->sort, 'Nama' => fn ($m) => $m->name, 'Logo' => fn ($m) => $m->logo ? 'Ya' : 'Belum', 'Status' => fn ($m) => $m->active ? 'Tampil' : 'Disembunyikan'];
    }
}
