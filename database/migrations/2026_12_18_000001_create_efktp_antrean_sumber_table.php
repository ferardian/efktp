<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('efktp_antrean_sumber')) {
            Schema::create('efktp_antrean_sumber', function (Blueprint $table) {
                $table->id();
                $table->string('no_rawat', 25)->unique();
                $table->string('sumber', 20)->default('LOKET'); // LOKET | APM | MJKN
                $table->boolean('antrean_add_sent')->default(false);
                $table->boolean('antrean_panggil_sent')->default(false);
                $table->timestamps();

                $table->index('sumber', 'idx_efktp_antrean_sumber_sumber');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('efktp_antrean_sumber');
    }
};
