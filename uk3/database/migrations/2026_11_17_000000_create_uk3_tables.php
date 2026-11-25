<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('operasional'); // operasional | menengah | bph
            $t->string('department')->nullable();
        });
        Schema::create('documents', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('title');
            $t->string('type')->default('surat');
            $t->string('department')->nullable();
            $t->string('sender')->nullable();
            $t->string('contact')->nullable();
            $t->string('file_path')->nullable();
            $t->foreignId('uploader_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status')->default('review_koor'); // review_koor|review_bph|approved|rejected
            $t->string('note')->nullable();
            $t->timestamps();
        });
        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->string('event');
            $t->string('department')->nullable();
            $t->string('title');
            $t->foreignId('pic_id')->nullable()->constrained('users')->nullOnDelete();
            $t->date('start_date');
            $t->date('due_date');
            $t->string('status')->default('todo'); // todo|progress|done
            $t->timestamps();
        });
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('category')->nullable();
            $t->unsignedInteger('qty')->default(1);
            $t->string('condition')->default('Baik');
            $t->string('location')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('items'); Schema::dropIfExists('tasks'); Schema::dropIfExists('documents');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'department']));
    }
};
