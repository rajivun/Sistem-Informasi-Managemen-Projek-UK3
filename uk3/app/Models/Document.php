<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Document extends Model {
    protected $guarded = [];
    const STATUS = ['review_bph' => 'Menunggu BPH Inti', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
    // nilai tersimpan => label tampilan (nilai tersimpan dipertahankan agar cocok dengan data lama)
    const TYPES = ['surat' => 'Surat', 'proposal' => 'Proposal', 'RAB' => 'RAB', 'LPJ' => 'LPJ', 'notulen' => 'Notulen',
                   'hasil_sidang' => 'Hasil Sidang', 'aturan' => 'Aturan', 'template' => 'Template'];
    const DEPTS = ['Kepemimpinan', 'Senrek', 'Pensosmas', 'Diapers', 'Kominfo', 'Kerohanian'];
    static function make(array $a) {
        $d = static::create($a + ['code' => 'tmp' . uniqid()]);
        $d->update(['code' => 'UK3-' . date('Y') . '-' . str_pad($d->id, 3, '0', STR_PAD_LEFT) . '-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(4))]);
        return $d;
    }
    function uploader() { return $this->belongsTo(User::class, 'uploader_id'); }
    function typeLabel() { return self::TYPES[$this->type] ?? $this->type; }
    function statusLabel() { return self::STATUS[$this->status] ?? $this->status; }
}
