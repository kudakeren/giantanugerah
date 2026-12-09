<div class="card scroll"><table>
  <thead><tr><th>Tanggal</th><th>Nama</th><th>Perusahaan</th><th>Item</th><th>Status</th><th></th></tr></thead>
  <tbody>
  @forelse ($items as $i)
    <tr><td>{{ $i->created_at?->format('d M Y H:i') }}</td><td>{{ $i->name }}</td><td>{{ $i->company }}</td><td>{{ count($i->items ?? []) }}</td>
    <td><span class="tag s-{{ $i->status }}">{{ $i->status }}</span></td>
    <td class="act"><a class="btn ghost sm" href="{{ route('admin.inquiries.show', $i->id) }}">Lihat</a></td></tr>
  @empty<tr><td colspan="6" class="muted">Belum ada permintaan.</td></tr>@endforelse
  </tbody></table></div>
