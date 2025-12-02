<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\PinjamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('ftik');
    return redirect('perpus');
})->middleware('auth');
// Route::get('/info', function () {
//     return view('info',['progdi'=>'TI']);
// });





// Route::get('/info/{kd}', [InfoController::class, 'infoMhs']);

// Route::get('/buku', function() {
//     return view('buku.add',[
//         'is_update' => 0,
//         'optkategori' => [
//             '' =>'-Pilih salah satu -',
//             'novel' => 'Novel',
//             'komik' => 'Komik',
//             'kamus' => 'Kamus',
//             'program' => 'Pemrograman'
//         ]
//     ]);
// });


// use App\Http\Controllers\BukuController;
Route::get('/buku', [BukuController::class, 'index'])->middleware('auth');
// Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/add', [BukuController::class, 'add_new']);
Route::post('/buku/save', [BukuController::class, 'save']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::get('/buku/delete/{id}', [BukuController::class, 'delete']);


// Route::get('/anggota', function() {
//     return view('anggota.add',[
//         'is_update' => 0,
//         'optprodi' => [
//             '' =>'-Pilih salah satu -',
//             'SI' => 'Sistem Informasi',
//             'TI' => 'Teknik Informatika',
//             'IK' => 'Ilmu Komunikasi'
//         ]
//     ]);
// });

// use App\Http\Controllers\AnggotaController;
Route::get('/anggota', [AnggotaController::class, 'index'])->middleware('auth');
// Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/add', [AnggotaController::class, 'add_new']);
Route::post('/anggota/save', [AnggotaController::class, 'save']);
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete']);
// Route::get('/pinjam', function() {
//     return view('pinjam/add',[
//         'optanggota' => [
//             '' => '-Pilih salah satu-',
//             '1' => 'G.211.23.0123 - Nur Hikmah',
//             '2' => 'G.111.23.0067 - Riana',
//         ],
//         'optbuku' => [
//             '' => '-Pilih salah satu-',
//             '1' => 'Donal Bebek - Disney',
//             '2' => 'UML - Rosa',
//             '3' => 'Pemrograman Web - April'
//         ],
//     ]);
// });

// use App\Http\Controllers\PinjamController;
Route::get('/pinjam', [PinjamController::class, 'index'])->middleware('auth');
// Route::get('/pinjam', [PinjamController::class, 'index']);
Route::get('/pinjam/add', [PinjamController::class, 'add']);
Route::post('/pinjam/save', [PinjamController::class, 'save']);

// Route::get('/perpus', function () {
//     return view('perpus.main');
// });

// use App\Http\Controllers\PerpusController;
// Route::get('perpus', [PerpusController::class, 'index']);
// Route::get('/login', function () {
//     return view('perpus.login');
// });
Route::get('perpus', [PerpusController::class, 'index'])->middleware('auth');

use App\Http\Controllers\LoginController;
Route::post('/login', [LoginController::class,'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);
Route::get('/login', [PerpusController::class, 'login'])->name('login')->middleware('guest');
// Route::get('/login', [PerpusController::class,'login'])->name('login');
