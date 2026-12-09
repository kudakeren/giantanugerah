<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ImageStore;
use Illuminate\Http\Request;
use RuntimeException;

class SettingController extends Controller
{
    /** key => [label, type, rules] */
    private function schema(): array
    {
        return [
            'address' => ['Alamat kantor', 'textarea', ['nullable', 'string', 'max:400']],
            'phone' => ['Telepon', 'text', ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-\s.]{6,40}$/']],
            'email' => ['Email publik', 'text', ['nullable', 'email', 'max:190']],
            'whatsapp' => ['Nomor WhatsApp (format 62812...)', 'text', ['nullable', 'string', 'max:20', 'regex:/^[0-9+\s\-]{8,20}$/']],
            'notify_email' => ['Email penerima notifikasi permintaan penawaran', 'text', ['nullable', 'email', 'max:190']],
            'hours_id' => ['Jam kerja (Indonesia)', 'text', ['nullable', 'string', 'max:120']],
            'hours_en' => ['Jam kerja (English)', 'text', ['nullable', 'string', 'max:120']],
            'founded_year' => ['Tahun berdiri (kosongkan untuk teks "lebih dari 10 tahun")', 'text', ['nullable', 'regex:/^(19|20)\d{2}$/']],
            'nib' => ['Nomor NIB', 'text', ['nullable', 'string', 'max:60']],
            'services_image' => ['Foto bagian Managed Services', 'image', null],
            'about_image' => ['Foto halaman Tentang kami', 'image', null],
        ];
    }

    public function edit()
    {
        return view('admin.settings', ['schema' => $this->schema(), 'values' => Setting::all_()]);
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach ($this->schema() as $key => [, $type, $r]) {
            $rules[$key] = $type === 'image' ? ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'] : $r;
        }
        $request->validate($rules);

        foreach ($this->schema() as $key => [, $type]) {
            if ($type === 'image') {
                $current = Setting::get($key);
                if ($request->boolean('remove_'.$key)) {
                    ImageStore::delete($current);
                    Setting::put($key, null);
                }
                if ($request->hasFile($key)) {
                    try {
                        $new = ImageStore::store($request->file($key), 'uploads', 1600);
                    } catch (RuntimeException $e) {
                        abort(422, $e->getMessage());
                    }
                    ImageStore::delete($current);
                    Setting::put($key, $new);
                }
                continue;
            }
            Setting::put($key, trim((string) $request->input($key, '')));
        }

        return redirect()->route('admin.settings')->with('ok', 'Pengaturan tersimpan.');
    }
}
