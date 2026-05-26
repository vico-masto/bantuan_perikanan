<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\Auths;
use App\Http\Controllers\CetakController;
use App\Http\Controllers\DashboardController;

// use App\Http\Controllers\ProgramController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome2');
});
Route::get('/change-password', [Auths::class, 'changePassword'])->name('change-password');
Route::post('update-password', [Auths::class, 'updatePassword'])->middleware(['auth'])->name('update-password');

Route::get('biodata', [BiodataController::class, 'biodata'])->middleware(['auth'])->name('biodata');
Route::get('databio', [BiodataController::class, 'databio'])->middleware(['auth'])->name('databio');
Route::post('simpanBiodata', [BiodataController::class, 'store'])->middleware(['auth'])->name('simpanBiodata');
Route::post('editbio', [BiodataController::class, 'edit'])->middleware(['auth'])->name('editbio');
Route::post('updateBio', [BiodataController::class, 'update'])->middleware(['auth'])->name('updateBio');
Route::post('detailbio', [BiodataController::class, 'detail'])->middleware(['auth'])->name('detailbio');
Route::post('deleteBio', [BiodataController::class, 'hapus'])->middleware(['auth'])->name('deleteBio');
// Kelompok
Route::post('storeKelompok', [KelompokController::class, 'store'])->middleware(['auth'])->name('storeKelompok');
Route::get('kelompok', [KelompokController::class, 'index'])->middleware(['auth'])->name('kelompok');
Route::post('getidentitas', [KelompokController::class, 'getIdentitas'])->middleware(['auth'])->name('getIdentitas');
Route::post('detailkelompok', [KelompokController::class, 'detailkelompok'])->middleware(['auth'])->name('detailkelompok');
Route::post('editKelompok', [KelompokController::class, 'editKelompok'])->middleware(['auth'])->name('editKelompok');
Route::post('updateKelompok', [KelompokController::class, 'updates'])->middleware(['auth'])->name('updateKelompok');
Route::post('deleteKelompok', [KelompokController::class, 'deletes'])->middleware(['auth'])->name('deleteKelompok');
Route::get('datakelompok', [KelompokController::class, 'datakelompok'] )->middleware(['auth'])->name('datakelompok');
//
// Paket
Route::get('paket', [PaketController::class, 'index'])->middleware(['auth'])->name('paket');
Route::get('datapaket', [PaketController::class, 'data'])->middleware(['auth'])->name('datapaket');
// Route::post('storePaket', [PaketController::class, 'store'])->middleware(['auth'])->name('storePaket');
Route::post('storePaket', [PaketController::class, 'store'])->middleware(['auth'])->name('storePaket');
// Route::get('editpaket/{id}', [PaketController::class,'edits'])->middleware(['auth'])->name('editpaket');
Route::post('updates', [PaketController::class,'updates'])->middleware(['auth'])->name('updatespaket');
Route::post('getPaket', [PaketController::class,'getPaket'])->middleware(['auth'])->name('getPaket');
Route::post('edit_paket', [PaketController::class,'edits'])->middleware(['auth'])->name('edit_paket');
Route::post('deletePaket', [PaketController::class,'hapusPaket'])->middleware(['auth'])->name('deletePaket');
Route::post('update_paket', [PaketController::class,'updates'])->middleware(['auth'])->name('update_paket');

Route::post('storePenerimas', [PenerimaController::class, 'stores'])->middleware(['auth'])->name('storePenerimas');
// Route::get('penerima', [PenerimaController::class, 'index'])->middleware(['auth'])->name('penerima');
Route::get('inputPenerima', [PenerimaController::class, 'inputData'])->middleware(['auth'])->name('inputPenerima');
Route::post('inputPenerimas', [PenerimaController::class, 'storeDatas'])->middleware(['auth'])->name('inputPenerimas'); // + NPHD + BAST
Route::get('datapenerima', [PenerimaController::class, 'index'])->middleware(['auth'])->name('datapenerima');
Route::post('delete_kelompok', [PenerimaController::class, 'delete_kelompok'])->middleware(['auth'])->name('delete_kelompok');
Route::post('delete_solo', [PenerimaController::class, 'delete_solo'])->middleware(['auth'])->name('delete_solo');
Route::post('detailspek', [PenerimaController::class, 'detailspek'])->middleware(['auth'])->name('detailspek');
// filter Table Penerima
Route::post('filterPerorangan', [PenerimaController::class,'filterPerorangan'])->middleware(['auth'])->name('filterPerorangan');
Route::post('filterKelompok', [PenerimaController::class,'filterkelompok'])->middleware(['auth'])->name('filterKelompok');
// Perorangan
Route::get('inputPenerimaSolo', [PenerimaController::class, 'inputDataSolo'])->middleware(['auth'])->name('inputPenerimaSolo');
Route::post('saveSolo', [PenerimaController::class, 'storeSolo'])->middleware(['auth'])->name('saveSolo');
Route::get('penerimaSolo', [PenerimaController::class, 'dataSolo'])->middleware(['auth'])->name('penerimaSolo');
Route::post('dokumentasisolo', [PenerimaController::class, 'dokumentasisolo'])->middleware(['auth'])->name('dokumentasisolo');
Route::post('detailspeksolo', [PenerimaController::class, 'detailspeksolo'])->middleware(['auth'])->name('detailspeksolo');

// Program
Route::get('inputProgram', [ProgramController::class,'index'])->middleware(['auth'])->name('inputprogram');
Route::get('dataprogram', [ProgramController::class,'data'])->middleware(['auth'])->name('dataprogram');
Route::post('storeprogram', [ProgramController::class,'store'])->middleware(['auth'])->name('storeprogram');
Route::post('getPakets', [ProgramController::class,'getPakets'])->middleware(['auth'])->name('getPakets');
Route::post('editProgram', [ProgramController::class,'editProgram'])->middleware(['auth'])->name('editProgram');
Route::post('hapusProgram', [ProgramController::class,'hapusProgram'])->middleware(['auth'])->name('hapusProgram');
Route::get('getEditPakets', [ProgramController::class,'getEditPakets'])->middleware(['auth'])->name('getEditPakets');
Route::post('updateProgram', [ProgramController::class,'updates'])->middleware(['auth'])->name('updateProgram');


Route::get('exportPenerima', [ExportController::class, 'exportPenerima'])->name('exportPenerima');
Route::get('exportView', [ExportController::class, 'exportView'])->name('exportView');
Route::get('exportPerorangan', [ExportController::class, 'exportPerorangan'])->name('exportPerorangan');
Route::get('cetakSpekKelompok', [ExportController::class, 'cetakSpekKelompok'])->name('cetakSpekKelompok');
Route::get('cetakSpekSolo', [ExportController::class, 'cetakSpekSolo'])->name('cetakSpekSolo');

// Route::get('export_detail', [ExportController::class, 'export_detail'])->name('export_detail');
Route::post('pdfSolo', [CetakController::class, 'pdfSolo'])->middleware(['auth'])->name('pdfSolo');

Route::post('getKelurahan', [BiodataController::class, 'getKelurahan'])->middleware(['auth'])->name('getKelurahan');
Route::get('getIdent', [KelompokController::class, 'getIdent'])->name('getIdent');

Route::get('chart', [DashboardController::class, 'chart'])->name('chart');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
