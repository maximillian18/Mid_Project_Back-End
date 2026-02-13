@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-primary">📝 Edit Data Anggota</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm border-0">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('members.update', $member->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode Anggota</label>
                                <input type="text" name="member_code" class="form-control bg-light" 
                                       value="{{ $member->member_code }}" readonly>
                                <small class="text-muted">*Kode anggota bersifat permanen.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" 
                                       value="{{ old('name', $member->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="{{ old('email', $member->email) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control" 
                                       value="{{ old('phone', $member->phone) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Bergabung</label>
                                <input type="date" name="join_date" class="form-control" 
                                       value="{{ old('join_date', $member->join_date) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="address" class="form-control" rows="1" required>{{ old('address', $member->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-sync-alt me-1"></i> Update Anggota
                        </button>
                        <a href="{{ route('members.index') }}" class="btn btn-light border px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection