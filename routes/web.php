<?php

use App\Http\Controllers\Anjungan\AnjunganController;
use App\Http\Controllers\AntreanLoketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahasaPasienController;
use App\Http\Controllers\Bridging as Bridging;
use App\Http\Controllers\Bridging\Icare;
use App\Http\Controllers\BridgingPcareSettingController;
use App\Http\Controllers\CacatFisikController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\DiagnosaPasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\EfktpKategoriBerkasPenunjangController;
use App\Http\Controllers\EfktpPcareAlergiController;
use App\Http\Controllers\EfktpTemplateRacikanController;
use App\Http\Controllers\EfktpTindakanResikoJatuhController;
use App\Http\Controllers\Icd9Controller;
use App\Http\Controllers\KabupatenController;
use App\Http\Controllers\KamarInapController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\KelurahanController;
use App\Http\Controllers\Lab\JnsPerawatanLabController;
use App\Http\Controllers\Lab\PeriksaLabController;
use App\Http\Controllers\Lab\LabProcessController;
use App\Http\Controllers\Lab\Permintaan\DetailPermintaanLabController;
use App\Http\Controllers\Lab\Permintaan\PermintaanLabController;
use App\Http\Controllers\Lab\Permintaan\PermintaanPemeriksaanLabController;
use App\Http\Controllers\MapingDokterController;
use App\Http\Controllers\MappingObatPcareController;
use App\Http\Controllers\MappingPoliklinikPcareController;
use App\Http\Controllers\MetodeRacikController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PcareKunjunganController;
use App\Http\Controllers\PcarePendaftaranController;
use App\Http\Controllers\PcareRujukSubspesialisController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PemeriksaanGigiController;
use App\Http\Controllers\PemeriksaanGigiHasilController;
use App\Http\Controllers\PemeriksaanRalanController;
use App\Http\Controllers\PemeriksaanRanapController;
use App\Http\Controllers\PenilaianAwalKeperawatanRalanController;
use App\Http\Controllers\PenilaianAwalKeperawatanRanapController;
use App\Http\Controllers\PenilaianMedisRalanController;
use App\Http\Controllers\PenjabController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\PerusahaanPasienController;
use App\Http\Controllers\PermintaanStokObatPasienController;
use App\Http\Controllers\PoliklinikController;
use App\Http\Controllers\PropinsiController;
use App\Http\Controllers\ProsedurPasienController;
use App\Http\Controllers\RegPeriksaController;
use App\Http\Controllers\ResepDokterController;
use App\Http\Controllers\ResepDokterRacikanController;
use App\Http\Controllers\ResepDokterRacikanDetailController;
use App\Http\Controllers\ResepObatController;
use App\Http\Controllers\RujukController;
use App\Http\Controllers\RujukInternalController;
use App\Http\Controllers\setNoRkmMedisController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SukuBangsaController;
use App\Http\Controllers\SuratSakitController;
use App\Http\Controllers\SuratSehatController;
use App\Http\Controllers\PenilaianMcuController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TtvLookupController;
use App\Http\Controllers\PersetujuanPenolakanTindakanController;
use App\Http\Controllers\GeneralConsentController;
use App\Http\Controllers\PenilaianPreOperasiController;
use App\Http\Controllers\PenilaianPreAnestesiController;
use App\Http\Controllers\LaporanAnestesiController;
use App\Http\Controllers\PerencanaanPemulanganController;
use App\Http\Controllers\PemantauanAnestesiBedahController;
use App\Http\Controllers\PersetujuanPenolakanRujukanController;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */

Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'auth'])->middleware('guest');

Route::get('/antrean/poliklinik', function () {
	$settings = Setting::select()->get();

	foreach ($settings as $setting) {
		$setting->logo = 'data:image/jpeg;base64,' . base64_encode($setting->logo);
		$setting->wallpaper = 'data:image/jpeg;base64,' . base64_encode($setting->wallpaper);
	}
	return view('antrean.poliklinik', ['data' => $setting]);
});
Route::get('/setting/antrean/video', function () {
	$data = Storage::get('public/video.json');
	if ($data) {
		return response()->json(json_decode($data));
	}
});

// set status layanan
Route::post('/registrasi/update/status', [RegPeriksaController::class, 'setStatusLayanan']);

Route::get('/setting/ppk', [SettingController::class, 'getKodePPK']);

Route::get('/registrasi/get/panggil', [RegPeriksaController::class, 'getPanggil']);
Route::post('/registrasi/update', [RegPeriksaController::class, 'update']);
Route::get('/registrasi/bukti/print', [RegPeriksaController::class, 'print']);

// Anjungan Pendaftaran Mandiri (APM) - Standalone Public Kiosk
Route::prefix('anjungan')->group(function () {
	Route::get('/', [AnjunganController::class, 'index'])->name('anjungan.index');
	Route::post('/antrean-loket', [AnjunganController::class, 'getAntreanLoket'])->name('anjungan.antrean.loket');
	Route::post('/cek-pasien', [AnjunganController::class, 'cekPasien'])->name('anjungan.cek.pasien');
	Route::get('/jadwal-poli', [AnjunganController::class, 'getJadwalPoli'])->name('anjungan.jadwal.poli');
	Route::post('/daftar-mandiri', [AnjunganController::class, 'daftarMandiri'])->name('anjungan.daftar.mandiri');
	Route::get('/cetak-struk/{jenis}/{id}', [AnjunganController::class, 'cetakStruk'])->name('anjungan.cetak.struk')->where('id', '.*');
});

Route::middleware('auth:web,admin')->group(function () {

	Route::post('/logout', [AuthController::class, 'logout']);
	Route::get('/logout', [AuthController::class, 'logout']);
	Route::get('/', [DashboardController::class, 'index']);
	Route::get('/dashboard/demografi', [DashboardController::class, 'getDemografi']);

	// pasien
	Route::get('/pasien/riwayat', [PasienController::class, 'getRiwayat']);
	Route::post('/pasien', [PasienController::class, 'create']);
	Route::post('/pasien/delete', [PasienController::class, 'delete']);
	Route::get('/pasien', [PasienController::class, 'get']);
	Route::post('/pasien/merge', [PasienController::class, 'merge']);
	Route::get('/pasien/exist', [PasienController::class, 'isExistPasien']);
	Route::get('/pasien/get/nokartu/{noKartu}', [PasienController::class, 'getByNoka']);

	// SUKU BANGSA
	Route::get('suku', [SukuBangsaController::class, 'get']);
	Route::post('suku', [SukuBangsaController::class, 'create']);
	// SUKU BAHASAS
	Route::get('bahasa', [BahasaPasienController::class, 'get']);
	Route::post('bahasa', [BahasaPasienController::class, 'create']);
	// CACAT FISIK
	Route::get('cacat', [CacatFisikController::class, 'get']);
	Route::post('cacat', [CacatFisikController::class, 'create']);
	// PENJAB
	Route::get('penjab', [PenjabController::class, 'get']);
	// KELURAHAN
	Route::get('kelurahan', [KelurahanController::class, 'get']);
	Route::post('kelurahan', [KelurahanController::class, 'create']);
	Route::get('pasien/data/kelurahan', [PasienController::class, 'dataKelurahan']);
	// KECAMATAN
	Route::get('kecamatan', [KecamatanController::class, 'get']);
	Route::post('kecamatan', [KecamatanController::class, 'create']);
	Route::get('pasien/data/kecamatan', [PasienController::class, 'dataKecamatan']);

	// KABUPATEN
	Route::get('kabupaten', [KabupatenController::class, 'get']);
	Route::post('kabupaten', [KabupatenController::class, 'create']);
	// PROPINSI
	Route::get('propinsi', [PropinsiController::class, 'get']);
	Route::post('propinsi', [PropinsiController::class, 'create']);
	// PERUSAHAAN
	Route::get('perusahaan', [PerusahaanPasienController::class, 'get']);
	Route::post('perusahaan', [PerusahaanPasienController::class, 'create']);
	// SET NO RKM MEDIS
	Route::get('/set/norm', [setNoRkmMedisController::class, 'get']);
	Route::post('/set/norm/delete', [setNoRkmMedisController::class, 'delete']);
	// POLIKLINIK
	Route::get('/poliklinik', [PoliklinikController::class, 'get']);
	Route::get('/master/poliklinik', [PoliklinikController::class, 'index']);
	Route::get('/poliklinik/data', [PoliklinikController::class, 'data']);
	Route::post('/poliklinik', [PoliklinikController::class, 'store']);
	Route::put('/poliklinik/{kd_poli}', [PoliklinikController::class, 'update']);
	Route::delete('/poliklinik/{kd_poli}', [PoliklinikController::class, 'destroy']);
	Route::post('/poliklinik/bulk-delete', [PoliklinikController::class, 'bulkDestroy']);
	Route::post('/poliklinik/deactivate-all', [PoliklinikController::class, 'deactivateAll']);
	// DOKTER
	Route::get('/dokter/get', [DokterController::class, 'get']);
	Route::get('/dokter/all', [DokterController::class, 'get']);
	Route::post('/dokter', [DokterController::class, 'store']);
	Route::put('/dokter/{kd_dokter}', [DokterController::class, 'update']);
	Route::delete('/dokter/{kd_dokter}', [DokterController::class, 'destroy']);

    // USER MANAGEMENT
    Route::get('/master/user', [UserController::class, 'index']);
    Route::get('/user/data', [UserController::class, 'data']);
    Route::get('/user/get', [UserController::class, 'get']);
    Route::post('/user', [UserController::class, 'store']);
    Route::put('/user/{username}', [UserController::class, 'update']);
    Route::delete('/user/{username}', [UserController::class, 'destroy']);
    Route::get('/user/columns', [UserController::class, 'getColumns']);

    // MENU ROLE PERMISSIONS MANAGEMENT
    Route::get('/master/menu', [\App\Http\Controllers\MenuController::class, 'index']);
    Route::get('/master/menu/permissions', [\App\Http\Controllers\MenuController::class, 'getPermissions']);
    Route::post('/master/menu/permissions', [\App\Http\Controllers\MenuController::class, 'updatePermissions']);

    // LAPORAN KUNJUNGAN RAWAT JALAN
    Route::get('/laporan/kunjungan-ralan', [\App\Http\Controllers\Laporan\LaporanKunjunganRalanController::class, 'index']);
    Route::get('/laporan/kunjungan-ralan/data', [\App\Http\Controllers\Laporan\LaporanKunjunganRalanController::class, 'getData']);
    Route::get('/laporan/kunjungan-ranap', [\App\Http\Controllers\Laporan\LaporanKunjunganRanapController::class, 'index']);
    Route::get('/laporan/kunjungan-ranap/data', [\App\Http\Controllers\Laporan\LaporanKunjunganRanapController::class, 'getData']);

    // PETUGAS MANAGEMENT
    Route::get('/master/petugas', [PetugasController::class, 'index']);
    Route::get('/petugas/data', [PetugasController::class, 'data']);
    Route::get('/petugas/get', [PetugasController::class, 'get']);
    Route::get('/petugas/search', [PetugasController::class, 'search']);
    Route::post('/petugas', [PetugasController::class, 'store']);
    Route::put('/petugas/{nip}', [PetugasController::class, 'update']);
    Route::delete('/petugas/{nip}', [PetugasController::class, 'destroy']);
    Route::get('/billing/ranap', [\App\Http\Controllers\BillingController::class, 'getBillingRanap']);
    Route::get('/billing/ralan', [\App\Http\Controllers\BillingController::class, 'getBillingRalan']);
    Route::get('/billing/print', [\App\Http\Controllers\BillingController::class, 'printBilling']);
    Route::get('/billing/accounts', [\App\Http\Controllers\BillingController::class, 'getBillingAccounts']);

    // KEUANGAN & KASIR (DIPROTEKSI HAK AKSES KASIR & KEUANGAN)
    Route::middleware('kasir')->group(function () {
        Route::post('/billing/close', [\App\Http\Controllers\BillingController::class, 'closeBilling']);
        Route::get('/kasir/ralan', [\App\Http\Controllers\Keuangan\KasirRalanController::class, 'index']);
        Route::get('/kasir/ralan/antrean', [\App\Http\Controllers\Keuangan\KasirRalanController::class, 'getAntrean']);
        Route::get('/kasir/ranap', [\App\Http\Controllers\Keuangan\KasirRanapController::class, 'index']);
        Route::get('/kasir/ranap/antrean', [\App\Http\Controllers\Keuangan\KasirRanapController::class, 'getAntrean']);
        Route::post('/billing/ranap/close', [\App\Http\Controllers\Keuangan\KasirRanapController::class, 'closeBillingRanap']);
        Route::post('/billing/ranap/batal', [\App\Http\Controllers\Keuangan\KasirRanapController::class, 'batalBillingRanap']);
        Route::get('/keuangan/pembayaran-ralan', [\App\Http\Controllers\Keuangan\PembayaranRalanController::class, 'index']);
        Route::get('/keuangan/pembayaran-ralan/data', [\App\Http\Controllers\Keuangan\PembayaranRalanController::class, 'getData']);
        Route::get('/keuangan/pembayaran-ralan/export-pdf', [\App\Http\Controllers\Keuangan\PembayaranRalanController::class, 'exportPdf']);
        Route::get('/keuangan/pembayaran-ralan/export-excel', [\App\Http\Controllers\Keuangan\PembayaranRalanController::class, 'exportExcel']);

        // Keuangan Hutang & Pembayaran Faktur Obat
        Route::get('/keuangan/hutang-obat', [\App\Http\Controllers\Keuangan\BayarPemesananController::class, 'index']);
        Route::get('/keuangan/hutang-obat/belum-lunas', [\App\Http\Controllers\Keuangan\BayarPemesananController::class, 'getHutangBelumLunas']);
        Route::get('/keuangan/hutang-obat/riwayat', [\App\Http\Controllers\Keuangan\BayarPemesananController::class, 'getRiwayatBayar']);
        Route::get('/keuangan/hutang-obat/next-bukti', [\App\Http\Controllers\Keuangan\BayarPemesananController::class, 'getNextNoBukti']);
        Route::post('/keuangan/hutang-obat/bayar', [\App\Http\Controllers\Keuangan\BayarPemesananController::class, 'store']);
        Route::delete('/keuangan/hutang-obat/hapus', [\App\Http\Controllers\Keuangan\BayarPemesananController::class, 'destroy']);

        // Rekap Pembayaran Ranap Per Hari
        Route::get('/keuangan/pembayaran-ranap-perhari', [\App\Http\Controllers\Keuangan\PembayaranRanapPerhariController::class, 'index']);
        Route::get('/keuangan/pembayaran-ranap-perhari/data', [\App\Http\Controllers\Keuangan\PembayaranRanapPerhariController::class, 'getData']);
        Route::get('/keuangan/pembayaran-ranap-perhari/export-excel', [\App\Http\Controllers\Keuangan\PembayaranRanapPerhariController::class, 'exportExcel']);
    });

    Route::get('/notifikasi/ralan-selesai', [\App\Http\Controllers\NotifikasiRalanController::class, 'getAntreanSelesai']);

	// JADWAL PRAKTEK
	Route::get('/master/jadwal', [JadwalController::class, 'index']);
	Route::get('/master/dokter', [DokterController::class, 'index']);
	Route::get('/master/jadwal/get', [JadwalController::class, 'get']);
	Route::post('/master/jadwal', [JadwalController::class, 'store']);
	Route::post('/master/jadwal/delete', [JadwalController::class, 'delete']);

	Route::get('/pegawai', [PegawaiController::class, 'get']);
	Route::get('/pegawai/search', [PegawaiController::class, 'search']);
	Route::get('/pegawai/profil', function () {
		return view('content.pegawai');
	});

	Route::get('/registrasi/pasien/{no_rkm_medis}', [RegPeriksaController::class, 'getAllRegPasien']);
	Route::get('/registrasi/set/noreg', [RegPeriksaController::class, 'setNoReg']);
	Route::get('/registrasi/set/norawat', [RegPeriksaController::class, 'setNoRawat']);
	Route::post('/registrasi', [RegPeriksaController::class, 'create']);
	Route::post('/registrasi/update', [RegPeriksaController::class, 'update']);
	Route::post('/registrasi/delete', [RegPeriksaController::class, 'delete']);


	Route::get('/registrasi', function () {
		return view('content.registrasi');
	});
	Route::get('/registrasi/get', [RegPeriksaController::class, 'get']);
	Route::get('/registrasi/get/detail', [RegPeriksaController::class, 'show']);
	Route::get('/registrasi/kecamatan', [RegPeriksaController::class, 'getKecamatan']);
	Route::get('/registrasi/kelurahan', [RegPeriksaController::class, 'getKelurahan']);
	Route::get('/registrasi/grafik', [RegPeriksaController::class, 'getGrafik']);
	Route::get('/registrasi/grafik/tahun', [RegPeriksaController::class, 'getGrafikTahunan']);
	Route::get('/registrasi/gelang', [RegPeriksaController::class, 'printGelang']);

	// PENILIAIAN AWAL/SKRINING
	Route::get('/penilaian/awal/keperawatan/ralan/master', [PenilaianAwalKeperawatanRalanController::class, 'getMasterMasalahRencana']);
	Route::post('/penilaian/awal/keperawatan/ralan/master/masalah', [PenilaianAwalKeperawatanRalanController::class, 'saveMasterMasalah']);
	Route::delete('/penilaian/awal/keperawatan/ralan/master/masalah', [PenilaianAwalKeperawatanRalanController::class, 'deleteMasterMasalah']);
	Route::post('/penilaian/awal/keperawatan/ralan/master/rencana', [PenilaianAwalKeperawatanRalanController::class, 'saveMasterRencana']);
	Route::delete('/penilaian/awal/keperawatan/ralan/master/rencana', [PenilaianAwalKeperawatanRalanController::class, 'deleteMasterRencana']);
	Route::get('/penilaian/awal/keperawatan/ralan', [PenilaianAwalKeperawatanRalanController::class, 'get']);
	Route::post('/penilaian/awal/keperawatan/ralan', [PenilaianAwalKeperawatanRalanController::class, 'createPenilaian']);
	Route::delete('/penilaian/awal/keperawatan/ralan', [PenilaianAwalKeperawatanRalanController::class, 'deletePenilaian']);
	Route::get('/penilaian/awal/keperawatan/ralan/print', [PenilaianAwalKeperawatanRalanController::class, 'print']);

	Route::get('/penilaian/awal/keperawatan/ranap', [PenilaianAwalKeperawatanRanapController::class, 'get']);
	Route::post('/penilaian/awal/keperawatan/ranap', [PenilaianAwalKeperawatanRanapController::class, 'createPenilaian']);
	Route::get('/penilaian/awal/keperawatan/ranap/print', [PenilaianAwalKeperawatanRanapController::class, 'print']);

	// PENILAIAN AWAL MEDIS RALAN UMUM
	Route::get('/penilaian/medis/ralan', [PenilaianMedisRalanController::class, 'get']);
	Route::post('/penilaian/medis/ralan', [PenilaianMedisRalanController::class, 'createPenilaian']);
	Route::delete('/penilaian/medis/ralan', [PenilaianMedisRalanController::class, 'deletePenilaian']);
	Route::get('/penilaian/medis/ralan/print', [PenilaianMedisRalanController::class, 'print']);

	// TINDAKAN SKRINING RESIKO JATUH
	Route::post('/skrining/jatuh', [EfktpTindakanResikoJatuhController::class, 'create']);
	Route::get('/skrining/jatuh', [EfktpTindakanResikoJatuhController::class, 'get']);
	Route::get('/skrining/jatuh/print', [EfktpTindakanResikoJatuhController::class, 'print']);

	// RM IGD
	Route::get('/rm/igd', [\App\Http\Controllers\RmIgdController::class, 'get']);
	Route::post('/rm/igd', [\App\Http\Controllers\RmIgdController::class, 'create']);
	Route::get('/rm/triase/ugd', [\App\Http\Controllers\RmIgdController::class, 'getUgdTriage']);
	Route::post('/rm/triase/ugd', [\App\Http\Controllers\RmIgdController::class, 'createUgdTriage']);
	Route::post('/rm/triase/ugd/delete', [\App\Http\Controllers\RmIgdController::class, 'deleteUgdTriage']);
	Route::get('/rm/triase/ugd/print', [\App\Http\Controllers\RmIgdController::class, 'printUgdTriage']);

	// Pengkajian Primer ABCDE
	Route::get('/rm/pengkajian/primer', [\App\Http\Controllers\PengkajianPrimerAbcdeController::class, 'get']);
	Route::post('/rm/pengkajian/primer', [\App\Http\Controllers\PengkajianPrimerAbcdeController::class, 'save']);
	Route::delete('/rm/pengkajian/primer', [\App\Http\Controllers\PengkajianPrimerAbcdeController::class, 'delete']);
	Route::get('/rm/pengkajian/primer/print', [\App\Http\Controllers\PengkajianPrimerAbcdeController::class, 'print']);

	// Pemeriksaan
	Route::get('/pemeriksaan/ralan', [PemeriksaanRalanController::class, 'get']);
	Route::get('/pemeriksaan/ralan/get', [PemeriksaanRalanController::class, 'get']);
	Route::get('/pemeriksaan/ralan/show', [PemeriksaanRalanController::class, 'show']);
	Route::post('/pemeriksaan/ralan/create', [PemeriksaanRalanController::class, 'create']);

	// MCU
	Route::get('/pemeriksaan/mcu/get', [PenilaianMcuController::class, 'get']);
	Route::post('/pemeriksaan/mcu/create', [PenilaianMcuController::class, 'create']);
	Route::get('/pemeriksaan/mcu/penunjang', [PenilaianMcuController::class, 'getPenunjang']);
	Route::post('/pemeriksaan/mcu/delete', [PenilaianMcuController::class, 'delete']);
	Route::get('/pemeriksaan/mcu/print', [PenilaianMcuController::class, 'print']);

	// ==================== REKAM MEDIS ELEKTRONIK (ERM) & TTV LOOKUP ====================
	// SMART TTV & CLINICAL LOOKUP
	Route::get('/pemeriksaan/ttv/latest/{no_rawat?}', [TtvLookupController::class, 'getLatest'])->where('no_rawat', '.*');
	Route::get('/pemeriksaan/ttv/history/{no_rawat?}', [TtvLookupController::class, 'getHistory'])->where('no_rawat', '.*');

	// GENERAL CONSENT (PERSETUJUAN UMUM)
	Route::get('/erm/general-consent/list/{no_rawat?}', [GeneralConsentController::class, 'getByNoRawat'])->where('no_rawat', '.*');
	Route::get('/erm/general-consent/show/{no_surat}', [GeneralConsentController::class, 'show']);
	Route::post('/erm/general-consent', [GeneralConsentController::class, 'store']);
	Route::post('/erm/general-consent/delete', [GeneralConsentController::class, 'delete']);
	Route::get('/erm/general-consent/print/{no_surat}', [GeneralConsentController::class, 'print']);

	// INFORMED CONSENT (PERSETUJUAN / PENOLAKAN TINDAKAN MEDIS)
	Route::get('/erm/persetujuan-tindakan/list/{no_rawat?}', [PersetujuanPenolakanTindakanController::class, 'getByNoRawat'])->where('no_rawat', '.*');
	Route::get('/erm/persetujuan-tindakan/show/{no_pernyataan}', [PersetujuanPenolakanTindakanController::class, 'show']);
	Route::get('/erm/persetujuan-tindakan/template/list', [PersetujuanPenolakanTindakanController::class, 'getTemplates']);
	Route::get('/erm/persetujuan-tindakan/diagnosa/{no_rawat?}', [PersetujuanPenolakanTindakanController::class, 'getDiagnosaPasien'])->where('no_rawat', '.*');
	Route::post('/erm/persetujuan-tindakan/template/save', [PersetujuanPenolakanTindakanController::class, 'saveTemplate']);
	Route::post('/erm/persetujuan-tindakan', [PersetujuanPenolakanTindakanController::class, 'store']);
	Route::post('/erm/persetujuan-tindakan/delete', [PersetujuanPenolakanTindakanController::class, 'delete']);
	Route::get('/erm/persetujuan-tindakan/print/{no_pernyataan}', [PersetujuanPenolakanTindakanController::class, 'print']);

	// PERSETUJUAN / PENOLAKAN RUJUKAN & EDUKASI RUJUKAN
	Route::get('/erm/persetujuan-rujukan/list/{no_rawat?}', [PersetujuanPenolakanRujukanController::class, 'getByNoRawat'])->where('no_rawat', '.*');
	Route::get('/erm/persetujuan-rujukan/show/{no_surat}', [PersetujuanPenolakanRujukanController::class, 'show']);
	Route::get('/erm/persetujuan-rujukan/referensi/{no_rawat?}', [PersetujuanPenolakanRujukanController::class, 'getReferensiRujukan'])->where('no_rawat', '.*');
	Route::post('/erm/persetujuan-rujukan', [PersetujuanPenolakanRujukanController::class, 'store']);
	Route::post('/erm/persetujuan-rujukan/delete', [PersetujuanPenolakanRujukanController::class, 'destroy']);
	Route::get('/erm/persetujuan-rujukan/print/{no_surat}', [PersetujuanPenolakanRujukanController::class, 'print']);

	// KAJIAN PRA BEDAH
	Route::get('/erm/pra-bedah/list/{no_rawat?}', [PenilaianPreOperasiController::class, 'getByNoRawat'])->where('no_rawat', '.*');
	Route::get('/erm/pra-bedah/first', [PenilaianPreOperasiController::class, 'first']);
	Route::post('/erm/pra-bedah', [PenilaianPreOperasiController::class, 'store']);
	Route::post('/erm/pra-bedah/delete', [PenilaianPreOperasiController::class, 'delete']);
	Route::get('/erm/pra-bedah/print', [PenilaianPreOperasiController::class, 'print']);

	// KAJIAN PRA ANESTESI
	Route::get('/erm/pra-anestesi/list/{no_rawat?}', [PenilaianPreAnestesiController::class, 'getByNoRawat'])->where('no_rawat', '.*');
	Route::get('/erm/pra-anestesi/first', [PenilaianPreAnestesiController::class, 'first']);
	Route::post('/erm/pra-anestesi', [PenilaianPreAnestesiController::class, 'store']);
	Route::post('/erm/pra-anestesi/delete', [PenilaianPreAnestesiController::class, 'delete']);
	Route::get('/erm/pra-anestesi/print', [PenilaianPreAnestesiController::class, 'print']);

	// MONITORING ANESTESI SELAMA PEMBIUSAN (LAPORAN ANESTESI)
	Route::get('/erm/monitoring-anestesi/list/{no_rawat?}', [LaporanAnestesiController::class, 'getByNoRawat'])->where('no_rawat', '.*');
	Route::get('/erm/monitoring-anestesi/first', [LaporanAnestesiController::class, 'first']);
	Route::get('/erm/monitoring-anestesi/search-dokter', [LaporanAnestesiController::class, 'searchDokter']);
	Route::get('/erm/monitoring-anestesi/search-petugas', [LaporanAnestesiController::class, 'searchPetugas']);
	Route::post('/erm/monitoring-anestesi', [LaporanAnestesiController::class, 'store']);
	Route::post('/erm/monitoring-anestesi/delete', [LaporanAnestesiController::class, 'delete']);
	Route::get('/erm/monitoring-anestesi/print', [LaporanAnestesiController::class, 'print']);

	// PERENCANAAN PEMULANGAN (DISCHARGE PLANNING)
	Route::get('/erm/perencanaan-pemulangan/show/{no_rawat?}', [PerencanaanPemulanganController::class, 'show'])->where('no_rawat', '.*');
	Route::get('/erm/perencanaan-pemulangan/get/{no_rawat?}', [PerencanaanPemulanganController::class, 'show'])->where('no_rawat', '.*');
	Route::post('/erm/perencanaan-pemulangan', [PerencanaanPemulanganController::class, 'store']);
	Route::post('/erm/perencanaan-pemulangan/store', [PerencanaanPemulanganController::class, 'store']);
	Route::post('/erm/perencanaan-pemulangan/delete', [PerencanaanPemulanganController::class, 'delete']);
	Route::get('/erm/perencanaan-pemulangan/print/{no_rawat?}', [PerencanaanPemulanganController::class, 'print'])->where('no_rawat', '.*');

	// BUKTI SIGN IN ANESTESI & PEMANTAUAN FISIOLOGI BEDAH
	Route::get('/erm/pemantauan-anestesi-bedah/get/{no_rawat?}', [PemantauanAnestesiBedahController::class, 'get'])->where('no_rawat', '.*');
	Route::post('/erm/pemantauan-anestesi-bedah/store-signin', [PemantauanAnestesiBedahController::class, 'storeSignin']);
	Route::post('/erm/pemantauan-anestesi-bedah/store-pemantauan', [PemantauanAnestesiBedahController::class, 'storePemantauan']);
	Route::post('/erm/pemantauan-anestesi-bedah/delete', [PemantauanAnestesiBedahController::class, 'delete']);
	Route::get('/erm/pemantauan-anestesi-bedah/print/{no_rawat?}', [PemantauanAnestesiBedahController::class, 'print'])->where('no_rawat', '.*');

	// PEMERIKSAAN GIGI
	Route::get('/pemeriksaan/gigi', [PemeriksaanGigiController::class, 'get']);
	Route::post('/pemeriksaan/gigi', [PemeriksaanGigiController::class, 'create']);

	Route::get('/pemeriksaan/gigi/riwayat', [PemeriksaanGigiController::class, 'getRiwayat']);
	Route::get('/pemeriksaan/gigi/hasil', [PemeriksaanGigiHasilController::class, 'get']);
	Route::post('/pemeriksaan/gigi/hasil', [PemeriksaanGigiHasilController::class, 'create']);
	Route::post('/pemeriksaan/gigi/hasil/update', [PemeriksaanGigiHasilController::class, 'update']);
	Route::post('/pemeriksaan/gigi/hasil/delete', [PemeriksaanGigiHasilController::class, 'delete']);

	// Dignosa/Penyakit
	Route::get('/penyakit/get', [PenyakitController::class, 'get']);

	// Prosedur/tindakan ata ic9
	Route::get('/tindakan/get', [Icd9Controller::class, 'get']);

	// Dokter
	Route::get('/dokter/get', [DokterController::class, 'get']);
	//Diagnosa Pasien
	Route::post('/diagnosa/pasien/create', [DiagnosaPasienController::class, 'create']);
	Route::post('/diagnosa/pasien/delete', [DiagnosaPasienController::class, 'delete']);
	Route::post('/diagnosa/pasien/update', [DiagnosaPasienController::class, 'update']);
	Route::get('/diagnosa/pasien/get', [DiagnosaPasienController::class, 'get']);
	Route::get('/diagnosa/pasien/grafik', [DiagnosaPasienController::class, 'grafik']);

	// Prosedur/tindakan
	Route::get('/prosedur/pasien/get', [ProsedurPasienController::class, 'get']);
	Route::post('/prosedur/pasien/create', [ProsedurPasienController::class, 'create']);
	Route::post('/prosedur/pasien/delete', [ProsedurPasienController::class, 'delete']);
	Route::post('/prosedur/pasien/update', [ProsedurPasienController::class, 'update']);

	Route::get('/jns-perawatan/get', [\App\Http\Controllers\JenisPerawatanController::class, 'get']);
	Route::get('/jns-perawatan-inap/get', [\App\Http\Controllers\JenisPerawatanInapController::class, 'get']);
	Route::get('/petugas/get', [\App\Http\Controllers\PetugasController::class, 'get']);

	// Barang/obat
	Route::get('/farmasi/obat', [DataBarangController::class, 'index']);
	Route::get('/farmasi/obat/export-excel', [DataBarangController::class, 'exportExcel']);
	Route::get('/farmasi/obat/export-pdf', [DataBarangController::class, 'exportPdf']);
	Route::get('/barang/get', [DataBarangController::class, 'get']);
	Route::get('/barang/cari', [\App\Http\Controllers\PemberianObatRanapController::class, 'cariBarang']);
	Route::get('/barang/get-next-kode', [DataBarangController::class, 'getNextKode']);
	Route::post('/barang/store', [DataBarangController::class, 'store']);
	Route::put('/barang/update/{kode_brng}', [DataBarangController::class, 'update']);
	Route::delete('/barang/delete/{kode_brng}', [DataBarangController::class, 'destroy']);
	Route::post('/barang/batch-status', [DataBarangController::class, 'batchUpdateStatus']);
	Route::get('/barang/detail/{kode_brng}', [DataBarangController::class, 'detail']);

	// Penerimaan Barang Medis / Obat (Pemesanan)
	Route::get('/farmasi/penerimaan', [\App\Http\Controllers\PemesananController::class, 'index']);
	Route::get('/penerimaan/data', [\App\Http\Controllers\PemesananController::class, 'data']);
	Route::get('/penerimaan/get-next-faktur', [\App\Http\Controllers\PemesananController::class, 'getNextNoFaktur']);
	Route::get('/penerimaan/sp-list', [\App\Http\Controllers\PemesananController::class, 'getSuratPemesananList']);
	Route::get('/penerimaan/sp-detail/{no_order}', [\App\Http\Controllers\PemesananController::class, 'getSuratPemesananDetail']);
	Route::post('/penerimaan/calculate-prices', [\App\Http\Controllers\PemesananController::class, 'calculatePrices']);
	Route::post('/penerimaan/store', [\App\Http\Controllers\PemesananController::class, 'store']);
	Route::delete('/penerimaan/delete/{no_faktur}', [\App\Http\Controllers\PemesananController::class, 'destroy']);
	Route::get('/penerimaan/detail', [\App\Http\Controllers\PemesananController::class, 'detail']);
	Route::get('/penerimaan/edit-data/{no_faktur}', [\App\Http\Controllers\PemesananController::class, 'editData']);

	// Data Supplier
	Route::get('/farmasi/suplier', [\App\Http\Controllers\DataSuplierController::class, 'index']);
	Route::get('/suplier/data', [\App\Http\Controllers\DataSuplierController::class, 'data']);
	Route::get('/suplier/get-next-kode', [\App\Http\Controllers\DataSuplierController::class, 'getNextKode']);
	Route::get('/suplier/show/{kode_suplier}', [\App\Http\Controllers\DataSuplierController::class, 'show']);
	Route::post('/suplier/store', [\App\Http\Controllers\DataSuplierController::class, 'store']);
	Route::delete('/suplier/delete/{kode_suplier}', [\App\Http\Controllers\DataSuplierController::class, 'destroy']);

	// Penjualan Obat Bebas (Diluar Resep)
	Route::get('/farmasi/penjualan', [\App\Http\Controllers\PenjualanController::class, 'index']);
	Route::get('/penjualan/data', [\App\Http\Controllers\PenjualanController::class, 'data']);
	Route::get('/penjualan/get-next-nota', [\App\Http\Controllers\PenjualanController::class, 'getNextNota']);
	Route::get('/penjualan/search-obat', [\App\Http\Controllers\PenjualanController::class, 'searchObat']);
	Route::get('/penjualan/search-pasien', [\App\Http\Controllers\PenjualanController::class, 'searchPasien']);
	Route::post('/penjualan/store', [\App\Http\Controllers\PenjualanController::class, 'store']);
	Route::get('/penjualan/detail/{nota_jual}', [\App\Http\Controllers\PenjualanController::class, 'detail']);
	Route::delete('/penjualan/delete/{nota_jual}', [\App\Http\Controllers\PenjualanController::class, 'destroy']);
	Route::get('/penjualan/print/{nota_jual}', [\App\Http\Controllers\PenjualanController::class, 'printNota']);

	// Setup & Margin Harga Obat (Adopsi DlgSetHarga Khanza)
	Route::get('/farmasi/set-harga', [\App\Http\Controllers\SetHargaObatController::class, 'index']);
	Route::post('/farmasi/set-harga/update-pengaturan', [\App\Http\Controllers\SetHargaObatController::class, 'updatePengaturanUmum']);
	Route::post('/farmasi/set-harga/update-margin-umum', [\App\Http\Controllers\SetHargaObatController::class, 'updateMarginUmum']);
	Route::get('/farmasi/set-harga/data-jenis', [\App\Http\Controllers\SetHargaObatController::class, 'dataJenis']);
	Route::post('/farmasi/set-harga/store-jenis', [\App\Http\Controllers\SetHargaObatController::class, 'storeJenis']);
	Route::delete('/farmasi/set-harga/delete-jenis/{kdjns}', [\App\Http\Controllers\SetHargaObatController::class, 'deleteJenis']);
	Route::get('/farmasi/set-harga/data-barang', [\App\Http\Controllers\SetHargaObatController::class, 'dataBarang']);
	Route::get('/farmasi/set-harga/data-monitoring-obat', [\App\Http\Controllers\SetHargaObatController::class, 'dataMonitoringObat']);
	Route::get('/farmasi/set-harga/search-barang', [\App\Http\Controllers\SetHargaObatController::class, 'searchBarang']);
	Route::post('/farmasi/set-harga/store-barang', [\App\Http\Controllers\SetHargaObatController::class, 'storeBarang']);
	Route::delete('/farmasi/set-harga/delete-barang/{kode_brng}', [\App\Http\Controllers\SetHargaObatController::class, 'deleteBarang']);
	Route::post('/farmasi/set-harga/apply-harga', [\App\Http\Controllers\SetHargaObatController::class, 'applyHarga']);
	Route::get('/farmasi/set-harga/simulate-price', [\App\Http\Controllers\SetHargaObatController::class, 'simulatePrice']);
	Route::get('/farmasi/set-harga/detail-obat/{kode_brng}', [\App\Http\Controllers\SetHargaObatController::class, 'detailHargaObat']);
	Route::get('/farmasi/set-embalase', [\App\Http\Controllers\SetHargaObatController::class, 'getSetEmbalase']);
	Route::post('/farmasi/set-embalase', [\App\Http\Controllers\SetHargaObatController::class, 'updateSetEmbalase']);

	// Laporan Penjualan Obat Per Item
	Route::get('/farmasi/laporan-penjualan-item', [\App\Http\Controllers\LaporanPenjualanItemController::class, 'index']);
	Route::get('/farmasi/laporan-penjualan-item/data', [\App\Http\Controllers\LaporanPenjualanItemController::class, 'data']);
	Route::get('/farmasi/laporan-penjualan-item/print', [\App\Http\Controllers\LaporanPenjualanItemController::class, 'print']);
	Route::get('/farmasi/laporan-penjualan-item/export', [\App\Http\Controllers\LaporanPenjualanItemController::class, 'exportExcel']);

	// Stok Opname
	Route::get('/farmasi/opname', [\App\Http\Controllers\OpnameController::class, 'index']);
	Route::get('/opname/data', [\App\Http\Controllers\OpnameController::class, 'data']);
	Route::get('/opname/get-items', [\App\Http\Controllers\OpnameController::class, 'getItems']);
	Route::post('/opname/store', [\App\Http\Controllers\OpnameController::class, 'store']);
	Route::post('/opname/delete', [\App\Http\Controllers\OpnameController::class, 'destroy']);

	// Mutasi Obat & BHP Antar Gudang/Depo (Khanza DlgMutasiBarang Standard)
	Route::get('/farmasi/mutasi', [\App\Http\Controllers\MutasiBarangController::class, 'index']);
	Route::get('/farmasi/mutasi/data', [\App\Http\Controllers\MutasiBarangController::class, 'data']);
	Route::get('/farmasi/mutasi/get-stok-asal', [\App\Http\Controllers\MutasiBarangController::class, 'getStokAsal']);
	Route::post('/farmasi/mutasi/store', [\App\Http\Controllers\MutasiBarangController::class, 'store']);
	Route::post('/farmasi/mutasi/delete', [\App\Http\Controllers\MutasiBarangController::class, 'destroy']);
	Route::get('/farmasi/mutasi/print', [\App\Http\Controllers\MutasiBarangController::class, 'print']);

	// Resep Obat
	Route::post('/resep/create', [ResepObatController::class, 'create']);
	Route::get('/resep/get', [ResepObatController::class, 'get']);
	Route::post('/resep/delete', [ResepObatController::class, 'delete']);
	Route::get('/resep/print', [ResepObatController::class, 'print']);
	Route::get('/resep/etiket/{no_resep?}', [ResepObatController::class, 'printEtiket']);
	Route::post('/resep/create-form-paket', [ResepObatController::class, 'createResepPaket']);
	Route::get('/resep/unvalidated', [ResepObatController::class, 'getUnvalidated']);
	Route::post('/resep/validate', [ResepObatController::class, 'validateResep']);
	Route::get('/resep/detail-validation', [ResepObatController::class, 'getDetailValidation']);
	Route::post('/resep/validate-adjust', [ResepObatController::class, 'validateResepWithAdjust']);

	Route::get('/resep/nomor/generate', [\App\Action\GenerateNoResep::class, 'handle']);

	// Resep Dokter (NON RACIKAN)
	Route::post('/resep/dokter/create', [ResepDokterController::class, 'create']);
	Route::get('/resep/dokter/get', [ResepDokterController::class, 'get']);
	Route::post('/resep/dokter/aturan-pakai', [ResepDokterController::class, 'storeAturanPakai']);
	Route::get('/resep/dokter/aturan-pakai', [ResepDokterController::class, 'masterAturanPakai']);
	Route::post('/resep/dokter/delete', [ResepDokterController::class, 'delete']);
	Route::post('/resep/dokter/update', [ResepDokterController::class, 'update']);

	// Resep Racikan
	Route::get('/resep/racikan/get', [ResepDokterRacikanController::class, 'get']);
	Route::post('/resep/racikan/create', [ResepDokterRacikanController::class, 'create']);
	Route::post('/resep/racikan/delete', [ResepDokterRacikanController::class, 'delete']);

	// Detail resep racikam
	Route::get('resep/racikan/detail/get', [ResepDokterRacikanDetailController::class, 'get']);
	Route::post('resep/racikan/detail/create', [ResepDokterRacikanDetailController::class, 'create']);
	Route::post('resep/racikan/detail/delete', [ResepDokterRacikanDetailController::class, 'delete']);

	// Metode Racikan
	Route::get('/metode/racik/get', [MetodeRacikController::class, 'get']);

	// FARMASI
	Route::get('farmasi/resep', [ResepObatController::class, 'index']);
	Route::get('farmasi/resep/pending-count', [ResepObatController::class, 'pendingCount']);
	Route::get('farmasi/resep/rekap', [ResepObatController::class, 'rekapIndex']);
	Route::get('farmasi/resep/rekap/data', [ResepObatController::class, 'rekapData']);
	Route::get('farmasi/resep/rekap/pdf', [ResepObatController::class, 'rekapPdf']);
	Route::get('farmasi/resep/get', [ResepObatController::class, 'get']);
	Route::get('farmasi/resep/etiket/{no_resep?}', [ResepObatController::class, 'printEtiket']);
	Route::get('farmasi/resep/telaah/{no_resep}', [ResepObatController::class, 'getTelaah']);
	Route::post('farmasi/resep/telaah', [ResepObatController::class, 'storeTelaah']);
	Route::get('farmasi/resep/penyerahan/print/{no_resep}', [ResepObatController::class, 'printPenyerahan']);
	Route::post('farmasi/resep/set/penyerahan', [ResepObatController::class, 'setPenyerahan']);
	Route::post('farmasi/resep/batal-validasi', [ResepObatController::class, 'batalValidasi']);

	// PERMINTAAN STOK OBAT PASIEN (UDD)
	Route::get('/permintaan-stok-obat/get', [PermintaanStokObatPasienController::class, 'get']);
	Route::get('/permintaan-stok-obat/detail', [PermintaanStokObatPasienController::class, 'getDetail']);
	Route::post('/permintaan-stok-obat/simpan', [PermintaanStokObatPasienController::class, 'simpan']);
	Route::delete('/permintaan-stok-obat/hapus', [PermintaanStokObatPasienController::class, 'hapus']);
	Route::post('/permintaan-stok-obat/validasi', [PermintaanStokObatPasienController::class, 'validasi']);
	Route::post('/permintaan-stok-obat/batal-validasi', [PermintaanStokObatPasienController::class, 'batalValidasi']);
	Route::get('/permintaan-stok-obat/stok-pasien', [PermintaanStokObatPasienController::class, 'getStokPasien']);
	Route::post('/permintaan-stok-obat/berikan-obat', [PermintaanStokObatPasienController::class, 'berikanObatPasien']);
	Route::post('/permintaan-stok-obat/batal-beri-obat', [PermintaanStokObatPasienController::class, 'batalBeriObatPasien']);

	// Template Racikan
	Route::get('farmasi/racik/template', [EfktpTemplateRacikanController::class, 'index']);
	Route::get('resep/racikan/template/get', [EfktpTemplateRacikanController::class, 'get']);
	Route::get('resep/racikan/template/search', [EfktpTemplateRacikanController::class, 'search']);
	Route::post('resep/racikan/template/create', [EfktpTemplateRacikanController::class, 'create']);
	Route::post('resep/racikan/template/update', [EfktpTemplateRacikanController::class, 'update']);
	Route::post('resep/racikan/template/delete', [EfktpTemplateRacikanController::class, 'delete']);

	Route::group(['prefix' => 'lab'], function () {

		Route::get('/jenis/get', [JnsPerawatanLabController::class, 'get']);
		Route::get('/jenis/template/get', [JnsPerawatanLabController::class, 'getTemplate']);
		Route::get('/periksa', [PeriksaLabController::class, 'index']);
		Route::get('/periksa/list', [PeriksaLabController::class, 'listDataTable']);
		Route::get('/periksa/get', [PeriksaLabController::class, 'get']);
		Route::get('/periksa/cetak', [PeriksaLabController::class, 'cetakHasilPeriksa']);

		Route::group(['prefix' => 'permintaan'], function () {
			Route::get('/', [PermintaanLabController::class, 'index']);
			Route::get('/pending-count', [PermintaanLabController::class, 'pendingCount']);
			Route::get('/get', [PermintaanLabController::class, 'get']);
			Route::get('/test', [PermintaanLabController::class, 'createPermintaan']);
			Route::post('/', [PermintaanLabController::class, 'create']);
			Route::post('/delete/{noorder}', [PermintaanLabController::class, 'delete']);
			Route::post('/pemeriksaan', [PermintaanPemeriksaanLabController::class, 'create']);
			Route::post('/detail', [DetailPermintaanLabController::class, 'create']);
			Route::get('/detail/{noorder}/{kd_jenis_prw?}', [DetailPermintaanLabController::class, 'get']);

			Route::get('/noorder', [PermintaanLabController::class, 'getNoOrder']);
			Route::post('/sampel', [LabProcessController::class, 'updateSampel']);
			Route::get('/form-hasil/{noorder}', [LabProcessController::class, 'getFormHasil']);
			Route::post('/hasil', [LabProcessController::class, 'simpanHasil']);
			Route::get('/cetak/{noorder}', [LabProcessController::class, 'cetakHasil']);
		});
	});

	Route::post('upload', [UploadController::class, 'upload']);
	Route::get('upload', [UploadController::class, 'get']);
	Route::post('upload/delete/{id}', [UploadController::class, 'delete']);

	Route::get('berkas/penunjang/kategori', [EfktpKategoriBerkasPenunjangController::class, 'get']);
	Route::get('berkas/penunjang/kategori/first', [EfktpKategoriBerkasPenunjangController::class, 'getFirst']);
	Route::post('berkas/penunjang/kategori', [EfktpKategoriBerkasPenunjangController::class, 'create']);

	Route::get('icare', [Icare::class, 'get']);

	// SURAT SAKIT
	Route::get('surat/sakit', [SuratSakitController::class, 'get']);
	Route::get('surat/sakit/setnomor', [SuratSakitController::class, 'setNoSurat']);
	Route::get('surat/sakit/print/{noSurat?}', [SuratSakitController::class, 'print'])->where('noSurat', '.*');
	Route::post('surat/sakit', [SuratSakitController::class, 'create']);
	Route::post('surat/sakit/delete/{noSurat}', [SuratSakitController::class, 'delete'])->where('noSurat', '.*');

	// SUrat Sehat
	Route::get('surat/sehat', [SuratSehatController::class, 'get']);
	Route::post('surat/sehat', [SuratSehatController::class, 'create']);
	Route::get('surat/sehat/setnomor', [SuratSehatController::class, 'setNoSurat']);
	Route::get('surat/sehat/print/{noSurat?}', [SuratSehatController::class, 'print'])->where('noSurat', '.*');
	Route::post('surat/sehat/delete/{noSurat}', [SuratSehatController::class, 'delete'])->where('noSurat', '.*');
	Route::get('surat/sehat/{noSurat}', [SuratSehatController::class, 'getSurat'])->where('noSurat', '.*');

	Route::get('ranap', function () {
		return view('content.kamarInap');
	});
	Route::get('kamar/inap/get', [KamarInapController::class, 'get']);
	Route::get('kamar/inap/detail', [KamarInapController::class, 'getDetail']);
	Route::post('kamar/inap/pulangkan', [KamarInapController::class, 'pulangkan']);
	Route::post('kamar/inap/pindah', [KamarInapController::class, 'pindahKamar']);
	Route::post('kamar/inap/create', [KamarInapController::class, 'create']);
	Route::get('kamar/ketersediaan', [KamarInapController::class, 'getKamarKosong']);

	// MASTER KAMAR & BED (DlgKamar SIMRS Khanza)
	Route::get('kamar', [\App\Http\Controllers\KamarController::class, 'index']);
	Route::get('kamar/data', [\App\Http\Controllers\KamarController::class, 'data']);
	Route::get('kamar/stats', [\App\Http\Controllers\KamarController::class, 'stats']);
	Route::get('kamar/auto-kode', [\App\Http\Controllers\KamarController::class, 'autoKode']);
	Route::post('kamar/store', [\App\Http\Controllers\KamarController::class, 'store']);
	Route::put('kamar/update/{kd_kamar}', [\App\Http\Controllers\KamarController::class, 'update']);
	Route::post('kamar/update-status', [\App\Http\Controllers\KamarController::class, 'updateStatus']);
	Route::delete('kamar/destroy/{kd_kamar}', [\App\Http\Controllers\KamarController::class, 'destroy']);
	Route::post('kamar/restore/{kd_kamar}', [\App\Http\Controllers\KamarController::class, 'restore']);
	Route::get('kamar/bangsal', [\App\Http\Controllers\KamarController::class, 'getBangsal']);

	// MASTER BANGSAL
	Route::get('bangsal/list', [\App\Http\Controllers\BangsalController::class, 'index'])->name('bangsal.list');
	Route::post('bangsal/store', [\App\Http\Controllers\BangsalController::class, 'store'])->name('bangsal.store');
	Route::put('bangsal/update/{kd_bangsal}', [\App\Http\Controllers\BangsalController::class, 'update'])->name('bangsal.update');
	Route::delete('bangsal/destroy/{kd_bangsal}', [\App\Http\Controllers\BangsalController::class, 'destroy'])->name('bangsal.destroy');

	Route::get('pemeriksaan/ranap', [PemeriksaanRanapController::class, 'get']);
	Route::get('pemeriksaan/ranap/print/{no_rawat?}', [PemeriksaanRanapController::class, 'printCppt'])->where('no_rawat', '.*');
	Route::post('pemeriksaan/ranap', [PemeriksaanRanapController::class, 'create']);
	Route::post('pemeriksaan/ranap/update', [PemeriksaanRanapController::class, 'update']);
	Route::post('pemeriksaan/ranap/delete', [PemeriksaanRanapController::class, 'delete']);
	Route::post('pemeriksaan/ranap/verifikasi', [PemeriksaanRanapController::class, 'verifikasi']);
	Route::post('pemeriksaan/ranap/verifikasi-semua', [PemeriksaanRanapController::class, 'verifikasiSemua']);

	// TINDAKAN DOKTER
	Route::post('pemeriksaan/tindakan-dokter', [\App\Http\Controllers\TindakanDokterController::class, 'create']);
	Route::get('pemeriksaan/tindakan-dokter/get', [\App\Http\Controllers\TindakanDokterController::class, 'get']);
	Route::get('pemeriksaan/tindakan-dokter/history', [\App\Http\Controllers\TindakanDokterController::class, 'history']);
	Route::delete('pemeriksaan/tindakan-dokter/delete', [\App\Http\Controllers\TindakanDokterController::class, 'delete']);

	// TINDAKAN RANAP
	Route::get('pemeriksaan/tindakan-ranap/get', [\App\Http\Controllers\TindakanRanapController::class, 'get']);
	Route::post('pemeriksaan/tindakan-ranap/create', [\App\Http\Controllers\TindakanRanapController::class, 'create']);
	Route::post('pemeriksaan/tindakan-ranap/delete', [\App\Http\Controllers\TindakanRanapController::class, 'delete']);

	// PEMBERIAN OBAT & BHP RANAP (DlgPemberianObat Khanza)
	Route::get('kamar-inap/pemberian-obat/data', [\App\Http\Controllers\PemberianObatRanapController::class, 'getData']);
	Route::get('kamar-inap/pemberian-obat/cari-barang', [\App\Http\Controllers\PemberianObatRanapController::class, 'cariBarang']);
	Route::post('kamar-inap/pemberian-obat/simpan', [\App\Http\Controllers\PemberianObatRanapController::class, 'simpan']);
	Route::delete('kamar-inap/pemberian-obat/hapus', [\App\Http\Controllers\PemberianObatRanapController::class, 'hapus']);

	//RESUME MEDIS
	Route::get('resume/medis', [\App\Http\Controllers\ResumeMedisController::class, 'get']);
	Route::post('resume/medis', [\App\Http\Controllers\ResumeMedisController::class, 'create']);

	// RUJUK INTERNAL POLI
	Route::get('/rujuk/internal/poli', [RujukInternalController::class, 'get']);
	Route::post('/rujuk/internal/poli', [RujukInternalController::class, 'create']);
	Route::get('/rujuk/internal/poli/show', [RujukInternalController::class, 'show']);
	Route::post('/rujuk/internal/poli/delete', [RujukInternalController::class, 'delete']);
	Route::post('/rujuk/internal/poli/update', [RujukInternalController::class, 'update']);
	// RUJUK KELUAR
	Route::get('/rujuk/keluar', [RujukController::class, 'get']);
	Route::post('/rujuk/keluar', [RujukController::class, 'create']);
	Route::post('/rujuk/keluar/delete', [RujukController::class, 'delete']);
	Route::get('/rujuk/keluar/detail', [RujukController::class, 'detail']);
	Route::get('/rujuk/keluar/nomor', [RujukController::class, 'setNoRujuk']);
	Route::get('/rujuk/keluar/keterangan', [RujukController::class, 'getKeterangan']);
	Route::get('/rujuk/keluar/faskes', [RujukController::class, 'getFaskesRujuk']);
	Route::get('/rujuk/keluar/print', [RujukController::class, 'print']);

	Route::get('/pcare/pendaftaran', [PcarePendaftaranController::class, 'index']);
	Route::post('/pcare/pendaftaran', [PcarePendaftaranController::class, 'create']);
	Route::get('/pcare/pendaftaran/get', [PcarePendaftaranController::class, 'get']);
	Route::post('/pcare/pendaftaran/delete', [PcarePendaftaranController::class, 'delete']);

	// PCARE KUNJUNGAN
	Route::get('/pcare/kunjungan', [PcareKunjunganController::class, 'index']);
	Route::post('/pcare/kunjungan', [PcareKunjunganController::class, 'create']);
	Route::post('/pcare/kunjungan/update', [PcareKunjunganController::class, 'update']);
	Route::get('/pcare/kunjungan/get', [PcareKunjunganController::class, 'get']);
	Route::post('/pcare/kunjungan/delete/{noKunjungan}', [PcareKunjunganController::class, 'delete']);
	Route::post('/pcare/kunjungan/print/{noKunjungan}', [PcareKunjunganController::class, 'print']);

	// PCARE KUNJUNGAN RUJUK SUBSPESIALIS
	Route::post('/pcare/kunjungan/rujuk/subspesialis/', [PcareRujukSubspesialisController::class, 'create']);
	Route::post('/pcare/kunjungan/rujuk/subspesialis/update', [PcareRujukSubspesialisController::class, 'update']);
	Route::post('/pcare/kunjungan/rujuk/subspesialis/delete/{noKunjungan}', [PcareRujukSubspesialisController::class, 'delete']);
	Route::get('/pcare/kunjungan/rujuk/subspesialis/print', [PcareRujukSubspesialisController::class, 'print']);
	Route::get('/pcare/kunjungan/rujuk/subspesialis/riwayat/{no_rkm_medis}', [PcareRujukSubspesialisController::class, 'getAll']);

	// MAPPING
	Route::get('mapping/pcare/poliklinik', [MappingPoliklinikPcareController::class, 'get']);
	Route::get('mapping/pcare/poliklinik/table', [MappingPoliklinikPcareController::class, 'getPoliklinikForMapping']);
	Route::post('mapping/pcare/poliklinik', [MappingPoliklinikPcareController::class, 'store']);
	Route::post('mapping/pcare/poliklinik/delete', [MappingPoliklinikPcareController::class, 'delete']);
	Route::get('mapping/pcare/dokter', [MapingDokterController::class, 'get']);
	Route::get('mapping/pcare/dokter/table', [MapingDokterController::class, 'getDokterForMapping']);
	Route::post('mapping/pcare/dokter', [MapingDokterController::class, 'store']);
	Route::post('mapping/pcare/dokter/delete', [MapingDokterController::class, 'delete']);
	Route::get('mapping/pcare/obat', [MappingObatPcareController::class, 'get']);
	Route::post('mapping/pcare/obat', [MappingObatPcareController::class, 'create']);
	Route::post('mapping/pcare/obat/delete/{kdBarang}', [MappingObatPcareController::class, 'delete']);
	
	// SATU SEHAT
	Route::get('satusehat/pasien', [Bridging\SatuSehat::class, 'patientIndex']);
	Route::get('satusehat/pasien/data', [Bridging\SatuSehat::class, 'getPatient']);
	
	Route::get('satusehat/mapping/organisasi', [Bridging\SatuSehat::class, 'index']);
	Route::get('satusehat/mapping/organisasi/data', [Bridging\SatuSehat::class, 'getData']);
	Route::get('satusehat/mapping/organisasi/all', [Bridging\SatuSehat::class, 'getOrganizations']);
	Route::post('satusehat/mapping/organisasi', [Bridging\SatuSehat::class, 'map']);

	Route::get('satusehat/mapping/lokasi', [Bridging\SatuSehat::class, 'locationIndex']);
	Route::get('satusehat/mapping/lokasi/data', [Bridging\SatuSehat::class, 'getLocationData']);
	Route::post('satusehat/mapping/lokasi', [Bridging\SatuSehat::class, 'mapLocation']);

	Route::get('satusehat/encounter', [Bridging\SatuSehat::class, 'encounterIndex'])->name('satusehat.encounter.index');
	Route::get('satusehat/encounter/data', [Bridging\SatuSehat::class, 'getEncounterData'])->name('satusehat.encounter.data');
	Route::post('satusehat/encounter/sync', [Bridging\SatuSehat::class, 'syncEncounter'])->name('satusehat.encounter.sync');

	Route::get('satusehat/condition', [Bridging\SatuSehat::class, 'conditionIndex'])->name('satusehat.condition.index');
	Route::get('satusehat/condition/data', [Bridging\SatuSehat::class, 'getConditionData'])->name('satusehat.condition.data');
	Route::post('satusehat/condition/sync', [Bridging\SatuSehat::class, 'syncCondition'])->name('satusehat.condition.sync');

	// SatuSehat Procedure
	Route::get('satusehat/procedure', [Bridging\SatuSehat::class, 'procedureIndex'])->name('satusehat.procedure.index');
	Route::get('satusehat/procedure/data', [Bridging\SatuSehat::class, 'getProcedureData'])->name('satusehat.procedure.data');
	Route::post('satusehat/procedure/sync', [Bridging\SatuSehat::class, 'syncProcedure'])->name('satusehat.procedure.sync');
	Route::post('satusehat/procedure/sync-batch', [Bridging\SatuSehat::class, 'syncBatchProcedure'])->name('satusehat.procedure.sync-batch');

	// SatuSehat Immunization
	Route::get('satusehat/immunization', [Bridging\SatuSehatImmunizationController::class, 'immunizationIndex'])->name('satusehat.immunization.index');
	Route::get('satusehat/immunization/data', [Bridging\SatuSehatImmunizationController::class, 'getImmunizationData'])->name('satusehat.immunization.data');
	Route::post('satusehat/immunization/sync', [Bridging\SatuSehatImmunizationController::class, 'syncImmunization'])->name('satusehat.immunization.sync');
	Route::post('satusehat/immunization/sync-batch', [Bridging\SatuSehatImmunizationController::class, 'syncBatchImmunization'])->name('satusehat.immunization.sync-batch');
	Route::get('satusehat/mapping/vaksin', [Bridging\SatuSehatImmunizationController::class, 'mappingVaksinIndex'])->name('satusehat.mapping.vaksin.index');
	Route::get('satusehat/mapping/vaksin/data', [Bridging\SatuSehatImmunizationController::class, 'getMappingVaksinData'])->name('satusehat.mapping.vaksin.data');
	Route::post('satusehat/mapping/vaksin', [Bridging\SatuSehatImmunizationController::class, 'saveMappingVaksin'])->name('satusehat.mapping.vaksin.save');
	Route::delete('satusehat/mapping/vaksin/{kode_brng}', [Bridging\SatuSehatImmunizationController::class, 'deleteMappingVaksin'])->name('satusehat.mapping.vaksin.delete');

	// SatuSehat AllergyIntolerance (Alergi Pasien)
	Route::get('satusehat/allergy', [Bridging\SatuSehatAllergyController::class, 'allergyIndex'])->name('satusehat.allergy.index');
	Route::get('satusehat/allergy/data', [Bridging\SatuSehatAllergyController::class, 'getAllergyData'])->name('satusehat.allergy.data');
	Route::post('satusehat/allergy/sync', [Bridging\SatuSehatAllergyController::class, 'syncSingle'])->name('satusehat.allergy.sync');
	Route::post('satusehat/allergy/sync-batch', [Bridging\SatuSehatAllergyController::class, 'syncBatch'])->name('satusehat.allergy.sync-batch');
	Route::get('satusehat/allergy/mapping', [Bridging\SatuSehatAllergyController::class, 'getMappings'])->name('satusehat.allergy.mapping');
	Route::post('satusehat/allergy/mapping/save', [Bridging\SatuSehatAllergyController::class, 'saveMapping'])->name('satusehat.allergy.mapping.save');
	Route::delete('satusehat/allergy/mapping/{id}', [Bridging\SatuSehatAllergyController::class, 'deleteMapping'])->name('satusehat.allergy.mapping.delete');

	// SatuSehat EpisodeOfCare (Episode Perawatan: ANC, TB, DM, HT)
	Route::get('satusehat/episode-of-care', [Bridging\SatuSehatEpisodeOfCareController::class, 'episodeIndex'])->name('satusehat.episode-of-care.index');
	Route::get('satusehat/episode-of-care/data', [Bridging\SatuSehatEpisodeOfCareController::class, 'getEpisodeData'])->name('satusehat.episode-of-care.data');
	Route::post('satusehat/episode-of-care/sync', [Bridging\SatuSehatEpisodeOfCareController::class, 'syncSingle'])->name('satusehat.episode-of-care.sync');
	Route::post('satusehat/episode-of-care/sync-batch', [Bridging\SatuSehatEpisodeOfCareController::class, 'syncBatch'])->name('satusehat.episode-of-care.sync-batch');

	Route::get('satusehat/observation-ttv', [Bridging\SatuSehat::class, 'observationTTVIndex'])->name('satusehat.observation-ttv.index');
	Route::get('satusehat/observation-ttv/data', [Bridging\SatuSehat::class, 'getObservationTTVData'])->name('satusehat.observation-ttv.data');
	Route::post('satusehat/observation-ttv/sync', [Bridging\SatuSehat::class, 'syncObservationTTV'])->name('satusehat.observation-ttv.sync');
	Route::post('satusehat/auto-sync', [Bridging\SatuSehat::class, 'autoSync'])->name('satusehat.auto-sync');

	Route::get('satusehat/medication', [Bridging\SatuSehat::class, 'medicationIndex'])->name('satusehat.medication.index');
	Route::get('satusehat/medication/lokal', [Bridging\SatuSehat::class, 'getObatLokal'])->name('satusehat.medication.lokal');
	Route::get('satusehat/medication/kfa', [Bridging\SatuSehat::class, 'searchKfa'])->name('satusehat.medication.kfa');
	Route::post('satusehat/medication/mapping', [Bridging\SatuSehat::class, 'saveMappingObat'])->name('satusehat.medication.mapping.save');
	Route::delete('satusehat/medication/mapping/{kode_brng}', [Bridging\SatuSehat::class, 'deleteMappingObat'])->name('satusehat.medication.mapping.delete');
	Route::post('satusehat/medication/sync', [Bridging\SatuSehat::class, 'sendMedication'])->name('satusehat.medication.sync');

	// SatuSehat Medication Request
	Route::get('satusehat/medication-request', [Bridging\SatuSehatMedicationController::class, 'medicationRequestIndex'])->name('satusehat.medication-request.index');
	Route::get('satusehat/medication-request/data', [Bridging\SatuSehatMedicationController::class, 'getMedicationRequestData'])->name('satusehat.medication-request.data');
	Route::post('satusehat/medication-request/sync', [Bridging\SatuSehatMedicationController::class, 'syncMedicationRequest'])->name('satusehat.medication-request.sync');
	Route::post('satusehat/medication-request/sync-batch', [Bridging\SatuSehatMedicationController::class, 'syncBatchMedicationRequest'])->name('satusehat.medication-request.sync-batch');

	// SatuSehat Medication Dispense
	Route::get('satusehat/medication-dispense', [Bridging\SatuSehatMedicationController::class, 'medicationDispenseIndex'])->name('satusehat.medication-dispense.index');
	Route::get('satusehat/medication-dispense/data', [Bridging\SatuSehatMedicationController::class, 'getMedicationDispenseData'])->name('satusehat.medication-dispense.data');
	Route::post('satusehat/medication-dispense/sync', [Bridging\SatuSehatMedicationController::class, 'syncMedicationDispense'])->name('satusehat.medication-dispense.sync');
	Route::post('satusehat/medication-dispense/sync-batch', [Bridging\SatuSehatMedicationController::class, 'syncBatchMedicationDispense'])->name('satusehat.medication-dispense.sync-batch');

	// SatuSehat ServiceRequest Lab
	Route::get('satusehat/servicerequest-lab', [Bridging\SatuSehatServiceRequestLabController::class, 'index'])->name('satusehat.servicerequest-lab.index');
	Route::get('satusehat/servicerequest-lab/data', [Bridging\SatuSehatServiceRequestLabController::class, 'getData'])->name('satusehat.servicerequest-lab.data');
	Route::post('satusehat/servicerequest-lab/send', [Bridging\SatuSehatServiceRequestLabController::class, 'send'])->name('satusehat.servicerequest-lab.send');
	Route::post('satusehat/servicerequest-lab/sync-batch', [Bridging\SatuSehatServiceRequestLabController::class, 'syncBatch'])->name('satusehat.servicerequest-lab.sync-batch');

	// SatuSehat Mapping Lab (LOINC & SNOMED CT)
	Route::get('satusehat/mapping/lab', [Bridging\SatuSehatServiceRequestLabController::class, 'mappingIndex'])->name('satusehat.mapping.lab.index');
	Route::get('satusehat/mapping/lab/data', [Bridging\SatuSehatServiceRequestLabController::class, 'getMappingData'])->name('satusehat.mapping.lab.data');
	Route::post('satusehat/mapping/lab', [Bridging\SatuSehatServiceRequestLabController::class, 'saveMapping'])->name('satusehat.mapping.lab.save');
	Route::delete('satusehat/mapping/lab/{id_template}', [Bridging\SatuSehatServiceRequestLabController::class, 'deleteMapping'])->name('satusehat.mapping.lab.delete');

	// SatuSehat RME (SSRME - National RME Viewer)
	Route::get('satusehat/rme/open', [Bridging\SatuSehatRmeController::class, 'openRme'])->name('satusehat.rme.open');
	Route::post('satusehat/rme/consent', [Bridging\SatuSehatRmeController::class, 'requestConsent'])->name('satusehat.rme.consent');


	// SETTING

	Route::get('/setting', [BridgingPcareSettingController::class, 'index']);
	Route::post('/setting/pcare', [BridgingPcareSettingController::class, 'create']);
	Route::get('/setting/pcare', [BridgingPcareSettingController::class, 'get']);
	Route::get('/setting/pcare/user', [BridgingPcareSettingController::class, 'getUser']);
	Route::post('/setting/antrean/video', function (Request $request) {
		$data = [
			'title' => 'video',
			'content' => $request['content'],
		];
		try {
			Storage::put('public/video.json', json_encode($data));
		} catch (Throwable $e) {
			return response()->json($e, 500);
		}
		return response()->json($data);
	});


	// EFKTP
	Route::post('pasien/alergi', [EfktpPcareAlergiController::class, 'create']);
	Route::get('pasien/alergi', [EfktpPcareAlergiController::class, 'get']);
	Route::post('pasien/catatan', [PasienController::class, 'saveCatatan'])->name('pasien.catatan.save');

	// BRIDGING
	Route::get('/bridging/pcare/dokter/{start?}/{limit?}', [Bridging\Dokter::class, 'dokter']);
	Route::get('/bridging/pcare/diagnosa/{diagnosa?}', [Bridging\Diagnosa::class, 'get']);
	Route::get('/bridging/pcare/alergi/{keyword?}', [Bridging\Alergi::class, 'get']);
	Route::get('/bridging/pcare/prognosa', [Bridging\Prognosa::class, 'get']);

	// PENDAFTARAN
	Route::get('/bridging/pcare/pendaftaran', [Bridging\Pendaftaran::class, 'get']);
	Route::get('/bridging/pcare/pendaftaran/cari', [Bridging\Pendaftaran::class, 'cariPeserta']);
	Route::get('/bridging/pcare/pendaftaran/tglDaftar/{tglDaftar?}/{start?}/{limit?}', [Bridging\Pendaftaran::class, 'getByTanggal']);
	Route::post('/bridging/pcare/pendaftaran', [Bridging\Pendaftaran::class, 'post']);
	Route::post('/bridging/pcare/pendaftaran/delete', [Bridging\Pendaftaran::class, 'delete']);
	Route::get('/bridging/pcare/pendaftaran/nourut/{noUrut}', [Bridging\Pendaftaran::class, 'getUrut']);

	// ANTREAN BPJS (ANTROL)
	Route::post('/bridging/antrean/add', [Bridging\Antrian::class, 'add']);
	Route::post('/bridging/antrean/panggil-sekali', [Bridging\Antrian::class, 'panggilSekali']);
	Route::post('/bridging/antrean/batal', [Bridging\Antrian::class, 'batal']);

	// PEMANGGIL ANTREAN LOKET (tb_list)
	Route::get('/antrean/loket/panggil', [AntreanLoketController::class, 'caller'])->name('antrean.loket.panggil');
	Route::post('/antrean/loket/call-next', [AntreanLoketController::class, 'callNext'])->name('antrean.loket.call-next');
	Route::post('/antrean/loket/recall', [AntreanLoketController::class, 'recall'])->name('antrean.loket.recall');
	Route::post('/antrean/loket/finish', [AntreanLoketController::class, 'finish'])->name('antrean.loket.finish');
	Route::post('/antrean/loket/skip', [AntreanLoketController::class, 'skip'])->name('antrean.loket.skip');

	// KUNJUNGAN
	Route::get('/bridging/pcare/kunjungan/nokunjungan', [Bridging\Kunjungan::class, 'getNoKunjungan']);
	Route::get('/bridging/pcare/kunjungan/{nokartu}', [Bridging\Kunjungan::class, 'get']);
	Route::delete('/bridging/pcare/kunjungan/{nokartu}', [Bridging\Kunjungan::class, 'get']);
	Route::post('/bridging/pcare/kunjungan/post', [Bridging\Kunjungan::class, 'post']);
	Route::post('/bridging/pcare/kunjungan/update', [Bridging\Kunjungan::class, 'put']);
	Route::post('/bridging/pcare/kunjungan/delete/{noKunjungan}', [Bridging\Kunjungan::class, 'delete']);
	Route::get('/bridging/pcare/kunjungan/rujukan/{noKunjungan}', [Bridging\Kunjungan::class, 'getRujukan']);

	// SPESIALIS
	Route::get('/bridging/pcare/spesialis', [Bridging\Spesialis::class, 'get']);
	Route::get('/bridging/pcare/spesialis/{kdSpesialis}/subspesialis', [Bridging\Spesialis::class, 'getSubspesialis']);
	Route::get('/bridging/pcare/spesialis/sarana', [Bridging\Spesialis::class, 'getsarana']);
	Route::get('/bridging/pcare/spesialis/rujukan', [Bridging\Spesialis::class, 'getFaskes']);
	Route::get('/bridging/pcare/spesialis/rujukan/khusus', [Bridging\Spesialis::class, 'getFaskesKhusus']);

	// POLI FKTP
	Route::get('/bridging/pcare/fktp/poli/{start?}/{limit?}', [Bridging\Poli::class, 'index']);
	Route::get('/bridging/pcare/tacc', [Bridging\Poli::class, 'tacc']);

	//REFERENSI SPESIALIS KHUSUS
	Route::get('/bridging/pcare/spesialis/khusus', [Bridging\Spesialis::class, 'getKhusus']);
	Route::get('/bridging/pcare/spesialis/rujuk/khusus', [Bridging\Spesialis::class, 'getFaskesKhusus']);

	// STATUS PULANG
	Route::get('/bridging/pcare/status/pulang/{status}', [Bridging\StatusPulang::class, 'get']);

	// PESERTA
	Route::get('/bridging/pcare/peserta/{noKartu}/{type?}', [Bridging\Peserta::class, 'index']);

	// OBAT
	Route::post('/bridging/pcare/obat', [Bridging\Obat::class, 'create']);
	Route::post('/bridging/pcare/obat/sync', [Bridging\Obat::class, 'syncByNoRawat']);
	Route::get('/bridging/pcare/obat/{keyword?}', [Bridging\Obat::class, 'get']);

	// KELOMPOK / CLUB PROLANIS
	Route::get('/bridging/pcare/kelompok/club/{kdProgram?}', [Bridging\Kelompok::class, 'getClub']);
	Route::get('/bridging/pcare/kelompok/kegiatan/{bulan?}', [Bridging\Kelompok::class, 'getKegiatan']);
	Route::get('/bridging/pcare/kelompok/peserta/{eduId}', [Bridging\Kelompok::class, 'getPeserta']);
	Route::post('/bridging/pcare/kelompok/kegiatan', [Bridging\Kelompok::class, 'storeKegiatan']);
	Route::post('/bridging/pcare/kelompok/peserta', [Bridging\Kelompok::class, 'storePeserta']);
	Route::delete('/bridging/pcare/kelompok/kegiatan/{eduId}', [Bridging\Kelompok::class, 'destroyKegiatan']);
	Route::delete('/bridging/pcare/kelompok/peserta/{eduId}/{noKartu}', [Bridging\Kelompok::class, 'destroyPeserta']);
});

Route::get('/pcare/kelompok', [Bridging\Kelompok::class, 'index']);

Route::get('/kyc', [\App\Http\Controllers\KycController::class, 'index']);

Route::get('/test/{no_resep}', [ResepObatController::class, 'copyResep']);

require 'Extras/web.php';
require 'Extras/jenis_perawatan.php';
require 'Extras/antrean.php';
require 'Extras/hasil_usg.php';
require 'Extras/paket_obat.php';
require 'Extras/tarif_lab.php';
