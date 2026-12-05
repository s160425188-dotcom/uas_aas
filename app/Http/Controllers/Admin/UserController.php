<?php
namespace App\Http\Controllers\Admin;

use App\Helpers\SecureUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\{AuditLog, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            // [A01] Pegawai hanya melihat daftar customer; data admin/pegawai lain tidak diekspos
            ->when(auth()->user()->isPegawai(), fn ($q) => $q->where('role', 'customer'))
            ->when($request->filled('q'), function ($q) use ($request) {
                // Binding parameter otomatis (A03). Wildcard LIKE milik user di-escape.
                $term = addcslashes($request->string('q')->toString(), '%_\\');
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
            })
            ->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->authorize('viewAny', User::class);
        return view('admin.users.create');
    }

    public function store(UserRequest $request)
    {
        $this->authorize('viewAny', User::class);
        $data = $request->validated();

        $user = new User(collect($data)->only(['name', 'email', 'password', 'phone', 'address'])->all());

        // [A01] Hanya Admin yang boleh menentukan role. Pegawai selalu membuat 'customer'.
        $user->role      = auth()->user()->isAdmin() ? ($data['role'] ?? 'customer') : 'customer';
        $user->is_active = $request->boolean('is_active', true);

        if ($request->hasFile('avatar')) {
            $user->avatar = SecureUpload::storeImage($request->file('avatar'), 'avatars');
        }
        $user->save();

        AuditLog::record('user_created', auth()->id(), ['target' => $user->id, 'role' => $user->role]);
        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    /**
     * [A01 – IDOR] Route model binding menemukan user berdasarkan ID, lalu Policy memastikan
     * actor berhak atas target tersebut. Pegawai yang mengganti ID di URL ke ID admin -> 403.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorize('update', $user);
        $data = $request->validated();

        $user->fill(collect($data)->only(['name', 'email', 'phone', 'address'])->all());

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        // [A01] Perubahan role & status aktif hanya lewat Gate 'changeRole' (khusus Admin, bukan diri sendiri)
        if (Gate::allows('changeRole', $user)) {
            if (isset($data['role']) && $data['role'] !== $user->role) {
                AuditLog::record('role_changed', auth()->id(), ['target' => $user->id, 'from' => $user->role, 'to' => $data['role']]);
                $user->role = $data['role'];
            }
            $user->is_active = $request->boolean('is_active');
        }

        if ($request->hasFile('avatar')) {
            $old = $user->avatar;
            $user->avatar = SecureUpload::storeImage($request->file('avatar'), 'avatars');
            SecureUpload::delete($old);   // hapus file lama setelah yang baru sukses
        }

        $user->save();
        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);   // admin tidak bisa dihapus; tidak bisa hapus diri sendiri; hanya admin
        AuditLog::record('user_deleted', auth()->id(), ['target' => $user->id]);
        $user->delete();                      // soft delete: riwayat transaksi tetap utuh
        return redirect()->route('users.index')->with('success', 'User dihapus.');
    }
}