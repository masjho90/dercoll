<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardProdukController;
use App\Http\Controllers\GaleriContoller;
use App\Models\Category;
use App\Models\Galery;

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

Route::get('/', function () {
    return view('home', [
        "title" => "Home"
    ]);
});

// Route::get('/home', function () {
//     return view('home',[
//         "title" => "Home"
//     ]);
// });

Route::get('/profil', function () {
    return view('profil', [
        "title" => "Profil"
    ]);
});

Route::get('/galeri', function () {
    return view('galeri', [
        "title" => "Galeri",
        'galeries' => Galery::paginate(6)
    ]);
});


Route::get('/produk', [ProdukController::class, 'index']);

// halaman single post dan untuk penamaan produksi itu bebas misal di ganti nama apa saja dan nanti namanya terkoneksi di postcontroller
Route::get('/produk/{produksi:slug}', [ProdukController::class, 'show']);

Route::get('/categories', function () {
    return view('categories', [
        'title' => 'Produk Categories',
        'categories' => Category::all()
    ]);
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');

Route::post('/login', [LoginController::class, 'authentication']);

Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');

Route::post('/register', [RegisterController::class, 'store']);

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth');

Route::resource('/dashboard/produks', DashboardProdukController::class)->middleware('auth');
Route::resource('/dashboard/galeri', GaleriContoller::class)->middleware('auth');