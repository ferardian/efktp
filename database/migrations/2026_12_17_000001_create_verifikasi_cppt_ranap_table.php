<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('verifikasi_cppt_ranap')) {
            Schema::create('verifikasi_cppt_ranap', function (Blueprint $table) {
                $table->id();
                $table->string('no_rawat', 25);
                $table->date('tgl_perawatan');
                $table->time('jam_rawat');
                $table->string('kd_dokter_dpjp', 20)->nullable();
                $table->string('nip_pengaju', 20)->nullable();
                $table->string('status', 30)->default('Menunggu Verifikasi');
                $table->text('catatan_dpjp')->nullable();
                $table->string('kd_dokter_verifikator', 20)->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->unique(['no_rawat', 'tgl_perawatan', 'jam_rawat'], 'uq_verifikasi_cppt_ranap_key');
                $table->index(['kd_dokter_dpjp', 'status'], 'idx_verifikasi_cppt_ranap_dpjp_status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_cppt_ranap');
    }
};
