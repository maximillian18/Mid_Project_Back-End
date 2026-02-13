@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">👥 Daftar Anggota Perpustakaan</h5>
        <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm shadow-sm">
            + Tambah Anggota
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
                        <th width="12%">Kode</th>
                        <th width="20%">Nama & Email</th>
                        <th width="15%">No. Telepon</th>
                        <th width="23%">Alamat</th>
                        <th width="12%">Bergabung</th> 
                        <th width="13%" class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                    <tr>
                        <td>{{ ($members->currentPage() - 1) * $members->perPage() + $loop->iteration }}</td>
                        <td><span class="badge bg-light text-primary border border-primary">{{ $member->member_code }}</span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $member->name }}</div>
                            <small class="text-muted"><i class="fas fa-envelope me-1"></i>{{ $member->email }}</small>
                        </td>
                        <td>
                            <i class="fas fa-phone-alt me-1 text-muted small fa-flip-horizontal"></i>{{ $member->phone }}
                        </td>
                        <td>
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ Str::limit($member->address, 40) }}
                            </small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($member->join_date)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center" style="gap: 12px;">
                                <a href="{{ route('members.show', $member->id) }}" class="btn btn-sm btn-info text-white shadow-sm" style="min-width: 60px;">
                                    <i class="fas fa-eye"></i><br>Detail
                                </a>

                                <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-warning text-dark shadow-sm" style="min-width: 60px;">
                                    <i class="fas fa-edit"></i><br>Edit
                                </a>

                                <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger shadow-sm btn-delete-member text-white" 
                                            style="min-width: 60px;"
                                            data-active="{{ $member->active_loans_count ?? 0 }}">
                                        <i class="fas fa-trash"></i><br>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Belum ada data anggota yang terdaftar.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $members->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-delete-member').forEach(button => {
        button.addEventListener('click', function() {
            const activeLoans = parseInt(this.getAttribute('data-active'));
            
            if (activeLoans > 0) {
                alert('Anggota tidak bisa dihapus karena masih memiliki peminjaman aktif!');
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus data anggota ini?')) {
                    this.closest('form').submit();
                }
            }
        });
    });
</script>
@endsection