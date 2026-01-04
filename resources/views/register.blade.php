<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Rifaands Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{ --bs-primary: #ff6868ff; --bs-primary-700: #e84a4aff; }
        body { background: linear-gradient(135deg, #fff5fb 0%, #fde8f2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container-register { max-width: 400px; background: #ffffff; padding: 28px; border-radius: 10px; box-shadow: 0 8px 30px rgba(255,104,179,0.08); border: 1px solid rgba(255,104,179,0.12); }
        h2 { color: var(--bs-primary); text-align: center; margin-bottom: 18px; }
        .btn-primary { background-color: var(--bs-primary); border-color: var(--bs-primary); }
        .btn-primary:hover { background-color: var(--bs-primary-700); border-color: var(--bs-primary-700); }
    </style>
</head>
<body>
    <div class="container-register">
        <h2>Daftar Akun Baru</h2>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf 
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 text-white fw-bold">Daftar Sekarang</button>
        </form>
        <p class="text-center mt-3 small">Sudah punya akun? <a href="{{ url('/login') }}" style="color: var(--bs-primary);">Login di sini</a></p>
    </div>
</body>
</html>