@extends('layouts.master')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-5">
                    <h3 class="fw-bold text-center mb-4">Login User</h3>
                    
                    @if($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="********" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">Masuk Sekarang</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">Belum punya akun? <a href="/register" class="text-danger">Daftar di sini</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection