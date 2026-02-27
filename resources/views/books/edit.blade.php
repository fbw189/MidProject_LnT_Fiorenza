@extends ('layout.master')

@section ('title', 'Edit Data')

@section ('content')
<h2>Edit Data</h2>



<form action="/books/{{ $book->id }}" method="POST">
    <style>
    .h6{
        font-size:16px;
    }
</style>

    @csrf
    <div class ="mb-3">
        <label for="" class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="{{  $book->nama }}">
        <h6>*terdiri atas 5-20 karakter</h6>
    </div>

     <div class ="mb-3">
        <label for="" class="form-label">Umur</label>
        <input type="number" name="umur" class="form-control" value="{{  $book->umur }}">
        <h6>*umur harus lebih besar dari 20 tahun</h6>
    </div>

     <div class ="mb-3">
        <label for="" class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{  $book->alamat }}">
        <h6>*terdiri atas 10-40 karakter</h6>
    </div>

     <div class ="mb-3">
        <label for="" class="form-label" font-style:bold>Nomor Telepon</label>
        <input type="text" name="telepon" class="form-control" value="{{  $book->telepon }}">
        <h6>*terdiri atas 9-12 karakter, pastikan diawali dengan 08</h6>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection