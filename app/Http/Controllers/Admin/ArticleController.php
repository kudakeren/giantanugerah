<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ArticleController extends ResourceController
{
    protected function model(): string { return Article::class; }
    protected function route(): string { return 'articles'; }
    protected function label(): string { return 'Artikel'; }

    protected function query()
    {
        return Article::query()->orderByDesc('published_at')->orderByDesc('id');
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title_id', 'label' => 'Judul (Indonesia)', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
            ['name' => 'title_en', 'label' => 'Judul (English)', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
            ['name' => 'slug', 'label' => 'Alamat halaman (slug)', 'type' => 'text', 'hint' => 'Kosongkan untuk dibuat otomatis dari judul.', 'rules' => ['nullable', 'string', 'max:120']],
            ['name' => 'excerpt_id', 'label' => 'Ringkasan (Indonesia)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'excerpt_en', 'label' => 'Ringkasan (English)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'body_id', 'label' => 'Isi artikel (Indonesia), format Markdown', 'type' => 'markdown', 'rules' => ['required', 'string', 'max:60000']],
            ['name' => 'body_en', 'label' => 'Isi artikel (English), format Markdown', 'type' => 'markdown', 'rules' => ['required', 'string', 'max:60000']],
            ['name' => 'image', 'label' => 'Gambar sampul (16:9)', 'type' => 'image', 'width' => 1600],
            ['name' => 'published_at', 'label' => 'Tanggal terbit', 'type' => 'date', 'rules' => ['required', 'date']],
            ['name' => 'active', 'label' => 'Tampilkan', 'type' => 'bool'],
        ];
    }

    protected function rulesFor(?Model $item): array
    {
        return ['slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('articles', 'slug')->ignore($item?->id)]];
    }

    protected function prepare(array $attrs, ?Model $item): array
    {
        $attrs['slug'] = $attrs['slug'] ?: $this->slugFrom($attrs['title_id'], 'articles', $item?->id);

        return $attrs;
    }

    protected function columns(): array
    {
        return [
            'Terbit' => fn ($m) => $m->published_at?->format('d M Y') ?? '-',
            'Judul' => fn ($m) => $m->title_id,
            'Status' => fn ($m) => $m->active ? 'Tampil' : 'Disembunyikan',
        ];
    }
}
