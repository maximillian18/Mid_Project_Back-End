@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-primary">📑 Form Peminjaman Buku</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('borrowings.store') }}" method="POST" id="borrowForm">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pilih Anggota</label>
                            <select name="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Nama Anggota --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->member_code }} - {{ $member->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Pinjam</label>
                            <input type="date" name="borrow_date" class="form-control" value="{{ old('borrow_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-2 mb-3">Daftar Buku</h6>
                    <div id="book-items">
                        <div class="row g-2 mb-3 book-row">
                            <div class="col-md-7">
                                <label class="small text-muted">Judul Buku</label>
                                <select name="book_ids[]" class="form-select" required>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}">{{ $book->title }} (Stok: {{ $book->stock }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Jumlah</label>
                                <input type="number" name="quantities[]" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-danger w-100 remove-row">Hapus</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-secondary btn-sm mb-4" id="add-row">
                        <i class="fas fa-plus"></i> Tambah Buku Lain
                    </button>

                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <small><strong>Info:</strong> Pastikan stok buku mencukupi sebelum melakukan konfirmasi.</small>
                    </div>

                    <div class="d-flex gap-2 border-top pt-3">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">Simpan Peminjaman</button>
                        <a href="{{ route('borrowings.index') }}" class="btn btn-light border px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-row').addEventListener('click', function() {
        const container = document.getElementById('book-items');
        const rows = document.querySelectorAll('.book-row');
        const newRow = rows[0].cloneNode(true);
        
        newRow.querySelector('select').value = "";
        newRow.querySelector('input').value = 1;
        
        container.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-row')) {
            const rows = document.querySelectorAll('.book-row');
            if (rows.length > 1) {
                e.target.closest('.book-row').remove();
            } else {
                alert('Minimal harus meminjam satu buku!');
            }
        }
    });

    document.getElementById('borrowForm').addEventListener('submit', function(e) {
        const rows = document.querySelectorAll('.book-row');
        const selectedIds = new Set();
        let hasDuplicate = false;
        let stockError = false;

        rows.forEach(row => {
            const select = row.querySelector('select');
            const qtyInput = row.querySelector('input[name="quantities[]"]');
            
            if (select.value !== "") {
                if (selectedIds.has(select.value)) {
                    hasDuplicate = true;
                }
                selectedIds.add(select.value);

                const selectedOption = select.options[select.selectedIndex].text;
                const stockMatch = selectedOption.match(/Stok: (\d+)/);
                
                if (stockMatch) {
                    const availableStock = parseInt(stockMatch[1]);
                    const requestedQty = parseInt(qtyInput.value);
                    
                    if (requestedQty > availableStock) {
                        stockError = true;
                    }
                }
            }
        });

        if (hasDuplicate) {
            e.preventDefault();
            alert('Gagal! Anda memilih buku yang sama lebih dari sekali.');
        } else if (stockError) {
            e.preventDefault();
            alert('Gagal! Jumlah buku yang diminta melebihi stok tersedia.');
        }
    });
</script>
@endsection