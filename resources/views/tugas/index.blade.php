@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8f9fa;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
        }

        .table-custom th {
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #f1f5f9;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .table-custom td {
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease;
        }

        .badge-soft-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 0.5em 0.8em;
        }

        .badge-soft-warning {
            background-color: #fef3c7;
            color: #92400e;
            padding: 0.5em 0.8em;
        }

        .badge-soft-info {
            background-color: #e0f2fe;
            color: #075985;
        }

        .btn-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-icon:hover {
            transform: translateY(-2px);
        }

        .reference-link:hover {
            text-decoration: underline !important;
        }
    </style>

    <div class="container py-4">

        {{-- notip --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h3 class="fw-bold text-dark mb-1">Daftar Tugas</h3>
                <p class="text-muted small mb-0">Pantau dan kelola tenggat waktu tugas akademik Anda.</p>
            </div>
            <a href="{{ route('tugas.create') ?? '#' }}"
                class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Tugas Baru
            </a>
        </div>

        <div class="card card-custom overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead class="bg-white">
                            <tr>
                                <th class="ps-4">Informasi Tugas</th>
                                <th>Kelas</th>
                                <th>Deadline</th>
                                <th class="text-center">Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($semuaTugas as $item)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold fs-6 mb-1 text-dark">{{ $item->nama_tugas }}</div>

                                        @if ($item->notes)
                                            <div class="text-muted small text-truncate mb-1" style="max-width: 300px;">
                                                <i class="bi bi-justify-left me-1"></i> {{ $item->notes }}
                                            </div>
                                        @endif

                                        @if ($item->reference)
                                            <div class="small mt-1">
                                                <i class="bi bi-link-45deg text-secondary"></i>
                                                @if (filter_var($item->reference, FILTER_VALIDATE_URL))
                                                    <a href="{{ $item->reference }}" target="_blank"
                                                        class="text-decoration-none text-primary fw-medium reference-link text-break">
                                                        {{ $item->reference }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">{{ $item->reference }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3">
                                        <span class="badge badge-soft-info rounded-pill fw-medium">
                                            <i class="bi bi-journal-bookmark me-1"></i> {{ $item->nama_kelas }}
                                        </span>
                                    </td>

                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar-event text-muted me-2"></i>
                                            <span
                                                class="fw-medium text-dark">{{ \Carbon\Carbon::parse($item->due_date)->format('d M Y') }}</span>
                                        </div>
                                    </td>

                                    <td class="text-center py-3">
                                        @if ($item->status)
                                            <span class="badge badge-soft-success rounded-pill fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                            </span>
                                        @else
                                            <span class="badge badge-soft-warning rounded-pill fw-bold">
                                                <i class="bi bi-clock-fill me-1"></i> Pending
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center pe-4 py-3">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('tugas.edit', $item->id) ?? '#' }}"
                                                class="btn btn-light btn-icon text-primary border-0 shadow-sm"
                                                title="Edit Tugas">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('tugas.destroy', $item->id) ?? '#' }}" method="POST"
                                                class="m-0 p-0"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-light btn-icon text-danger border-0 shadow-sm"
                                                    title="Hapus Tugas">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div
                                            class="text-muted d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-inbox fs-1 mb-2 text-secondary opacity-50"></i>
                                            <h6 class="fw-semibold text-dark">Belum ada tugas</h6>
                                            <p class="mb-0 small">Silakan klik tombol "Tambah Tugas Baru" untuk memulai.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
