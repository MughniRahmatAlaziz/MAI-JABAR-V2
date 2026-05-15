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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('profession')->nullable(); // PEMBUDIDAYA, AKADEMISI, dll
            $table->string('business_type')->nullable();
            $table->string('species')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('document_path')->nullable(); // Path file KTP/KTM
            $table->string('member_id')->nullable()->unique(); // Nomor Anggota
            $table->date('card_expires_at')->nullable(); // Tanggal kadaluarsa kartu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};