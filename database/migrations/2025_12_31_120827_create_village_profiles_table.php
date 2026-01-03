<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('village_name')->default('Desa Siabu');
            $table->string('district')->default('Kecamatan Salo');
            $table->string('regency')->default('Kabupaten Bangkinang');
            $table->string('province')->default('Riau');
            $table->string('postal_code', 5)->default('11111');
            $table->string('phone', 15)->default('081122334455');
            $table->string('email')->nullable();
            $table->text('address')->default('Jl. Jalan Telp. 081122334455 Kode Pos 11111');
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('village_head_name')->nullable();
            $table->string('village_head_nip')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_profiles');
    }
};