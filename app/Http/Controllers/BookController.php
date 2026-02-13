<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category')
            ->withCount(['borrowingDetails as active_borrows' => function($q) {
                $q->whereHas('borrowing', function($query) {
                    $query->where('status', 'borrowed');
                });
            }]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%')
                  ->orWhere('isbn', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|unique:books,isbn',
            'publisher'        => 'nullable|string|max:255',
            'publication_year' => 'required|integer',
            'stock'            => 'required|integer|min:0',
            'cover_image'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description'      => 'nullable|string',
        ]);

        $data = $request->all();
        $data['publisher'] = $request->publisher ?? '-';
        $data['description'] = $request->description ?? '-';

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $data['cover_image'] = $filename;
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|unique:books,isbn,' . $book->id,
            'publisher'        => 'nullable|string|max:255',
            'publication_year' => 'required|integer',
            'stock'            => 'required|integer|min:0',
            'cover_image'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description'      => 'nullable|string',
        ]);

        $data = $request->all();
        $data['publisher'] = $request->publisher ?? '-';
        $data['description'] = $request->description ?? '-';

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && File::exists(public_path('uploads/covers/' . $book->cover_image))) {
                File::delete(public_path('uploads/covers/' . $book->cover_image));
            }

            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $data['cover_image'] = $filename;
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $isBorrowed = $book->borrowingDetails()->whereHas('borrowing', function($q) {
            $q->where('status', 'borrowed');
        })->exists();

        if ($isBorrowed) {
            return back()->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam!');
        }

        if ($book->cover_image && File::exists(public_path('uploads/covers/' . $book->cover_image))) {
            File::delete(public_path('uploads/covers/' . $book->cover_image));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}