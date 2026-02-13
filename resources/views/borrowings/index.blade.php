@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">📋 Riwayat Peminjaman</h5>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm shadow-sm">+ Pinjam Buku</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Anggota</th>
                        <th>Buku (Qty)</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-center" width="22%">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $row->member->name }}</strong></td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach($row->details as $detail)
                                    <li>• {{ $detail->book->title }} ({{ $detail->quantity }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($row->borrow_date)->format('d/m/Y') }}</td>
                        <td>{{ $row->return_date ? \Carbon\Carbon::parse($row->return_date)->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($row->status == 'borrowed')
                                <span class="badge bg-warning text-dark fw-normal border border-warning">Sedang Dipinjam</span>
                            @else
                                <span class="badge bg-success fw-normal">Sudah Kembali</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-3">
                                @if($row->status == 'borrowed')
                                <form action="{{ route('borrowings.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success shadow-sm" style="min-width: 85px;" 
                                            onclick="return confirm('Konfirmasi bahwa buku sudah dikembalikan?')">
                                        <i class="fas fa-check me-1"></i> Lunas
                                    </button>
                                </form>
                                @endif
                                
                                <form action="{{ route('borrowings.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus record peminjaman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm" style="min-width: 85px;">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection