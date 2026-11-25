<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Document extends Model {
    protected $guarded = [];
    const STATUS = ['review_koor' => 'Menunggu Koordinator', 'review_bph' => 'Menunggu BPH Inti', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
    const TYPES = ['surat', 'proposal', 'RAB', 'LPJ', 'notulen', 'hasil_sidang', 'aturan', 'template'];
    const ARCHIVE = ['notulen', 'hasil_sidang', 'aturan', 'template']; // arsip: langsung tersimpan tanpa ACC
    const DEPTS = ['Liturgi', 'Kaderisasi', 'Humas', 'Sosial', 'Kesekretariatan'];
    static function make(array $a) {
        $d = static::create($a + ['code' => 'tmp' . uniqid()]);
        $d->update(['code' => 'UK3-' . date('Y') . '-' . str_pad($d->id, 3, '0', STR_PAD_LEFT)]);
        return $d;
    }
    function uploader() { return $this->belongsTo(User::class, 'uploader_id'); }
}
