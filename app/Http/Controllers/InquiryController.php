<?php

namespace App\Http\Controllers;

use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: real visitors never see or fill this field.
        if (filled($request->input('website'))) {
            return redirect(lroute('contact'))->with('inquiry_ok', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\-\s.]{6,40}$/'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'items' => ['nullable', 'string', 'max:20000'],
        ]);

        $items = $this->cleanItems($data['items'] ?? null);
        if ($items === false) {
            return back()->withInput()->withErrors(['items' => __('validation.array', ['attribute' => __('validation.attributes.items')])]);
        }

        $clean = fn (?string $v) => $v === null ? null : trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '');

        $inquiry = Inquiry::create([
            'name' => $clean($data['name']),
            'company' => $clean($data['company']),
            'email' => $clean($data['email']),
            'phone' => $clean($data['phone']),
            'notes' => $clean($data['notes'] ?? null),
            'items' => $items,
            'locale' => app()->getLocale(),
            'status' => 'new',
            'ip_hash' => hash_hmac('sha256', (string) $request->ip(), (string) config('app.key')),
        ]);

        $to = Setting::get('notify_email') ?: config('mail.admin_address');
        if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($to)->send(new InquiryReceived($inquiry));
            } catch (\Throwable $e) {
                report($e); // the inquiry is already saved; a mail failure must not lose it
            }
        }

        return redirect(lroute('contact'))->with('inquiry_ok', true);
    }

    /** @return array<int, array{name:string,brand:string,qty:int,unit:string}>|false */
    private function cleanItems(?string $json): array|false
    {
        if ($json === null || trim($json) === '') {
            return [];
        }
        $raw = json_decode($json, true);
        if (! is_array($raw) || ! array_is_list($raw) || count($raw) > 40) {
            return false;
        }

        $out = [];
        foreach ($raw as $row) {
            if (! is_array($row)) {
                return false;
            }
            $name = trim((string) ($row['name'] ?? ''));
            $brand = trim((string) ($row['brand'] ?? ''));
            $unit = trim((string) ($row['unit'] ?? 'unit'));
            $qty = filter_var($row['qty'] ?? 1, FILTER_VALIDATE_INT);
            if ($name === '' || mb_strlen($name) > 160 || mb_strlen($brand) > 60 || mb_strlen($unit) > 20 || $qty === false || $qty < 1 || $qty > 9999) {
                return false;
            }
            $strip = fn (string $s) => preg_replace('/[\x00-\x1F\x7F]/u', '', $s) ?? '';
            $out[] = ['name' => $strip($name), 'brand' => $strip($brand), 'qty' => $qty, 'unit' => $strip($unit) ?: 'unit'];
        }

        return $out;
    }
}
