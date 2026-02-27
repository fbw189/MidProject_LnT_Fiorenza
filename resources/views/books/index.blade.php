@extends('layout.master')

@section('title','Daftar Karyawan')

@section('content')
<a href="/books/create" class="btn btn-outline-dark mb-3">Add New Data</a>

<table class="table table-light table-striped table-hover">
    <tr>
        <th>Nama Karyawan</th>
        <th>Umur Karyawan</th>
        <th>Alamat Karyawan</th>
        <th>Nomor Telp. Karyawan</th>
        <th></th>
    </tr>

    @foreach ($books as $book)
    <tr>
        <td>{{ $book->nama }}</td>
        <td>{{ $book->umur }}</td>
        <td>{{ $book->alamat }}</td>
        <td>{{ $book->telepon }}</td>
        <td>
            <a href="/books/{{ $book->id }}/edit" class="btn btn-outline-primary btn-sm">Edit Data</a>
            <form action="/books/{{ $book->id }}/delete"
                method="POST"
                style="display:inline;"
                onsubmit="return confirm('Are you sure you want to delete this data');"
                >
                @csrf
                <button class="btn btn-outline-info btn-sm">Delete Data</button>
            </form>       
        </td>
    </tr>
    @endforeach
</table>
@endsection