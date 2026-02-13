@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">📂 Kategori Buku</h5>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm shadow-sm">
            + Tambah Kategori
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
                        <th width="45%">Nama & Deskripsi</th>
                        <th width="20%" class="text-center">Total Buku</th>
                        <th width="30%" class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <span class="fw-bold text-dark">{{ $category->name }}</span>
                            @if($category->description && $category->description !== '-')
                                <span class="text-muted ms-2 small">— {{ $category->description }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php $jumlah = $category->books_count ?? $category->books->count(); @endphp
                            <span class="badge {{ $jumlah > 0 ? 'bg-info text-dark' : 'bg-light text-muted border' }} px-3 py-2 shadow-sm" 
                                  style="min-width: 90px; font-weight: 600; font-size: 0.85rem;">
                                <i class="fas fa-book me-1"></i> {{ $jumlah }} Buku
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center" style="gap: 12px;">
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning text-dark shadow-sm" style="min-width: 60px;">
                                    <i class="fas fa-edit"></i><br>Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger shadow-sm btn-delete text-white" 
                                            style="min-width: 60px;"
                                            data-count="{{ $jumlah }}">
                                        <i class="fas fa-trash"></i><br>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <p class="mb-0">Belum ada kategori yang ditambahkan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const count = parseInt(this.getAttribute('data-count'));
            
            if (count > 0) {
                alert('Kategori tidak bisa dihapus karena masih memiliki data buku!');
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
                    this.closest('form').submit();
                }
            }
        });
    });
</script>
@endsection