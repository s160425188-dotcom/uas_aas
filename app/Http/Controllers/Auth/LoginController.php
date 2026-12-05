<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    /**
     * [A07 – Identification & Authentication Failures]
     * Lapisan 1: throttle:login (rate limiter per email+IP, di route)
     * Lapisan 2: lockout akun di DB setelah N gagal berturut-turut
     * Lapisan 3: pesan error generik (tidak membocorkan apakah email terdaftar)
     * Lapisan 4: regenerasi session ID setelah login (anti session fixation)
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $cfg   = config('security.login');
        $email = strtolower($request->validated('email'));
        $user  = User::where('email', $email)->first();   // Eloquent -> prepared statement (A03)

        // Pesan sama untuk semua kegagalan agar tidak bisa dipakai user enumeration
        $generic = ValidationException::withMessages([
            'email' => 'Email atau password salah, atau akun terkunci sementara.',
        ]);

        // Akun sedang terkunci
        if ($user && $user->isLocked()) {
            AuditLog::record('login_blocked_locked', $user->id);
            throw $generic;
        }

        // Hanya user aktif yang boleh login
        $credentials = ['email' => $email, 'password' => $request->validated('password'), 'is_active' => true];

        if (! Auth::attempt($credentials)) {
            if ($user) {
                $user->failed_attempts++;
                if ($user->failed_attempts >= $cfg['lockout_after']) {
                    $user->locked_until    = now()->addMinutes($cfg['lockout_minutes']);
                    $user->failed_attempts = 0;
                }
                $user->save();
            }
            AuditLog::record('login_failed', $user?->id, ['email' => $email]);
            throw $generic;
        }

        // [A07] Regenerasi session ID agar session lama (jika sudah dicuri/ditanam) tidak valid
        $request->session()->regenerate();

        $authUser = $request->user();
        $authUser->forceFill(['failed_attempts' => 0, 'locked_until' => null, 'last_login_at' => now()])->save();
        AuditLog::record('login_success', $authUser->id);

        // Redirect berdasarkan role dari DB; bukan dari parameter ?redirect= (cegah open redirect)
        return redirect()->route('dashboard');
    }

    /** Logout via POST + CSRF (bukan GET) agar tidak bisa dipicu dari link/gambar eksternal. */
    public function destroy(\Illuminate\Http\Request $request): RedirectResponse
    {
        AuditLog::record('logout', $request->user()?->id);

        Auth::logout();
        $request->session()->invalidate();       // hancurkan sesi di server
        $request->session()->regenerateToken();  // CSRF token baru

        return redirect()->route('login');
    }
}