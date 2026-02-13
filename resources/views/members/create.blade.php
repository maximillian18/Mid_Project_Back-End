@extends('layouts.app')

@section('title', 'Tambah Anggota Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-primary">👥 Form Pendaftaran Anggota</h5>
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

                <form action="{{ route('members.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode Anggota</label>
                                <input type="text" name="member_code" class="form-control bg-light @error('member_code') is-invalid @enderror" 
                                       value="{{ $member_code }}" readonly>
                                <small class="text-muted text-italic">*Kode di-generate otomatis oleh sistem.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="email@example.com" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control" placeholder="08XX..." value="{{ old('phone') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Bergabung</label>
                                <input type="date" name="join_date" class="form-control" value="{{ old('join_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="address" class="form-control" rows="1" placeholder="Alamat Lengkap" required>{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Anggota
                        </button>
                        <a href="{{ route('members.index') }}" class="btn btn-light border px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection