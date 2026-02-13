@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-primary">🪪 Profil Anggota</h5>
                <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-4 text-center">
                    <div class="col-12">
                        <div class="display-4 text-muted mb-2">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">{{ $member->name }}</h3>
                        <span class="badge bg-light text-primary border border-primary px-3 py-2 mt-2">
                            {{ $member->member_code }}
                        </span>
                    </div>
                </div>

                <hr class="opacity-75">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="small text-muted d-block">Email</label>
                        <div class="fw-bold"><i class="fas fa-envelope me-2 text-primary"></i>{{ $member->email }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small text-muted d-block">Nomor Telepon</label>
                        <div class="fw-bold"><i class="fas fa-phone-alt me-2 text-primary fa-flip-horizontal"></i>{{ $member->phone }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small text-muted d-block">Tanggal Bergabung</label>
                        <div class="fw-bold"><i class="fas fa-calendar-alt me-2 text-primary"></i>{{ \Carbon\Carbon::parse($member->join_date)->format('d F Y') }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small text-muted d-block">Alamat</label>
                        <div class="fw-bold"><i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $member->address }}</div>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-light rounded small">
                    <div class="row text-muted">
                        <div class="col-6">Dibuat pada: {{ $member->created_at->format('d/m/Y H:i') }}</div>
                        <div class="col-6 text-end">Terakhir diperbarui: {{ $member->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning text-dark px-4 shadow-sm">
                        <i class="fas fa-edit"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>

        <div class="card shadow border-0 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-primary">📚 Riwayat Peminjaman Buku</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="40%">Judul Buku</th>
                                <th width="20%">Tgl Pinjam</th>
                                <th width="20%">Tgl Kembali</th>
                                <th width="15%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @forelse($member->borrowings->sortByDesc('borrow_date') as $borrow)
                                @foreach($borrow->details as $detail)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $detail->book->title }}</div>
                                        <small class="text-muted">ISBN: {{ $detail->book->isbn }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d/m/Y') }}</td>
                                    <td>{{ $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->format('d/m/Y') : '-' }}</td>
                                    <td class="text-center">
                                        @if($borrow->status == 'borrowed')
                                            <span class="badge bg-warning text-dark fw-normal border border-warning">Sedang Dipinjam</span>
                                        @else
                                            <span class="badge bg-success fw-normal">Sudah Kembali</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle me-1"></i> Belum ada riwayat peminjaman untuk anggota ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection