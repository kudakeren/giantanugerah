<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Generic, declarative CRUD. Only fields declared in fields() are ever read from the request
 * (no mass assignment), every field is validated, and images are re-encoded before being stored.
 */
abstract class ResourceController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** Route name prefix, e.g. "slides". */
    abstract protected function route(): string;

    abstract protected function label(): string;

    /** @return array<int, array{name:string,label:string,type:string,rules?:mixed,hint?:string,options?:array,width?:int}> */
    abstract protected function fields(): array;

    /** @return array<string, callable> label => fn(Model): string */
    abstract protected function columns(): array;

    protected function query()
    {
        return $this->model()::query()->orderBy('sort')->orderBy('id');
    }

    protected function rulesFor(?Model $item): array
    {
        return [];
    }

    protected function prepare(array $attrs, ?Model $item): array
    {
        return $attrs;
    }

    protected function formData(): array
    {
        return [];
    }

    public function index()
    {
        return view('admin.index', [
            'items' => $this->query()->paginate(20),
            'title' => $this->label(),
            'route' => $this->route(),
            'columns' => $this->columns(),
        ]);
    }

    public function create()
    {
        return $this->form(new ($this->model())());
    }

    public function edit(string $id)
    {
        return $this->form($this->model()::query()->findOrFail((int) $id));
    }

    private function form(Model $item)
    {
        return view('admin.form', [
            'item' => $item,
            'fields' => $this->fields(),
            'title' => $this->label(),
            'route' => $this->route(),
        ] + $this->formData());
    }

    public function store(Request $request)
    {
        $item = new ($this->model())();
        $this->save($request, $item);

        return redirect()->route('admin.'.$this->route().'.index')->with('ok', 'Tersimpan.');
    }

    public function update(Request $request, string $id)
    {
        $item = $this->model()::query()->findOrFail((int) $id);
        $this->save($request, $item);

        return redirect()->route('admin.'.$this->route().'.index')->with('ok', 'Perubahan tersimpan.');
    }

    public function destroy(string $id)
    {
        $item = $this->model()::query()->findOrFail((int) $id);
        foreach ($this->fields() as $f) {
            if ($f['type'] === 'image') {
                ImageStore::delete($item->{$f['name']});
            }
        }
        $item->delete();

        return redirect()->route('admin.'.$this->route().'.index')->with('ok', 'Dihapus.');
    }

    private function save(Request $request, Model $item): void
    {
        $rules = [];
        foreach ($this->fields() as $f) {
            $rule = $f['rules'] ?? ($f['type'] === 'image' ? ['nullable'] : ['nullable', 'string', 'max:255']);
            if ($f['type'] === 'image') {
                $rule = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
            } elseif ($f['type'] === 'bool') {
                $rule = ['sometimes', 'boolean'];
            } elseif ($f['type'] === 'select' && ! isset($f['rules'])) {
                $rule = ['required', 'in:'.implode(',', array_keys($f['options'] ?? []))];
            }
            $rules[$f['name']] = $rule;
        }
        foreach ($this->rulesFor($item->exists ? $item : null) as $k => $v) {
            $rules[$k] = $v;
        }

        $request->validate($rules);

        $attrs = [];
        foreach ($this->fields() as $f) {
            $name = $f['name'];
            switch ($f['type']) {
                case 'bool':
                    $attrs[$name] = $request->boolean($name);
                    break;
                case 'number':
                    $attrs[$name] = (int) $request->input($name, 0);
                    break;
                case 'image':
                    $current = $item->{$name} ?? null;
                    if ($request->boolean('remove_'.$name)) {
                        ImageStore::delete($current);
                        $attrs[$name] = null;
                    }
                    if ($request->hasFile($name)) {
                        try {
                            $new = ImageStore::store($request->file($name), 'uploads', $f['width'] ?? 1920);
                        } catch (RuntimeException $e) {
                            abort(422, $e->getMessage());
                        }
                        ImageStore::delete($current);
                        $attrs[$name] = $new;
                    }
                    break;
                default:
                    $v = $request->input($name);
                    $attrs[$name] = is_string($v) ? trim($v) : $v;
                    if ($attrs[$name] === '') {
                        $attrs[$name] = null; // required fields were already validated as non-empty
                    }
            }
        }

        $item->fill($this->prepare($attrs, $item->exists ? $item : null))->save();
    }

    protected function slugFrom(string $text, string $table, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $n = 2;
        while (DB::table($table)->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
