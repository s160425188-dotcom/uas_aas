<?php
use App\Http\Controllers\{HistoryController, PaymentController, PurchaseController, PurchaseOrderController, ReportController, SalesController};
use App\Http\Controllers\Admin\{CategoryController, ProductController, UserController};
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\{CatalogController, ProfileController};
use Illuminate\Support\Facades\Route;

// ---------- Tamu ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');
});

Route::redirect('/', '/login');

// ---------- Harus login & akun aktif ----------
Route::middleware(['auth', 'active'])->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'customer' => redirect()->route('catalog.index'),
            default    => redirect()->route('products.index'),
        };
    })->name('dashboard');

    // Profil sendiri (semua role)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('throttle:uploads');

    // ---------- Admin & Pegawai ----------
    Route::middleware('role:admin,pegawai')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show')
            ->middleware('throttle:uploads');
        Route::resource('users', UserController::class)->except('show');
    });

    // ---------- Customer ----------
    Route::middleware('role:customer')->group(function () {
        Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::get('/katalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');
    });

        // ---------- Admin & Pegawai ----------
    Route::middleware('role:admin,pegawai')->group(function () {
        // Penjualan
        Route::get('/penjualan', [SalesController::class, 'index'])->name('sales.index');
        Route::get('/penjualan/baru', [SalesController::class, 'create'])->name('sales.create');
        Route::post('/penjualan', [SalesController::class, 'store'])->name('sales.store');
        Route::post('/penjualan/{sale}/batal', [SalesController::class, 'cancel'])->name('sales.cancel')->whereNumber('sale');

        // Pembelian
        Route::get('/pembelian', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/pembelian/baru', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/pembelian', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/pembelian/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show')->whereNumber('purchase');
        Route::post('/pembelian/{purchase}/terima', [PurchaseController::class, 'receive'])->name('purchases.receive')->whereNumber('purchase');
        Route::post('/pembelian/{purchase}/batal', [PurchaseController::class, 'cancel'])->name('purchases.cancel')->whereNumber('purchase');

        // Persetujuan PO
        Route::post('/pesanan/{purchaseOrder}/setujui', [PurchaseOrderController::class, 'approve'])->name('po.approve')->whereNumber('purchaseOrder');
        Route::post('/pesanan/{purchaseOrder}/tolak', [PurchaseOrderController::class, 'reject'])->name('po.reject')->whereNumber('purchaseOrder');
        Route::post('/pesanan/{purchaseOrder}/selesai', [PurchaseOrderController::class, 'complete'])->name('po.complete')->whereNumber('purchaseOrder');

        // Verifikasi pembayaran
        Route::post('/pembayaran/{payment}/verifikasi', [PaymentController::class, 'verify'])->name('payments.verify')->whereNumber('payment');
        Route::post('/pembayaran/{payment}/tolak', [PaymentController::class, 'reject'])->name('payments.reject')->whereNumber('payment');

        // Laporan
        Route::get('/laporan/penjualan', [ReportController::class, 'index'])->name('reports.sales');
        Route::get('/laporan/penjualan/pdf', [ReportController::class, 'pdf'])->name('reports.sales.pdf');
    });

    // ---------- Customer ----------
    Route::middleware('role:customer')->group(function () {
        Route::get('/pesanan/baru', [PurchaseOrderController::class, 'create'])->name('po.create');
        Route::post('/pesanan', [PurchaseOrderController::class, 'store'])->name('po.store');
        Route::post('/pesanan/{purchaseOrder}/batal', [PurchaseOrderController::class, 'cancel'])->name('po.cancel')->whereNumber('purchaseOrder');
        Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');
    });

    // ---------- Semua role login; dibatasi Policy (cek kepemilikan) ----------
    Route::get('/penjualan/{sale}', [SalesController::class, 'show'])->name('sales.show')->whereNumber('sale');
    Route::get('/pesanan', [PurchaseOrderController::class, 'index'])->name('po.index');
    Route::get('/pesanan/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('po.show')->whereNumber('purchaseOrder');

    Route::post('/pembayaran/{type}/{id}', [PaymentController::class, 'store'])
        ->name('payments.store')->whereIn('type', ['sales', 'po', 'purchases'])->whereNumber('id')
        ->middleware('throttle:uploads');
    Route::get('/pembayaran/{payment}/bukti', [PaymentController::class, 'proof'])->name('payments.proof')->whereNumber('payment');
});