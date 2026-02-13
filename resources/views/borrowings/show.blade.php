@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-primary">📄 Detail Transaksi #{{ $borrowing->id }}</h5>
                <a href="{{ route('borrowings.index') }}" class="btn btn-light btn-sm border">Kembali</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Informasi Anggota</p>
                        <h6 class="fw-bold mb-0">{{ $borrowing->member->name }}</h6>
                        <small>{{ $borrowing->member->member_code }}</small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-muted mb-1">Status Transaksi</p>
                        @if($borrowing->status == 'borrowed')
                            <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                        @else
                            <span class="badge bg-success">Sudah Dikembalikan</span>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Buku</th>
                                <th class="text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowing->details as $detail)
                            <tr>
                                <td>{{ $detail->book->title }}</td>
                                <td class="text-center">{{ $detail->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted d-block">Tanggal Pinjam:</small>
                            <strong>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d F Y') }}</strong>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted d-block">Tanggal Kembali:</small>
                            <strong>{{ $borrowing->return_date ? \Carbon\Carbon::parse($borrowing->return_date)->format('d F Y') : '-' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white py-3 text-center">
                @if($borrowing->status == 'borrowed')
                <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success px-4 shadow-sm">Proses Pengembalian</button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection