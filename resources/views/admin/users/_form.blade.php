@csrf
@isset($user) @method('PUT') @endisset

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required maxlength="100">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required maxlength="150">
    </div>
    <div class="col-md-6">
        <label class="form-label">Password @isset($user)<small class="text-muted">(kosongkan jika tidak diganti)</small>@endisset</label>
        <input type="password" name="password" class="form-control" autocomplete="new-password" @empty($user) required @endempty>
    </div>
    <div class="col-md-6">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
    </div>
    <div class="col-md-6">
        <label class="form-label">Telepon</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" maxlength="20">
    </div>

    {{-- Role: hanya Admin yang melihat dropdown ini (dan server tetap memverifikasi) --}}
    @if (auth()->user()->isAdmin() && (!isset($user) || auth()->id() !== $user->id))
        <div class="col-md-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                @foreach (['admin', 'pegawai', 'customer'] as $r)
                    <option value="{{ $r }}" @selected(old('role', $user->role ?? 'customer') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                       @checked(old('is_active', $user->is_active ?? true))>
                <label for="is_active" class="form-check-label">Aktif</label>
            </div>
        </div>
    @endif

    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="address" class="form-control" rows="2" maxlength="500">{{ old('address', $user->address ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Foto Profil (jpg, jpeg, png, webp; maks 2 MB)</label>
        <input type="file" name="avatar" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        @if (!empty($user?->avatar))
            <img src="{{ asset('storage/'.$user->avatar) }}" alt="" width="80" class="mt-2 rounded-circle">
        @endif
    </div>
</div>