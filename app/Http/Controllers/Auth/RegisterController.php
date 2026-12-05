<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\{AuditLog, User};
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = new User([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],   // otomatis di-hash oleh cast 'hashed'
        ]);

        // [A01] Role DIPAKSA 'customer' di server. Registrasi publik tidak boleh membuat admin/pegawai,
        // apa pun yang dikirim client.
        $user->role      = 'customer';
        $user->is_active = true;
        $user->save();

        AuditLog::record('register', $user->id);

        Auth::login($user);
        $request->session()->regenerate();     // [A07] session baru setelah autentikasi

        return redirect()->route('dashboard');
    }
}