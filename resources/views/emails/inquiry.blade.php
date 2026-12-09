Permintaan penawaran baru (#{{ $inquiry->id }})

Nama        : {{ $inquiry->name }}
Perusahaan  : {{ $inquiry->company }}
Email       : {{ $inquiry->email }}
WhatsApp    : {{ $inquiry->phone }}
Bahasa      : {{ strtoupper($inquiry->locale) }}

Daftar kebutuhan:
@forelse (($inquiry->items ?? []) as $it)
- {{ $it['name'] }} ({{ $it['brand'] }}): {{ $it['qty'] }} {{ $it['unit'] }}
@empty
(kosong)
@endforelse

Catatan:
{{ $inquiry->notes ?: '-' }}

Buka di admin: {{ route('admin.inquiries.show', $inquiry) }}
