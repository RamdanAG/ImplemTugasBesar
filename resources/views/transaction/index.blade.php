@extends('layouts.payment-temp')

@section('title', 'Transaksi')

@section('content')
    <div class="mn-page-header mn-flex-between">
        <div>
            <h1 class="mn-page-title">Riwayat Transaksi</h1>
            <p class="mn-page-subtitle">Pantau seluruh transaksi pembayaran pelanggan dan ekspor data ke CSV.</p>
        </div>
        <a class="mn-btn mn-btn--secondary" href="{{ route('admin.transactions.export', request()->except('page')) }}">
            Unduh CSV
        </a>
    </div>

    @if ($errors->any())
        <div class="mn-alert mn-alert--error">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route('admin.transactions.index') }}" class="mn-filter-bar">
        <div class="mn-filter-field">
            <label class="mn-label" for="dari">Dari tanggal</label>
            <input type="date" id="dari" name="dari" class="mn-input" value="{{ request('dari') }}">
        </div>
        <div class="mn-filter-field">
            <label class="mn-label" for="sampai">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" class="mn-input" value="{{ request('sampai') }}">
        </div>
        <div class="mn-filter-field">
            <label class="mn-label" for="status">Status pembayaran</label>
            <select id="status" name="status" class="mn-select">
                <option value="">Semua</option>
                @foreach (\App\Constants\PaymentStatus::all() as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="mn-actions-inline">
            <button type="submit" class="mn-btn mn-btn--primary">Terapkan</button>
            <a href="{{ route('admin.transactions.index') }}" class="mn-btn mn-btn--secondary">Reset</a>
        </div>
    </form>

    <div class="mn-kpi-grid">
        <div class="mn-kpi">
            <div class="mn-kpi-label">Jumlah transaksi</div>
            <div class="mn-kpi-value">{{ $jumlah }}</div>
        </div>
        <div class="mn-kpi">
            <div class="mn-kpi-label">Total penjualan berhasil</div>
            <div class="mn-kpi-value" style="color: var(--brand);">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="mn-table-wrap">
        <table class="mn-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>No. Pesanan</th>
                    <th>Meja</th>
                    <th>Metode</th>
                    <th class="mn-right">Nominal</th>
                    <th>Status bayar</th>
                    <th>Status pesanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    @php
                        $payBadge = match ($p->status) {
                            \App\Constants\PaymentStatus::PAID => 'mn-badge--success',
                            \App\Constants\PaymentStatus::PENDING => 'mn-badge--warning',
                            \App\Constants\PaymentStatus::FAILED, \App\Constants\PaymentStatus::CANCELLED => 'mn-badge--danger',
                            default => 'mn-badge--neutral',
                        };
                        $orderBadge = match ($p->order->status) {
                            \App\Constants\OrderStatus::COMPLETED => 'mn-badge--success',
                            \App\Constants\OrderStatus::CONFIRMED => 'mn-badge--info',
                            \App\Constants\OrderStatus::PREPARING, \App\Constants\OrderStatus::PENDING => 'mn-badge--warning',
                            \App\Constants\OrderStatus::CANCELLED => 'mn-badge--danger',
                            default => 'mn-badge--neutral',
                        };
                    @endphp
                    <tr>
                        <td class="mn-num">{{ ($p->paid_at ?? $p->created_at)->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $p->order->order_number }}</strong></td>
                        <td>Meja {{ $p->order->table->table_number }}</td>
                        <td>{{ \App\Constants\PaymentMethod::label($p->payment_method) }}</td>
                        <td class="mn-right mn-num"><strong>Rp {{ number_format($p->amount, 0, ',', '.') }}</strong></td>
                        <td><span class="mn-badge {{ $payBadge }}">{{ $p->status }}</span></td>
                        <td><span class="mn-badge {{ $orderBadge }}">{{ $p->order->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: var(--text-secondary);">
                            Tidak ada transaksi untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mn-pagination">
        <div>
            @if ($payments->previousPageUrl())
                <a href="{{ $payments->previousPageUrl() }}" class="mn-btn mn-btn--secondary mn-btn--sm">&laquo; Sebelumnya</a>
            @endif
        </div>
        <div class="mn-muted">Halaman {{ $payments->currentPage() }}</div>
        <div>
            @if ($payments->nextPageUrl())
                <a href="{{ $payments->nextPageUrl() }}" class="mn-btn mn-btn--secondary mn-btn--sm">Berikutnya &raquo;</a>
            @endif
        </div>
    </div>
@endsection
