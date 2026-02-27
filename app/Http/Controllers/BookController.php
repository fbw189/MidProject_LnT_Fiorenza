<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        $books = Book::all();
        return view('books.index', compact ('books'));
    }

    public function create() {
        return view('books.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string|min:5|max:20',
            'umur' => 'required|integer|min:20',
            'alamat' => 'required|string|min:10|max:40',
            'telepon' => 'required|string|min:9|max:12|regex:/^08/'
        ]);

        Book::create($request->all());
        return redirect('/books');
    }

    public function edit($id){
        $book = Book::find($id);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'nama' => 'required|string|min:5|max:20',
            'umur' => 'required|integer|min:20',
            'alamat' => 'required|string|min:10|max:40',
            'telepon' => 'required|string|min:9|max:12|regex:/^08/'
        ]);

        Book::find ($id)->update($request->all());
        return redirect('/books');
    }

    public function destroy($id){
        Book::find($id)->delete();
        return redirect('/books');
    }
}
