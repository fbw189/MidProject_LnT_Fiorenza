@extends('layout.master')

@section('title', 'Add New Data')

@section ('content')

<h2>Add New Data</h2>

<form action="/books" method="POST">
    @csrf
    <div class ="mb-3">
        <label for="" class="form-label">Nama</label>
        <input type="text" name="nama" id="" class="form-control">
        <h6>*terdiri atas 5-20 karakter</h6>
    </div>

    <div class ="mb-3">
        <label for="" class="form-label">Umur</label>
        <input type="number" name="umur" id="" class="form-control">
        <h6>*pastikan umur lebih dari 20 tahun</h6>
    </div>

    <div class ="mb-3">
        <label for="" class="form-label">Alamat</label>
        <input type="text" name="alamat" id="" class="form-control">
        <h6>*terdiri atas 10-40 karakter</h6>
    </div>

    <div class ="mb-3">
        <label for="" class="form-label">Nomor Telepon</label>
        <input type="text" name="telepon" id="" class="form-control">
        <h6>*terdiri atas 9-12 karakter, pastikan diawali dengan 08</h6>
    </div>

    <button class="btn btn-primary">Submit</button>
</form>

@endsection