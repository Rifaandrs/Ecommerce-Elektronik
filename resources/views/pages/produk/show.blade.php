@extends('layouts.master')

@section('content')
    <h1>Daftar Produk Kami</h1>
    <hr>
    <!-- KET TOKO -->
      <div class="alert alert-danger">
        <b>Nama Toko : </b> {{$dataToko['nama_toko']}}
        <br>
        <b>Alamat : </b> {{$dataToko['alamat']}}
        <br>
        <b>Tipe Toko : </b> {{$dataToko['tipe_toko']}}
      </div>
    <!-- KET TOKO -->
    <!-- CARD -->
    <div class="card">
      <div class="card-header">
        Produk Rifaand's Shop
      </div>
      <div class="card-body">
            <table class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Nama Produk</th>
                  <th scope="col">Deskripsi</th>
                  <th scope="col">Harga</th>
                  <th scope="col">Stock</th>
                  <th scope="col">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($dataProduk as $produk)
                <tr>
                  <th scope="row">{{ $loop->iteration }}</th>
                  <td>{{ $produk->nama_produk }}</td>
                  <td width="300">{{ $produk->deskripsi_produk }}</td>
                  <td>{{ $produk->harga_produk }}</td>
                  <td>{{ $produk->stok_produk }}</td>
                  <td width="300">
                    <button type="button" class="btn btn-warning"><a href="{{ route('keranjang') }}">+Keranjang</button></a>
                    <button type="button" class="btn btn-success"><a href="{{ route('checkout') }}">Checkout</button></a>
                  </td>
                </tr> 
                @endforeach
              </tbody>
            </table>
        </div>
    </div>
    <!-- CARD -->
@endsection