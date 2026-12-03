<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('campaigns', function (Blueprint $table) {
        $table->id();
        $table->string('kode_campaign', 20)->unique();
        $table->string('judul_campaign', 150);
        $table->enum('kategori', ['Bencana Alam', 'Kesehatan', 'Pendidikan', 'Infrastruktur Sosial']);
        $table->decimal('target_dana', 15, 2);
        $table->text('deskripsi');
        $table->enum('status', ['Aktif', 'Selesai', 'Draft'])->default('Aktif');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
