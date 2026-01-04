@extends('layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">Tambah Data Produk</div>
        <div class="card-body">
            <form action="/produk" method="POST">
                @csrf
                <div class="row">
                    <div class="col-sm6">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control">
                            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" name="deskripsi" placeholder="Leave a comment here"  style="height: 100px"></textarea>
                                <label>Deskripsi</label>
                        </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control">
                        </div>
                    </div>
                    <div class="col-sm-12 mt-3">
                        <button type="submit" class="btn btn-danger">Tambah Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection