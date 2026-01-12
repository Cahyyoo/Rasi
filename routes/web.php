<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;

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
    return redirect('logins');
});



route::get('/logins', [LoginController::class, 'index'])->name('login')->middleware('guest');
route::post('/logins', [LoginController::class, 'proses']);
route::get('/logout', [LoginController::class, 'logout']);

route::get('/home-admin', [AdminController::class, 'index'])->middleware('auth');
route::get('/home/data-siswa/{data}', [AdminController::class, 'data_siswa'])->middleware('auth');
route::get('/home/tambah-siswa', [AdminController::class, 'tambah_siswa'])->middleware('auth');
route::post('/home/store-siswa', [AdminController::class, 'store_siswa'])->middleware('auth');
route::get('/home/edit-siswa/{id}', [AdminController::class, 'edit_siswa'])->middleware('auth');
route::post('/home/update-siswa', [AdminController::class, 'update_siswa'])->middleware('auth');
route::get('/home/delete-siswa/{id}', [AdminController::class, 'delete_siswa'])->middleware('auth');

route::get('/home/data-guru', [AdminController::class, 'data_guru'])->middleware('auth');
route::get('/home/tambah-guru', [AdminController::class, 'tambah_guru'])->middleware('auth');
route::post('/home/store-guru', [AdminController::class, 'store_guru'])->middleware('auth');
route::get('/home/edit-guru/{id}', [AdminController::class, 'edit_guru'])->middleware('auth');
route::post('/home/update-guru', [AdminController::class, 'update_guru'])->middleware('auth');
route::get('/home/delete-guru/{id}', [AdminController::class, 'delete_guru'])->middleware('auth');

route::get('/home/data-rapor/{data}', [AdminController::class, 'data_rapor'])->middleware('auth');
route::get('/home/lihat-rapor/{id}', [AdminController::class, 'lihat_rapor'])->middleware('auth');
route::get('/home/cetakPDF/{id}', [AdminController::class, 'cetak_pdf'])->middleware('auth');



route::get('/home-guru', [GuruController::class, 'index'])->middleware('auth');
route::get('/home/data-rapor-wakel/{data}', [GuruController::class, 'data_rapors'])->middleware('auth');
route::get('/home/lihat-rapor-wakel/{id}', [GuruController::class, 'lihat_rapor'])->middleware('auth');
route::get('/home/cetakPDF-wakel/{id}', [AdminController::class, 'cetak_pdf'])->middleware('auth');
route::get('/home/penilaian-pk', [GuruController::class, 'penilaian_pk'])->middleware('auth');
route::post('/save-perencanaan' , [GuruController::class, 'save_perencanaan'])->middleware('auth');
route::post('/edit-perencanaan/{id}' , [GuruController::class, 'edit_perencanaan'])->middleware('auth');

route::get('/home/pengisian-pk', [GuruController::class, 'pengisian_pk'])->middleware('auth');
route::post('/edit-penilaian/{id}' , [GuruController::class, 'edit_penilaian'])->middleware('auth');

route::post('/getKelas', [GuruController::class, 'get_kelas'])->middleware('auth')->name('getkelas');
route::post('/getMapel', [GuruController::class, 'get_mapel'])->middleware('auth')->name('getmapel');
route::post('/getTable', [GuruController::class, 'get_table'])->middleware('auth')->name('gettable');

route::post('/getKelasPengisian', [GuruController::class, 'get_kelas_pengisian'])->middleware('auth')->name('getkelaspengisian');
route::post('/getMapelPengisian', [GuruController::class, 'get_mapel_pengisian'])->middleware('auth')->name('getmapelpengisian');
route::post('/getTablePengisian', [GuruController::class, 'get_table_pengisian'])->middleware('auth')->name('gettablepengisian');
route::post('/getTablePerencanaan', [GuruController::class, 'get_table_perencanaan'])->middleware('auth')->name('gettableperencanaan');

// route::get('/siswaSlug', [AdminController::class, 'checkSlug'])->middleware('auth');
