@extends('template.admin')

@section('title', 'Detail Transaksi - ' . $detailTransaction->invoice)

@section('content')
@php
    $total = (float) ($detailTransaction->total ?? 0);
    $cash = (float) ($detailTransaction->cash ?? 0);
    $change = (float) ($detailTransaction->change ?? 0);
    $paymentMethod = strtolower($detailTransaction->payment ?? '');
    $totalDibayar = (float) ($totalDibayar ?? ($paymentMethod === 'qris' ? $cash : ($cash - $change)));
    $isPaid = $totalDibayar >= $total;
    $totalItems = $detailTransaction->saleDetails->count();
    $totalQty = $detailTransaction->saleDetails->sum(fn($item) => $item->qty ?? $item->quantity ?? 1);
@endphp

<style>
    .invoice-banner {
        background: linear-gradient(135deg, #19387c 0%, #12526b 55%, #1a7599 100%);
    }
    .btn-teal {
        background-color: #12526b;
        border-color: #12526b;
        color: #ffffff;
    }
    .btn-teal:hover {
        background-color: #1a7599;
        border-color: #1a7599;
        color: #ffffff;
    }
    .info-icon-box {
        width: 40px;
        height: 40px;
        background-color: rgba(18, 82, 107, 0.1);
        color: #12526b;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #printable-invoice, #printable-invoice * {
            visibility: visible;
        }
        #printable-invoice {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="container-fluid px-0">
    <!-- Top Bar: Judul & Tombol Aksi -->
    <div class="no-print d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item text-muted">Transaksi</li>
                    <li class="breadcrumb-item active fw-semibold" style="color: #12526b;" aria-current="page">
                        Detail Invoice
                    </li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Rincian Transaksi Penjualan</h4>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali</span>
            </a>

            <button type="button" onclick="window.print()" class="btn btn-teal d-inline-flex align-items-center gap-2">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Invoice</span>
            </button>
        </div>
    </div>

    <!-- Kartu Utama Invoice -->
    <div id="printable-invoice" class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <!-- Header Banner -->
        <div class="invoice-banner text-white p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <div>
                    <small class="text-uppercase fw-semibold d-block mb-1" style="letter-spacing: 0.08em; color: #bae6fd;">
                        Nomor Invoice
                    </small>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h3 class="fw-bold font-monospace mb-0">{{ $detailTransaction->invoice }}</h3>

                        <span class="badge rounded-pill bg-white bg-opacity-25 text-white border border-light border-opacity-25 px-3 py-1 text-uppercase">
                            {{ $detailTransaction->payment ?? '-' }}
                        </span>

                        @if($isPaid)
                            <span class="badge rounded-pill bg-success bg-opacity-25 text-white border border-light border-opacity-25 px-3 py-1">
                                &#9679; Lunas
                            </span>
                        @else
                            <span class="badge rounded-pill bg-danger bg-opacity-25 text-white border border-light border-opacity-25 px-3 py-1">
                                &#9679; Kurang Bayar
                            </span>
                        @endif
                    </div>
                </div>

                <div class="text-sm-end">
                    <small class="d-block" style="color: #bae6fd;">Total Tagihan</small>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Grid Informasi Transaksi -->
        <div class="bg-light border-bottom p-4">
            <div class="row g-3">
                <!-- ID Transaksi -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="bg-white border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <div class="info-icon-box rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                        </div>
                        <div>
                            <small class="text-muted d-block">ID Transaksi</small>
                            <span class="fw-semibold text-dark">#{{ $detailTransaction->id }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tanggal & Waktu -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="bg-white border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <div class="info-icon-box rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <small class="text-muted d-block">Tanggal & Waktu</small>
                            <span class="fw-semibold text-dark">
                                {{ optional($detailTransaction->created_at)->format('d M Y, H:i') ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Kasir -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="bg-white border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <div class="info-icon-box rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <small class="text-muted d-block">Kasir</small>
                            <span class="fw-semibold text-dark">
                                {{ $detailTransaction->user->name ?? 'User #' . $detailTransaction->user_id }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Outlet -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="bg-white border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <div class="info-icon-box rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <small class="text-muted d-block">Outlet</small>
                            <span class="fw-semibold text-dark">
                                {{ $detailTransaction->outlet->name ?? 'Outlet #' . $detailTransaction->outlet_id }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Item & Ringkasan Pembayaran -->
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Daftar Produk / Item</h5>
                <span class="badge bg-light text-secondary border px-3 py-2">
                    {{ $totalItems }} Jenis Item ({{ $totalQty }} Qty)
                </span>
            </div>

            <div class="table-responsive border rounded-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-uppercase small text-muted">
                            <th class="text-center py-3" style="width: 60px;">No</th>
                            <th class="py-3">Nama Produk</th>
                            <th class="text-end py-3">Harga Satuan</th>
                            <th class="text-center py-3" style="width: 90px;">Qty</th>
                            <th class="text-end py-3 pe-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($detailTransaction->saleDetails as $index => $item)
                            @php
                                $qty = $item->qty ?? $item->quantity ?? 1;
                                $price = $item->price ?? 0;
                                $subtotal = $item->subtotal ?? ($qty * $price);
                                $productName = $item->product->name ?? $item->product_name ?? 'Item #' . $item->id;
                                $variantName = $item->variant->name ?? $item->variant_name ?? null;
                            @endphp
                            <tr>
                                <td class="text-center text-muted fw-medium">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $productName }}</div>
                                    @if($variantName)
                                        <span class="badge bg-light text-secondary border mt-1">{{ $variantName }}</span>
                                    @endif
                                </td>
                                <td class="text-end text-secondary">
                                    Rp {{ number_format($price, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">
                                        {{ $qty }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold text-dark pe-4">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    Belum ada data rincian item pada transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="row mt-4 align-items-end g-3">
                <div class="col-12 col-md-6">
                    <small class="text-muted d-block">Dicetak pada: {{ now()->format('d M Y, H:i') }}</small>
                    <small class="text-muted d-block">Simpan invoice ini sebagai bukti transaksi yang sah.</small>
                </div>

                <div class="col-12 col-md-6 col-lg-4 ms-auto">
                    <div class="bg-light border rounded-3 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Metode Pembayaran</span>
                            <span class="badge bg-secondary text-uppercase">{{ $detailTransaction->payment ?? '-' }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Total Belanja</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        @if($paymentMethod === 'cash')
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary small">Tunai Diterima</span>
                                <span class="fw-semibold text-dark">Rp {{ number_format($cash, 0, ',', '.') }}</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary small">Kembalian</span>
                                <span class="fw-semibold text-success">Rp {{ number_format($change, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top">
                            <span class="fw-bold text-dark">Total Dibayar</span>
                            <span class="fw-bold fs-6" style="color: #12526b;">
                                Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection