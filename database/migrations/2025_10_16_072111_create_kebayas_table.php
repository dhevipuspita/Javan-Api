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
        Schema::create('kebaya', function (Blueprint $table) {
            $table->id();
            $table->string("nama_kebaya");
            $table->string("nama_brand");
            $table->string("ukuran");
            $table->string("warna");
            $table->string("kategori");
            $table->integer("harga_sewa");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kebaya');
    }
};
