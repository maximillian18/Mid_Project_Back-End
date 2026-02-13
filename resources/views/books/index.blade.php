@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('books.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Cari judul atau penulis..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select shadow-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 shadow-sm">Filter</button>
                <a href="{{ route('books.index') }}" class="btn btn-light border w-100 shadow-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">📚 Koleksi Buku Perpustakaan</h5>
        <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm shadow-sm">
            + Tambah Baru
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Cover</th>
                        <th width="35%">Informasi Buku</th>
                        <th width="15%">Kategori</th>
                        <th width="10%" class="text-center">Stok</th>
                        <th width="25%" class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                    <tr>
                        <td>{{ ($books->currentPage() - 1) * $books->perPage() + $loop->iteration }}</td>
                        <td>
                            @if($book->cover_image)
                                <img src="{{ asset('uploads/covers/' . $book->cover_image) }}" 
                                     alt="Cover" class="rounded shadow-sm" style="width: 50px; height: 70px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="width: 50px; height: 70px;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $book->title }}</div>
                            <small class="text-muted d-block">Penulis: {{ $book->author }}</small>
                            <small class="text-muted">ISBN: {{ $book->isbn }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark fw-normal">
                                {{ $book->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($book->stock <= 2)
                                <span class="badge bg-danger">{{ $book->stock }}</span>
                            @else
                                <span class="badge bg-light text-dark border px-3">{{ $book->stock }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center" style="gap: 12px;">
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning text-dark shadow-sm" style="min-width: 60px;">
                                    <i class="fas fa-edit"></i><br>Edit
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger shadow-sm btn-delete" 
                                            style="min-width: 60px;"
                                            data-borrowed="{{ $book->active_borrows }}">
                                        <i class="fas fa-trash"></i><br>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-book-open fa-3x mb-3 d-block opacity-25"></i>
                            Belum ada buku yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const borrowedCount = parseInt(this.getAttribute('data-borrowed'));
            if (borrowedCount > 0) {
                alert('Buku tidak bisa dihapus karena sedang dipinjam oleh anggota!');
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
                    this.closest('form').submit();
                }
            }
        });
    });
</script>
@endsection