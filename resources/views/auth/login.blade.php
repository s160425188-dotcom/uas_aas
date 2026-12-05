<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width:420px; margin-top:12vh">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h4 class="mb-3">Masuk</h4>
        @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
            <div class="mb-3"><label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password"></div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-3 mb-0 text-center"><a href="{{ route('register') }}">Belum punya akun? Daftar</a></p>
    </div></div>
</div>
</body>
</html>