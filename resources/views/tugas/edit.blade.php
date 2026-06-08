@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Edit Tugas</h4>

                    <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Tugas</label>
                            <input type="text" name="nama_tugas" class="form-control rounded-3 @error('nama_tugas') is-invalid @enderror" placeholder="Contoh: Membuat Laporan Keuangan" value="{{ old('nama_tugas', $tugas->nama_tugas) }}">
                            @error('nama_tugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control rounded-3 @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: Akuntansi" value="{{ old('nama_kelas', $tugas->nama_kelas) }}">
                                @error('nama_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tenggat Waktu (Deadline)</label>
                                <input type="date" name="due_date" class="form-control rounded-3 @error('due_date') is-invalid @enderror" value="{{ old('due_date', $tugas->due_date) }}">
                                @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Link Referensi (Opsional)</label>
                            <!-- Menggunakan type="text" agar bisa diisi link URL ataupun teks biasa seperti buku cetak -->
                            <input type="text" name="reference" class="form-control rounded-3 @error('reference') is-invalid @enderror" placeholder="https://... atau Buku Hal. 10" value="{{ old('reference', $tugas->reference) }}">
                            @error('reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Tambahan</label>
                            <textarea name="notes" class="form-control rounded-3 @error('notes') is-invalid @enderror" rows="3" placeholder="Tambahkan instruksi atau detail tugas...">{{ old('notes', $tugas->notes) }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Fitur Khusus Edit: Update Status -->
                        <div class="mb-4">
                            <div class="form-check form-switch p-0 d-flex align-items-center">
                                <input class="form-check-input ms-0 me-3 mt-0" type="checkbox" role="switch" id="statusSwitch" name="status" style="width: 3rem; height: 1.5rem;" {{ $tugas->status ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-secondary" for="statusSwitch">Tandai tugas ini sudah selesai</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Simpan Perubahan</button>
                            <a href="{{ route('tugas.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection