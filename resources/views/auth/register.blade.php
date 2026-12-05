<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width:420px; margin-top:8vh">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h4 class="mb-3">Daftar Akun Customer</h4>
        @if ($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="100"></div>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="mb-3"><label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="new-password">
                <div class="form-text">Min. 10 karakter, huruf besar/kecil, angka, simbol.</div></div>
            <div class="mb-3"><label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password"></div>
            <button class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="mt-3 mb-0 text-center"><a href="{{ route('login') }}">Sudah punya akun? Masuk</a></p>
    </div></div>
</div>
</body>
</html>