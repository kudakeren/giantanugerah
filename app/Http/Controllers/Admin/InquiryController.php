<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $q = Inquiry::query()->latest('id');
        $status = $request->query('status');
        if (is_string($status) && in_array($status, Inquiry::STATUSES, true)) {
            $q->where('status', $status);
        }
        $term = trim((string) $request->query('q', ''));
        if ($term !== '' && mb_strlen($term) <= 100) {
            // Bound parameters only; LIKE wildcards in the term are escaped so they match literally.
            $like = '%'.addcslashes($term, '%_\\').'%';
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('company', 'like', $like)->orWhere('email', 'like', $like));
        }

        return view('admin.inquiries.index', ['items' => $q->paginate(20)->withQueryString(), 'status' => $status, 'term' => $term]);
    }

    public function show(string $id)
    {
        return view('admin.inquiries.show', ['i' => Inquiry::findOrFail((int) $id)]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', Inquiry::STATUSES)]]);
        Inquiry::findOrFail((int) $id)->update(['status' => $data['status']]);

        return back()->with('ok', 'Status diperbarui.');
    }

    public function destroy(string $id)
    {
        Inquiry::findOrFail((int) $id)->delete();

        return redirect()->route('admin.inquiries.index')->with('ok', 'Dihapus.');
    }

    public function export(): StreamedResponse
    {
        // Spreadsheet apps run cells that start with = + - @ as formulas: prefix them with an apostrophe.
        $safe = function ($v): string {
            $v = (string) $v;
            $v = str_replace(["\r", "\n"], ' ', $v);

            return preg_match('/^[=+\-@\t]/', $v) ? "'".$v : $v;
        };

        return response()->streamDownload(function () use ($safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tanggal', 'Nama', 'Perusahaan', 'Email', 'WhatsApp', 'Bahasa', 'Status', 'Daftar kebutuhan', 'Catatan']);
            Inquiry::query()->orderBy('id')->chunk(200, function ($rows) use ($out, $safe) {
                foreach ($rows as $r) {
                    $items = collect($r->items ?? [])->map(fn ($i) => "{$i['name']} ({$i['brand']}) x{$i['qty']}")->implode('; ');
                    fputcsv($out, [$r->id, $r->created_at?->format('Y-m-d H:i'), $safe($r->name), $safe($r->company), $safe($r->email), $safe($r->phone), $r->locale, $r->status, $safe($items), $safe($r->notes)]);
                }
            });
            fclose($out);
        }, 'permintaan-penawaran-'.date('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
