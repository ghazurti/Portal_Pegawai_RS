<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const KODE_TANPA_VERIFIKASI = [
        'PAS_FOTO',
        'KTP',
        'KK',
        'NPWP',
        'BPJS_KES',
        'KTP_PASANGAN',
        'AKTA_NIKAH',
        'AKTA_LAHIR_ANAK',
        'AKTE_LAHIR_PASANGAN',
        'KARTU_TASPEN',
        'DRH_TERBARU',
        'LAINNYA',
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('jenis_berkas', 'perlu_verifikasi')) {
            Schema::table('jenis_berkas', function (Blueprint $table) {
                $table->boolean('perlu_verifikasi')->default(true)->after('boleh_banyak');
            });
        }

        DB::table('jenis_berkas')
            ->whereIn('kode', self::KODE_TANPA_VERIFIKASI)
            ->update(['perlu_verifikasi' => false]);

        $ids = DB::table('jenis_berkas')
            ->where('perlu_verifikasi', false)
            ->pluck('id');

        if ($ids->isNotEmpty()) {
            DB::table('berkas_pegawais')
                ->whereIn('jenis_berkas_id', $ids)
                ->where('status_verifikasi', 'menunggu')
                ->update([
                    'status_verifikasi' => 'disetujui',
                    'verified_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('jenis_berkas', 'perlu_verifikasi')) {
            Schema::table('jenis_berkas', function (Blueprint $table) {
                $table->dropColumn('perlu_verifikasi');
            });
        }
    }
};
