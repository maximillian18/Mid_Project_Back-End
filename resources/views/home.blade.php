@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow border-0 bg-primary h-100">
            <div class="card-body py-4">
                <h6 class="text-white fw-bold small">Stok Buku</h6>
                <h2 class="fw-bold mb-0 text-white">{{ $total_books }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 h-100" style="background-color: #6610f2;">
            <div class="card-body py-4">
                <h6 class="text-white fw-bold small">Jumlah Buku yang Dipinjam</h6>
                <h2 class="fw-bold mb-0 text-white">{{ $total_books_out }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 bg-success h-100">
            <div class="card-body py-4">
                <h6 class="text-white fw-bold small">Jumlah Anggota</h6>
                <h2 class="fw-bold mb-0 text-white">{{ $total_members }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 h-100" style="background-color: #e67e22;">
            <div class="card-body py-4">
                <h6 class="text-white fw-bold small">Jumlah Peminjaman Aktif</h6>
                <h2 class="fw-bold mb-0 text-white">{{ $total_borrowings }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 font-weight-bold text-primary">Pinjaman Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Anggota</th>
                        <th>Buku (Qty)</th>
                        <th>Tgl Pinjam</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_borrowings as $borrow)
                    <tr>
                        <td><strong>{{ $borrow->member->name }}</strong></td>
                        <td>
                            @foreach($borrow->details as $detail)
                                <span class="badge bg-light text-dark border">{{ $detail->book->title }} ({{ $detail->quantity }})</span>
                            @endforeach
                        </td>
                        <td>{{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}</td>
                        <td class="text-center">
                            @if($borrow->status == 'borrowed')
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            @else
                                <span class="badge bg-success">Sudah Kembali</span>
                            @endif
                        </td> 
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas terbaru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection