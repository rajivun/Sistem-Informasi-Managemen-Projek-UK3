<?php
namespace Database\Seeders;
use App\Models\{User, Document, Task, Item};
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Nama hanya contoh (disamarkan). Ganti sesuai kebutuhan demo.
        User::create(['name' => 'Pengurus BPH (Contoh)', 'email' => 'bph@uk3.test', 'password' => 'password', 'role' => 'bph']);
        $koor = User::create(['name' => 'Koordinator Humas (Contoh)', 'email' => 'koor@uk3.test', 'password' => 'password', 'role' => 'menengah', 'department' => 'Humas']);
        $pan = User::create(['name' => 'Panitia Natal (Contoh)', 'email' => 'panitia@uk3.test', 'password' => 'password', 'role' => 'operasional', 'department' => 'Humas']);
        $sek = User::create(['name' => 'Sekretaris (Contoh)', 'email' => 'sekretaris@uk3.test', 'password' => 'password', 'role' => 'menengah', 'department' => 'Kesekretariatan']);

        Document::make(['title' => 'Proposal Natal Bersama 2026', 'type' => 'proposal', 'department' => 'Humas', 'uploader_id' => $pan->id, 'status' => 'review_koor']);
        Document::make(['title' => 'RAB Retret Kaderisasi', 'type' => 'RAB', 'department' => 'Kaderisasi', 'uploader_id' => $sek->id, 'status' => 'review_bph']);
        Document::make(['title' => 'Surat Undangan Natal FT', 'type' => 'surat', 'sender' => 'BEM Fakultas Teknik', 'contact' => '0812xxxxxxx', 'status' => 'approved']);
        Document::make(['title' => 'LPJ Misa Awal Semester', 'type' => 'LPJ', 'department' => 'Liturgi', 'uploader_id' => $pan->id, 'status' => 'approved']);
        Document::make(['title' => 'Notulen Sidang Umum 2025', 'type' => 'notulen', 'department' => 'Kesekretariatan', 'uploader_id' => $sek->id, 'status' => 'approved']);
        Document::make(['title' => 'Template Surat Permohonan Izin', 'type' => 'template', 'department' => 'Kesekretariatan', 'uploader_id' => $sek->id, 'status' => 'approved']);
        Document::make(['title' => 'Proposal Bakti Sosial', 'type' => 'proposal', 'department' => 'Sosial', 'uploader_id' => $pan->id, 'status' => 'rejected', 'note' => 'RAB belum dilampirkan.']);

        $t = Carbon::today();
        foreach ([
            ['Natal Bersama 2026', 'Humas', 'Menyusun proposal', $pan, 0, 5, 'done'],
            ['Natal Bersama 2026', 'Humas', 'Mengurus perizinan tempat', $pan, 4, 12, 'progress'],
            ['Natal Bersama 2026', 'Liturgi', 'Latihan paduan suara', $koor, 8, 25, 'progress'],
            ['Natal Bersama 2026', 'Kesekretariatan', 'Menyebar surat undangan', $sek, 10, 16, 'todo'],
            ['Retret Kaderisasi', 'Kaderisasi', 'Menyusun rundown', $koor, 2, 9, 'done'],
            ['Retret Kaderisasi', 'Kaderisasi', 'Survei lokasi retret', $pan, 12, 20, 'todo'],
        ] as [$e, $d, $ti, $p, $s, $du, $st])
            Task::create(['event' => $e, 'department' => $d, 'title' => $ti, 'pic_id' => $p->id, 'start_date' => $t->copy()->addDays($s), 'due_date' => $t->copy()->addDays($du), 'status' => $st]);

        foreach ([['Salib altar', 'Liturgi', 2, 'Baik', 'Sekretariat'], ['Proyektor', 'Perlengkapan', 1, 'Baik', 'Sekretariat'], ['Sound system portabel', 'Perlengkapan', 1, 'Perlu servis', 'Gudang'],
                  ['Buku Madah Bakti', 'Liturgi', 30, 'Baik', 'Lemari A'], ['Tenda lipat', 'Perlengkapan', 3, 'Baik', 'Gudang']] as [$n, $c, $q, $k, $l])
            Item::create(['name' => $n, 'category' => $c, 'qty' => $q, 'condition' => $k, 'location' => $l]);
    }
}
