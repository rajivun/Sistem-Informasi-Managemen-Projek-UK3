<?php
namespace Tests\Feature;

use App\Models\{Document, Item, Loan, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Uk3RevisiTest extends TestCase {
    use RefreshDatabase;

    private function u(string $role) { return User::create(['name' => ucfirst($role), 'email' => "$role@t.test", 'password' => 'password', 'role' => $role]); }
    private function upload(string $type = 'proposal', string $dept = 'Kominfo') { return ['title' => 'Proposal', 'type' => $type, 'department' => $dept, 'file' => UploadedFile::fake()->create('a.pdf', 100, 'application/pdf')]; }
    private function doc(string $status, array $x = []) { return Document::make($x + ['title' => 'D', 'type' => 'surat', 'department' => 'Senrek', 'status' => $status]); }

    // ---- Autentikasi
    public function test_login_logout_dan_penolakan_role(): void {
        $this->u('bph'); $this->u('staf'); User::create(['name' => 'Lama', 'email' => 'lama@t.test', 'password' => 'password', 'role' => 'menengah']);
        $this->post('/login', ['email' => 'bph@t.test', 'password' => 'password', 'role' => 'bph'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'bph@t.test')->first());
        $this->post('/logout')->assertRedirect('/'); $this->assertGuest();
        $this->post('/login', ['email' => 'staf@t.test', 'password' => 'password', 'role' => 'staf'])->assertRedirect('/dashboard');
        $this->post('/logout');
        $this->post('/login', ['email' => 'staf@t.test', 'password' => 'password', 'role' => 'bph'])->assertSessionHasErrors('email'); // peran tidak cocok
        $this->assertGuest();
        $this->post('/login', ['email' => 'bph@t.test', 'password' => 'salah', 'role' => 'bph'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'lama@t.test', 'password' => 'password', 'role' => 'menengah'])->assertSessionHasErrors('role');
        $this->post('/login', ['email' => 'lama@t.test', 'password' => 'password', 'role' => 'bph'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs(User::where('email', 'lama@t.test')->first())->get('/dashboard')->assertRedirect('/login');
    }

    public function test_halaman_wajib_login(): void {
        foreach (['/dashboard', '/dokumen', '/arsip', '/inventory'] as $url) $this->get($url)->assertRedirect('/login');
    }

    // ---- Dokumen dan arsip
    public function test_dokumen_staf_menunggu_dan_bph_langsung_disetujui(): void {
        Storage::fake('local');
        $this->actingAs($this->u('staf'))->post('/dokumen', $this->upload())->assertSessionHasNoErrors();
        $this->assertSame('review_bph', Document::first()->status);
        $this->actingAs($this->u('bph'))->post('/dokumen', $this->upload());
        $d = Document::latest('id')->first();
        $this->assertSame(['approved', 'Disetujui'], [$d->status, $d->note]);
    }

    public function test_semua_jenis_dokumen_dan_enam_departemen_bisa_diajukan(): void {
        Storage::fake('local'); $this->actingAs($this->u('staf'));
        foreach (array_keys(Document::TYPES) as $t) $this->post('/dokumen', $this->upload($t))->assertSessionHasNoErrors();
        foreach (Document::DEPTS as $dp) $this->post('/dokumen', $this->upload('surat', $dp))->assertSessionHasNoErrors();
        $this->post('/dokumen', $this->upload('surat', 'Humas'))->assertSessionHasErrors('department');
        $this->assertSame(14, Document::count());
        $this->get('/arsip?type=hasil_sidang')->assertOk()->assertSee('Hasil Sidang');
        $this->get('/arsip?department=Diapers')->assertOk();
        $this->get('/dokumen')->assertOk()->assertSee('Kepemimpinan')->assertSee('Kerohanian');
    }

    public function test_staf_tidak_bisa_menyetujui_menolak_atau_menghapus(): void {
        $d = $this->doc('review_bph'); $this->actingAs($this->u('staf'));
        $this->post("/arsip/{$d->id}/review", ['action' => 'approve'])->assertForbidden();
        $this->post("/arsip/{$d->id}/review", ['action' => 'reject', 'note' => 'x'])->assertForbidden();
        $this->delete("/arsip/{$d->id}")->assertForbidden();
        $this->get('/arsip')->assertOk(); $this->get("/arsip/{$d->id}")->assertOk();
        $this->assertSame('review_bph', $d->fresh()->status);
    }

    public function test_bph_menyetujui_menolak_dengan_alasan_dan_menghapus(): void {
        $a = $this->doc('review_bph'); $b = $this->doc('review_bph'); $this->actingAs($this->u('bph'));
        $this->post("/arsip/{$a->id}/review", ['action' => 'approve']);
        $this->assertSame('approved', $a->fresh()->status);
        $this->post("/arsip/{$b->id}/review", ['action' => 'reject', 'note' => ''])->assertSessionHasErrors('note'); // alasan wajib
        $this->assertSame('review_bph', $b->fresh()->status);
        $this->post("/arsip/{$b->id}/review", ['action' => 'reject', 'note' => 'RAB kurang']);
        $this->assertSame(['rejected', 'RAB kurang'], [$b->fresh()->status, $b->fresh()->note]);
        $this->get('/arsip')->assertOk()->assertSee('Ditolak');
        $this->get("/arsip/{$b->id}")->assertOk()->assertSee('RAB kurang');
        $this->post("/arsip/{$a->id}/review", ['action' => 'reject', 'note' => 'x'])->assertSessionHasErrors('doc'); // sudah diperiksa
        $this->delete("/arsip/{$a->id}")->assertRedirect('/arsip');
        $this->assertNull(Document::find($a->id)); $this->assertNotNull(Document::find($b->id));
    }

    public function test_berkas_hanya_untuk_yang_login(): void {
        Storage::fake('local'); Storage::disk('local')->put('documents/x.pdf', '%PDF-1.4');
        $d = $this->doc('approved', ['file_path' => 'documents/x.pdf']);
        $this->get("/arsip/{$d->id}/berkas")->assertRedirect('/login');
        $this->actingAs($this->u('staf'))->get("/arsip/{$d->id}/berkas")->assertOk();
    }

    // ---- Guest dan halaman depan
    private function guestKirim(array $x = []) {
        return $this->post('/guest/kirim', $x + ['sender' => 'BEM Fakultas Teknik', 'contact' => '0812345678', 'file' => UploadedFile::fake()->create('Surat Undangan.pdf', 100, 'application/pdf')]);
    }

    public function test_guest_bisa_membuka_formulir_dan_halaman_depan_punya_dua_akses(): void {
        $this->get('/guest/kirim')->assertOk()->assertSee('Instansi')->assertSee('Narahubung');
        $this->get('/')->assertOk()->assertSee('BPH UK3')->assertSee('Guest')->assertSee('Kirim Dokumen')->assertSee('Cek Status Dokumen')->assertSee('12345678');
    }

    public function test_guest_mengirim_dokumen_tanpa_login_dan_mendapat_kode(): void {
        Storage::fake('local'); Storage::fake('public');
        $this->guestKirim()->assertRedirect('/guest/sukses');
        $this->assertGuest();
        $d = Document::first();
        $this->assertSame(['review_bph', 'BEM Fakultas Teknik', null], [$d->status, $d->sender, $d->uploader_id]);
        $this->assertMatchesRegularExpression('/^UK3-\d{4}-\d{3}-[A-Z0-9]{4}$/', $d->code);
        Storage::disk('local')->assertExists($d->file_path);   // disk privat
        Storage::disk('public')->assertMissing($d->file_path); // tidak ada salinan publik
        $this->get('/guest/sukses')->assertOk()->assertSee($d->code);
    }

    public function test_halaman_sukses_tanpa_pengiriman_dialihkan(): void {
        $this->get('/guest/sukses')->assertRedirect('/guest/kirim');
    }

    public function test_guest_cek_status_dengan_kode_dan_kode_salah_tidak_membocorkan_dokumen_lain(): void {
        Storage::fake('local');
        $this->guestKirim(); $a = Document::first();
        $rahasia = $this->doc('approved', ['title' => 'RAHASIA INTERNAL']);               // dokumen staf/BPH
        $lain = $this->doc('approved', ['title' => 'Dokumen Guest Lain', 'sender' => 'Pihak Lain']);
        $this->get('/guest/status?code=' . $a->code)->assertOk()->assertSee('Menunggu BPH Inti')->assertDontSee('Dokumen Guest Lain');
        $this->get('/guest/status?code=' . urlencode('#' . strtolower($a->code)))->assertOk()->assertSee($a->code); // # dan huruf kecil diterima
        $this->get('/guest/status?code=UK3-2026-999-ZZZZ')->assertOk()->assertSee('tidak ditemukan')->assertDontSee('Dokumen Guest Lain');
        $this->get('/guest/status?code=' . $rahasia->code)->assertOk()->assertSee('tidak ditemukan')->assertDontSee('RAHASIA INTERNAL'); // dokumen internal tidak bisa dicek Guest
        $this->get('/guest/status?code=' . $lain->code)->assertOk()->assertSee('Dokumen Guest Lain')->assertDontSee($a->sender . ' ');
    }

    public function test_status_guest_mengikuti_keputusan_bph(): void {
        Storage::fake('local');
        $this->guestKirim(); $d = Document::first();
        $this->actingAs($this->u('bph'))->post("/arsip/{$d->id}/review", ['action' => 'reject', 'note' => 'Tanda tangan belum ada']);
        $this->get("/arsip/{$d->id}")->assertOk()->assertSee('BEM Fakultas Teknik')->assertSee('0812345678'); // BPH melihat instansi dan narahubung
        $this->post('/logout');
        $this->get('/guest/status?code=' . $d->code)->assertOk()->assertSee('Ditolak')->assertSee('Tanda tangan belum ada');
        $this->actingAs($this->u('staf'))->get('/arsip')->assertOk()->assertSee('Surat Undangan'); // tetap ada di Arsip
    }

    public function test_guest_tidak_bisa_mengakses_halaman_internal_atau_aksi_dokumen(): void {
        Storage::fake('local'); Storage::disk('local')->put('documents/x.pdf', '%PDF');
        $d = $this->doc('review_bph', ['file_path' => 'documents/x.pdf', 'sender' => 'X']);
        foreach (['/dashboard', '/dokumen', '/arsip', "/arsip/{$d->id}", "/arsip/{$d->id}/berkas", '/inventory'] as $url) $this->get($url)->assertRedirect('/login');
        $this->post('/dokumen', [])->assertRedirect('/login');
        $this->post("/arsip/{$d->id}/review", ['action' => 'approve'])->assertRedirect('/login');
        $this->delete("/arsip/{$d->id}")->assertRedirect('/login');
        $this->post('/inventory', [])->assertRedirect('/login');
        $this->assertSame('review_bph', $d->fresh()->status); $this->assertNotNull(Document::find($d->id));
    }

    public function test_pengiriman_guest_menolak_input_dan_berkas_tidak_valid(): void {
        Storage::fake('local');
        $this->guestKirim(['sender' => ''])->assertSessionHasErrors('sender');
        $this->guestKirim(['contact' => ''])->assertSessionHasErrors('contact');
        $this->guestKirim(['file' => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload')])->assertSessionHasErrors('file');
        $this->guestKirim(['file' => UploadedFile::fake()->create('besar.pdf', 10241, 'application/pdf')])->assertSessionHasErrors('file'); // > 10 MB
        $this->post('/guest/kirim', ['sender' => 'A', 'contact' => '1'])->assertSessionHasErrors('file');
        $this->assertSame(0, Document::count());
    }

    public function test_pengiriman_guest_dibatasi_laju(): void {
        Storage::fake('local');
        for ($i = 0; $i < 5; $i++) $this->guestKirim()->assertRedirect('/guest/sukses');
        $this->guestKirim()->assertStatus(429);
    }

    // ---- Inventory
    public function test_peminjaman_mengubah_stok_dan_tidak_ganda(): void {
        $item = Item::create(['name' => 'Proyektor', 'qty' => 5, 'condition' => 'Baik']);
        $pinjam = ['qty' => 3, 'purpose' => 'Misa', 'planned_return_date' => now()->addDay()->toDateString(), 'contact_note' => '0812'];
        $this->actingAs($this->u('staf'))->post("/inventory/{$item->id}/pinjam", $pinjam)->assertSessionHasNoErrors();
        $this->assertSame(2, $item->fresh()->qty);
        $loan = Loan::first(); $this->assertSame('dipinjam', $loan->status);
        $this->get('/inventory')->assertOk()->assertSee('Sedang Dipinjam')->assertSee('Sebagian Dipinjam');
        $this->post("/inventory/{$item->id}/pinjam", $pinjam)->assertSessionHasErrors('qty'); // melebihi stok
        $this->assertSame(2, $item->fresh()->qty);
        $this->actingAs($this->u('bph'))->post("/peminjaman/{$loan->id}/selesai");
        $this->post("/peminjaman/{$loan->id}/selesai")->assertSessionHasErrors('loan'); // tidak ganda
        $this->assertSame(5, $item->fresh()->qty); $this->assertSame('selesai', $loan->fresh()->status);
        $this->get('/inventory')->assertOk()->assertSee('Tersedia');
    }

    public function test_hapus_barang_hanya_bph_dan_barang_berriwayat_dilindungi(): void {
        $item = Item::create(['name' => 'Tenda', 'qty' => 1, 'condition' => 'Baik']);
        $this->actingAs($this->u('staf'))->delete("/inventory/{$item->id}")->assertForbidden();
        $this->put("/inventory/{$item->id}", ['name' => 'Tenda 2', 'qty' => 4, 'condition' => 'Baik'])->assertRedirect('/inventory');
        $this->post("/inventory/{$item->id}/pinjam", ['qty' => 1, 'purpose' => 'x', 'planned_return_date' => now()->toDateString()]);
        $this->actingAs($this->u('bph'))->delete("/inventory/{$item->id}")->assertSessionHasErrors('item');
        $this->assertNotNull(Item::find($item->id));
    }

    // ---- Migration data
    public function test_migration_departemen_mengosongkan_nilai_lama_tanpa_menghapus_data(): void {
        $lama = $this->doc('approved', ['department' => 'Humas']); $baru = $this->doc('approved', ['department' => 'Kominfo']);
        (require base_path('database/migrations/2026_12_02_000000_normalisasi_departemen.php'))->up();
        $this->assertNull($lama->fresh()->department); $this->assertSame('Kominfo', $baru->fresh()->department);
        $this->assertSame(2, Document::count());
    }

    public function test_seeder_akun_demo_dapat_diulang(): void {
        $this->seed(\Database\Seeders\DemoAccountSeeder::class); $this->seed(\Database\Seeders\DemoAccountSeeder::class);
        $this->assertSame(2, User::count());
        $this->post('/login', ['email' => 'bph@uk3.test', 'password' => 'password', 'role' => 'bph'])->assertRedirect('/dashboard');
        $this->post('/logout');
        $this->post('/login', ['email' => 'staff@uk3.test', 'password' => 'password', 'role' => 'staf'])->assertRedirect('/dashboard');
    }
}
