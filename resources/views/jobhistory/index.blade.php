@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> Riwayat Jabatan Karyawan
            </h5>
            <a href="{{ route('jobhistory.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus me-1"></i> Catat Riwayat Baru
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold">Karyawan</th>
                            <th class="fw-bold">Jabatan</th>
                            <th class="fw-bold">Departemen</th>
                            <th class="fw-bold text-center">Periode Kerja</th>
                            <th class="fw-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobHistories as $history)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-label-info me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">
                                            {{ $history->employee->first_name ?? 'N/A' }} {{ $history->employee->last_name ?? '' }}
                                        </span>
                                        <small class="text-muted">ID: {{ $history->employee_id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-label-primary">
                                    <i class="fa-solid fa-briefcase me-1 small"></i> {{ $history->job->job_title ?? $history->job_id }}
                                </span>
                            </td>

                            <td>
                                <span class="text-dark fw-semibold">
                                    {{ $history->departement->departement_name ?? $history->departement_id }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="small">
                                    <span class="text-success fw-bold">{{ \Carbon\Carbon::parse($history->start_date)->format('d/m/Y') }}</span>
                                    <i class="fa-solid fa-arrow-right mx-1 text-muted small"></i>
                                    <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($history->end_date)->format('d/m/Y') }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('jobhistory.edit', [$history->employee_id, $history->start_date]) }}" 
                                       class="btn btn-sm btn-icon btn-label-warning shadow-none">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('jobhistory.destroy', [$history->employee_id, $history->start_date]) }}" 
                                          method="POST" onsubmit="return confirm('Hapus riwayat ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-label-danger shadow-none">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fa-solid fa-folder-open fs-1 text-muted mb-3 d-block"></i>
                                <p class="text-muted">Belum ada riwayat perpindahan jabatan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-label-warning { background: #fff2e2; color: #ffab00; border: none; }
    .btn-label-danger { background: #ffe0db; color: #ff3e1d; border: none; }
    .btn-icon { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
    .avatar-circle { border-radius: 50%; display: flex; align-items: center; justify-content: center; }
</style>
@endsection