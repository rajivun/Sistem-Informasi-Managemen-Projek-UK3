@php $u = auth()->user(); $can = ($u->role == 'menengah' && $d->status == 'review_koor' && (!$u->department || $u->department == $d->department)) || ($u->role == 'bph' && $d->status == 'review_bph'); @endphp
@if ($can)
<form method="post" action="/dokumen/{{ $d->id }}/review" class="inline">@csrf
  <input name="note" placeholder="Catatan (opsional)" aria-label="Catatan">
  <button name="action" value="approve" class="btn sm">ACC</button>
  <button name="action" value="reject" class="btn sm ghost">Tolak</button>
</form>
@endif
