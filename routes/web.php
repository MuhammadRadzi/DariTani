<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminFarmerApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FarmerApplicationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\KebunSayaController;
use App\Http\Controllers\PesananMasukController;
use App\Http\Controllers\PesananSayaController;
use App\Http\Controllers\ProfilPetaniController;
use App\Http\Controllers\SeoController;



/*
|--------------------------------------------------------------------------
| Public routes (belum login)
|--------------------------------------------------------------------------
| Halaman login dipakai bersama oleh customer dan petani. Setelah login,
| petani diarahkan ke /kebun-saya dan customer ke /user (lihat AuthController).
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/privasi', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/syarat-ketentuan', [LegalController::class, 'terms'])->name('terms');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register.submit');
});

/*
|--------------------------------------------------------------------------
| Customer routes (butuh login)
|--------------------------------------------------------------------------
| Prioritas SA: Halaman Login & Halaman User jadi dulu sebelum halaman lain.
*/
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:customer'])->group(function () {  

    // Halaman User -- prioritas kedua sesuai saran SA
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user', [UserController::class, 'update'])->name('user.update');
    Route::post('/user/ajukan-petani', [FarmerApplicationController::class, 'store'])->name('user.ajukan-petani');

    // Halaman Produk -- sebenarnya halaman detail 1 kebun beserta produknya
    Route::get('/kebun/{farm}', [ProductController::class, 'show'])->name('kebun.show');

    // Halaman Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{cartItem}', [CartController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])->name('keranjang.destroy');

    // Checkout -- validasi "1 kebun per transaksi" ditangani di controller
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');

    // Halaman Riwayat Pesanan Pembeli (Pesanan Saya)
    Route::get('/pesanan', [PesananSayaController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{order}/batal', [PesananSayaController::class, 'cancel'])->name('pesanan.cancel');

    // Halaman Markah Petani (bookmark) -- untuk kebun (farm), bukan produk
    Route::get('/markah', [BookmarkController::class, 'index'])->name('markah.index');
    Route::post('/markah/{farm}', [BookmarkController::class, 'store'])->name('markah.store');
    Route::delete('/markah/{farm}', [BookmarkController::class, 'destroy'])->name('markah.destroy');
    Route::delete('/markah', [BookmarkController::class, 'destroyAll'])->name('markah.destroyAll');
});

/*
|--------------------------------------------------------------------------
| Farmer routes (butuh login sebagai petani)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:farmer'])->group(function () {
    Route::prefix('kebun-saya')->name('kebun-saya.')->group(function () {
        Route::get('/', [KebunSayaController::class, 'index'])->name('index');
        Route::put('/{farm}', [KebunSayaController::class, 'updateKebun'])->name('update');
        Route::post('/{farm}/produk', [KebunSayaController::class, 'storeProduk'])->name('produk.store');
        Route::put('/produk/{product}', [KebunSayaController::class, 'updateProduk'])->name('produk.update');
        Route::delete('/produk/{product}', [KebunSayaController::class, 'destroyProduk'])->name('produk.destroy');
    });

    Route::prefix('pesanan-masuk')->name('pesanan-masuk.')->group(function () {
        Route::get('/', [PesananMasukController::class, 'index'])->name('index');
        Route::patch('/{order}/status', [PesananMasukController::class, 'updateStatus'])->name('status');
    });

    Route::get('/profil-petani', [ProfilPetaniController::class, 'edit'])->name('profil-petani.edit');
    Route::put('/profil-petani', [ProfilPetaniController::class, 'update'])->name('profil-petani.update');
});

/*
|--------------------------------------------------------------------------
| Admin routes (butuh login sebagai admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::prefix('pengajuan-petani')->name('pengajuan-petani.')->group(function () {
        Route::get('/', [AdminFarmerApplicationController::class, 'index'])->name('index');
        Route::patch('/{farmerApplication}/approve', [AdminFarmerApplicationController::class, 'approve'])->name('approve');
        Route::patch('/{farmerApplication}/reject', [AdminFarmerApplicationController::class, 'reject'])->name('reject');
    });
});