<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Departemen lama (data demo) dikosongkan menjadi "Tanpa departemen". Tidak ada baris yang dihapus.
return new class extends Migration {
    private array $valid = ['Kepemimpinan', 'Senrek', 'Pensosmas', 'Diapers', 'Kominfo', 'Kerohanian'];
    public function up(): void {
        foreach (['documents', 'tasks', 'users'] as $table)
            DB::table($table)->whereNotNull('department')->whereNotIn('department', $this->valid)->update(['department' => null]);
    }
    public function down(): void {} // nilai lama tidak dapat dipulihkan
};
