@if (auth()->user()->role == 'bph' && $d->status == 'review_bph')
<form method="post" action="/arsip/{{ $d->id }}/review" class="inline">@csrf
  <input name="note" placeholder="Alasan (wajib jika menolak)" aria-label="Catatan">
  <button name="action" value="approve" class="btn sm">Setujui</button>
  <button name="action" value="reject" class="btn sm ghost">Tolak</button>
</form>
@endif
