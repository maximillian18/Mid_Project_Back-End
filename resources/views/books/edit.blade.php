@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-primary">📝 Edit Informasi Buku</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm border-0">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>
                                    {{ str_replace(
                                        ['The isbn field', 'The publication year field', 'is required', 'The cover image', 'field', 'The title'], 
                                        ['Kolom ISBN', 'Kolom Tahun Terbit', 'wajib diisi', 'File sampul', '', 'Judul'], 
                                        $error
                                    ) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">ISBN</label>
                                <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Penulis</label>
                                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Penerbit</label>
                                <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tahun Terbit</label>
                                <input type="number" name="publication_year" class="form-control" value="{{ old('publication_year', $book->publication_year) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Stok Tersedia</label>
                                <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Ganti Sampul (Opsional)</label>
                                <input type="file" name="cover_image" class="form-control" accept="image/*">
                                @if($book->cover_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('uploads/covers/' . $book->cover_image) }}" class="img-thumbnail" style="height: 60px;">
                                        <small class="text-muted ms-2">Sampul aktif</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-sync-alt me-1"></i> Update Buku
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-light border px-4 shadow-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection