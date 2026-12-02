<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('loans')) Schema::create('loans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->unsignedInteger('qty');
            $t->string('purpose');
            $t->timestamp('borrowed_at');
            $t->date('planned_return_date');
            $t->string('contact_note')->nullable();
            $t->string('status')->default('dipinjam'); // dipinjam | selesai
            $t->timestamp('returned_at')->nullable();
            $t->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index('status');
        });
        // Alur Menengah dihapus: dokumen yang menunggu Koordinator pindah ke antrean BPH Inti. Tidak ada data yang dihapus.
        DB::table('documents')->where('status', 'review_koor')->update(['status' => 'review_bph']);
    }
    public function down(): void {
        Schema::dropIfExists('loans'); // perubahan status dokumen tidak dibalikkan (tidak bisa dibedakan dari data asli)
    }
};
