<?php
namespace App\Providers;

use App\Models\{Product, Purchase, PurchaseOrder, Sale, User, Payment};
use App\Policies\{PaymentPolicy, ProductPolicy, PurchaseOrderPolicy, SalePolicy, UserPolicy};
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, RateLimiter};
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Relation::morphMap([
            'sales'           => Sale::class,
            'purchase_orders' => PurchaseOrder::class,
            'purchases'       => Purchase::class,
        ]);

        Paginator::useBootstrapFive();
        // ---- Policy (anti-IDOR) ----
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Sale::class, SalePolicy::class);
        Gate::policy(PurchaseOrder::class, PurchaseOrderPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);

        // ---- Kebijakan password default (A07) ----
        Password::defaults(fn () => Password::min(10)->mixedCase()->numbers()->symbols()->uncompromised());

        // ---- Rate Limiter ----
        // [OWASP A07] Cegah brute force: kunci = email + IP, sehingga penyerang
        // tidak bisa mencoba password tanpa batas pada satu akun, dan satu IP
        // tidak bisa menyisir banyak akun.
        RateLimiter::for('login', function (Request $request) {
            $cfg   = config('security.login');
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute($cfg['max_attempts'])->by($email . '|' . $request->ip()),
                Limit::perMinute($cfg['max_attempts'] * 4)->by($request->ip()),
            ];
        });

        // Registrasi dibatasi agar tidak dipakai spam akun
        RateLimiter::for('register', fn (Request $r) => Limit::perHour(10)->by($r->ip()));

        // Upload dibatasi per user
        RateLimiter::for('uploads', fn (Request $r) =>
            Limit::perMinute(20)->by($r->user()?->id ?: $r->ip()));

        // Endpoint umum
        RateLimiter::for('api-web', fn (Request $r) =>
            Limit::perMinute(120)->by($r->user()?->id ?: $r->ip()));
    }
}