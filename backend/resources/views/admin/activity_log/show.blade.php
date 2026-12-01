
@extends('template.admin')

@section('title', 'Detail Activity Log')

@section('page-title', 'Detail Activity Log')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Detail Activity Log</h4>
            <p class="text-muted mb-0">
                Informasi lengkap aktivitas pengguna.
            </p>
        </div>

        <a href="{{ route('admin.activity-log.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Informasi Aktivitas --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Informasi Aktivitas</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Pengguna</label>
                    <div class="fw-semibold">
                        {{ $activity->user->name
                            ?? $activity->user->user_name
                            ?? 'System' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Jenis Aktivitas</label>
                    <div>
                        @if ($activity->action === 'CREATE')
                            <span class="badge bg-success">CREATE</span>
                        @elseif ($activity->action === 'UPDATE')
                            <span class="badge bg-warning text-dark">UPDATE</span>
                        @elseif ($activity->action === 'DELETE')
                            <span class="badge bg-danger">DELETE</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $activity->action }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Subject</label>
                    <div class="fw-semibold">
                        {{ class_basename($activity->subject_type) }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Subject ID</label>
                    <div class="fw-semibold">
                        {{ $activity->subject_id }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">IP Address</label>
                    <div class="fw-semibold">
                        {{ $activity->ip_address ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Waktu Aktivitas</label>
                    <div class="fw-semibold">
                        {{ $activity->created_at->format('d F Y, H:i:s') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Perubahan Data --}}
    <div class="row g-4">

        {{-- Data Lama --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">
                    <h5 class="mb-0 text-danger">
                        <i class="bi bi-arrow-left-circle"></i>
                        Data Sebelum Perubahan
                    </h5>
                </div>

                <div class="card-body">
                    @if (!empty($activity->old_values))
                        @foreach ($activity->old_values as $key => $value)
                            <div class="mb-3">
                                <label class="text-muted small">
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                </label>

                                <div class="bg-light p-2 rounded">
                                    {{ is_array($value)
                                        ? json_encode($value)
                                        : ($value ?? '-') }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            Tidak ada data sebelumnya.
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Data Baru --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">
                    <h5 class="mb-0 text-success">
                        <i class="bi bi-arrow-right-circle"></i>
                        Data Setelah Perubahan
                    </h5>
                </div>

                <div class="card-body">
                    @if (!empty($activity->new_values))
                        @foreach ($activity->new_values as $key => $value)
                            <div class="mb-3">
                                <label class="text-muted small">
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                </label>

                                <div class="bg-light p-2 rounded">
                                    {{ is_array($value)
                                        ? json_encode($value)
                                        : ($value ?? '-') }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            Tidak ada data baru.
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>

</div>

@endsection
