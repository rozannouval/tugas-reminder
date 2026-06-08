@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Tambah Tugas Baru</h4>

                    <form action="{{ route('tugas.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Tugas</label>
                            <input type="text" name="nama_tugas" class="form-control rounded-3 @error('nama_tugas') is-invalid @enderror" placeholder="Contoh: Membuat Laporan Keuangan" value="{{ old('nama_tugas') }}">
                            @error('nama_tugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control rounded-3 @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: Akuntansi" value="{{ old('nama_kelas') }}">
                                @error('nama_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tenggat Waktu (Deadline)</label>
                                <input type="date" name="due_date" class="form-control rounded-3 @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}">
                                @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Link Referensi (Opsional)</label>
                            <input type="url" name="reference" class="form-control rounded-3 @error('reference') is-invalid @enderror" placeholder="https://..." value="{{ old('reference') }}">
                            @error('reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Catatan Tambahan</label>
                            <textarea name="notes" class="form-control rounded-3" rows="3" placeholder="Tambahkan instruksi atau detail tugas...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Simpan Tugas</button>
                            <a href="{{ route('tugas.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection