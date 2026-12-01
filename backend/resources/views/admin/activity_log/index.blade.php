@extends('template.admin')

@section('title', 'Activity Log')
@section('page-title', 'Activity Log')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Activity Log</h4>
            <p class="text-muted mb-0">
                Riwayat aktivitas pengguna pada sistem.
            </p>
        </div>
    </div>

    {{-- Filter dan Pencarian --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <form action="{{ route('admin.activity-log.index') }}"
                  method="GET">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="col-md-6">
                        <label for="search" class="form-label">
                            Cari Aktivitas
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Cari subject atau IP address..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    {{-- Filter Action --}}
                    <div class="col-md-4">
                        <label for="action" class="form-label">
                            Jenis Aktivitas
                        </label>

                        <select
                            name="action"
                            id="action"
                            class="form-select"
                        >
                            <option value="">Semua Aktivitas</option>

                            <option value="CREATE"
                                {{ request('action') == 'CREATE' ? 'selected' : '' }}>
                                CREATE
                            </option>

                            <option value="UPDATE"
                                {{ request('action') == 'UPDATE' ? 'selected' : '' }}>
                                UPDATE
                            </option>

                            <option value="DELETE"
                                {{ request('action') == 'DELETE' ? 'selected' : '' }}>
                                DELETE
                            </option>
                        </select>
                    </div>

                    {{-- Button --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit"
                                class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Tabel Activity Log --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-clock-history me-2"></i>
                Daftar Aktivitas
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Data</th>
                            <th>IP Address</th>
                            <th>Waktu</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($activities as $activity)

                            <tr>

                                {{-- Nomor --}}
                                <td>
                                    {{ $activities->firstItem() + $loop->index }}
                                </td>

                                {{-- User --}}
                                <td>
                                    @if ($activity->user)
                                        {{ $activity->user->name ?? $activity->user->user_name ?? 'User' }}
                                    @else
                                        <span class="text-muted">
                                            System
                                        </span>
                                    @endif
                                </td>

                                {{-- Action --}}
                                <td>
                                    @if ($activity->action == 'CREATE')
                                        <span class="badge bg-success">
                                            CREATE
                                        </span>
                                    @elseif ($activity->action == 'UPDATE')
                                        <span class="badge bg-warning text-dark">
                                            UPDATE
                                        </span>
                                    @elseif ($activity->action == 'DELETE')
                                        <span class="badge bg-danger">
                                            DELETE
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $activity->action }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Subject --}}
                                <td>
                                    <span class="fw-semibold">
                                        {{ class_basename($activity->subject_type) }}
                                    </span>

                                    <br>

                                    <small class="text-muted">
                                        ID: {{ $activity->subject_id }}
                                    </small>
                                </td>

                                {{-- IP Address --}}
                                <td>
                                    {{ $activity->ip_address ?? '-' }}
                                </td>

                                {{-- Waktu --}}
                                <td>
                                    {{ $activity->created_at
                                        ? $activity->created_at->format('d-m-Y H:i:s')
                                        : '-' }}
                                </td>

                                {{-- Detail --}}
                                <td>
                                    <a
                                        href="{{ route('admin.activity-log.show', $activity->id) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada aktivitas yang tercatat.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="text-muted small">
                    Menampilkan
                    {{ $activities->firstItem() ?? 0 }}
                    sampai
                    {{ $activities->lastItem() ?? 0 }}
                    dari
                    {{ $activities->total() }}
                    aktivitas
                </div>

                <div>
                    {{ $activities->links() }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection