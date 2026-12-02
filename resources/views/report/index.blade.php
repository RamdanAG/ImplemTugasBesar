@extends('layouts.payment-temp')

@section('title', 'Laporan')

@section('content')
    <div class="mn-page-header mn-flex-between">
        <div>
            <h1 class="mn-page-title">Laporan Penjualan</h1>
            <p class="mn-page-subtitle">Ringkasan omzet, menu terlaris, dan rekap harian maupun bulanan.</p>
        </div>
        <a class="mn-btn mn-btn--secondary" href="{{ route('admin.reports.export', request()->only(['jenis', 'tanggal', 'bulan'])) }}">
            Unduh CSV
        </a>
    </div>

    @if ($errors->any())
        <div class="mn-alert mn-alert--error">{{ $errors->first() }}</div>
    @endif

    <div class="mn-tabs">
        <a href="{{ route('admin.reports.index', ['jenis' => 'harian']) }}"
           class="mn-tab {{ $jenis === 'harian' ? 'is-active' : '' }}">Harian</a>
        <a href="{{ route('admin.reports.index', ['jenis' => 'bulanan']) }}"
           class="mn-tab {{ $jenis === 'bulanan' ? 'is-active' : '' }}">Bulanan</a>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="mn-filter-bar">
        <input type="hidden" name="jenis" value="{{ $jenis }}">

        @if ($jenis === 'harian')
            <div class="mn-filter-field" style="max-width: 260px;">
                <label class="mn-label" for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" class="mn-input" value="{{ $nilaiTanggal }}">
            </div>
        @else
            <div class="mn-filter-field" style="max-width: 260px;">
                <label class="mn-label" for="bulan">Bulan</label>
                <input type="month" id="bulan" name="bulan" class="mn-input" value="{{ $nilaiBulan }}">
            </div>
        @endif

        <button type="submit" class="mn-btn mn-btn--primary">Tampilkan</button>
    </form>

    <h2 class="mn-section-title">Periode: {{ $judul }}</h2>

    <div class="mn-kpi-grid">
        <div class="mn-kpi">
            <div class="mn-kpi-label">Jumlah pesanan</div>
            <div class="mn-kpi-value">{{ $jumlahPesanan }}</div>
        </div>
        <div class="mn-kpi">
            <div class="mn-kpi-label">Total penjualan</div>
            <div class="mn-kpi-value" style="color: var(--brand);">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
    </div>

    <h2 class="mn-section-title">Menu terlaris</h2>
    <div class="mn-table-wrap">
        <table class="mn-table">
            <thead>
                <tr>
                    <th style="width: 56px;">#</th>
                    <th>Menu</th>
                    <th class="mn-right">Terjual</th>
                    <th class="mn-right">Omzet</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menuTerlaris as $i => $menu)
                    <tr>
                        <td><span class="mn-badge mn-badge--neutral">{{ $i + 1 }}</span></td>
                        <td><strong>{{ $menu->menu_name }}</strong></td>
                        <td class="mn-right mn-num">{{ $menu->jumlah }}</td>
                        <td class="mn-right mn-num"><strong>Rp {{ number_format($menu->omzet, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 28px; color: var(--text-secondary);">
                            Belum ada penjualan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($jenis === 'harian')
        <h2 class="mn-section-title">Transaksi hari ini</h2>
        <div class="mn-table-wrap">
            <table class="mn-table">
                <thead>
                    <tr>
                        <th>Jam</th>
                        <th>No. Pesanan</th>
                        <th>Metode</th>
                        <th class="mn-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $p)
                        <tr>
                            <td class="mn-num">{{ $p->paid_at->format('H:i') }}</td>
                            <td><strong>{{ $p->order->order_number }}</strong></td>
                            <td>{{ \App\Constants\PaymentMethod::label($p->payment_method) }}</td>
                            <td class="mn-right mn-num"><strong>Rp {{ number_format($p->amount, 0, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 28px; color: var(--text-secondary);">
                                Tidak ada transaksi berhasil pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <h2 class="mn-section-title">Rekap per hari</h2>
        <div class="mn-table-wrap">
            <table class="mn-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="mn-right">Jumlah pesanan</th>
                        <th class="mn-right">Total penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perHari as $hari)
                        <tr>
                            <td class="mn-num">{{ \Illuminate\Support\Carbon::parse($hari->tanggal)->format('d/m/Y') }}</td>
                            <td class="mn-right mn-num">{{ $hari->jumlah_pesanan }}</td>
                            <td class="mn-right mn-num"><strong>Rp {{ number_format($hari->total, 0, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 28px; color: var(--text-secondary);">
                                Tidak ada penjualan pada bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <p class="mn-note">
        Penjualan dihitung dari pembayaran berstatus paid pada pesanan yang tidak dibatalkan,
        berdasarkan waktu bayar. Pembayaran gagal, pending, dan pesanan dibatalkan tidak dihitung.
    </p>
@endsection
