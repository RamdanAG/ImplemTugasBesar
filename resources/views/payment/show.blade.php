@extends('layouts.payment-customer-temp')

@section('title', 'Pembayaran')

@section('content')
    <div class="mn-page-header">
        <h1 class="mn-page-title">Pembayaran</h1>
        <p class="mn-page-subtitle">
            Pesanan {{ $order->order_number }} &middot; Meja {{ $order->table->table_number }}
        </p>
    </div>

    <div class="mn-card">
        <h2 class="mn-section-title" style="margin-top: 0;">Ringkasan pesanan</h2>
        <div class="mn-line-list">
            @foreach ($order->items as $item)
                <div class="mn-line-item">
                    <span>{{ $item->menu_name }} x{{ $item->quantity }}</span>
                    <span class="mn-num" style="font-weight: 700;">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </span>
                </div>
            @endforeach
        </div>
        <div class="mn-line-total">
            <span>Total</span>
            <span class="mn-price mn-num">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    @if ($sudahDibayar)
        <div class="mn-card" style="margin-top: 16px;">
            <h2 class="mn-section-title" style="margin-top: 0;">Status</h2>
            <div class="mn-alert mn-alert--success" style="margin-bottom: 0;">
                Pesanan ini sudah dibayar.
            </div>
        </div>
    @elseif (! $bisaDibayar)
        <div class="mn-card" style="margin-top: 16px;">
            <h2 class="mn-section-title" style="margin-top: 0;">Status</h2>
            <div class="mn-alert mn-alert--error" style="margin-bottom: 0;">
                Pesanan ini sudah dibatalkan, jadi tidak bisa dibayar.
            </div>
        </div>
    @else
        <div class="mn-card" style="margin-top: 16px;">
            <h2 class="mn-section-title" style="margin-top: 0;">Pilih metode pembayaran</h2>
            <p class="mn-muted" style="margin: 0 0 14px;">
                Pembayaran ini hanya simulasi, tidak ada uang sungguhan.
            </p>

            <form method="POST" action="{{ route('payment.store', $order->order_number) }}">
                @csrf

                <label class="mn-pay-option">
                    <input type="radio" name="payment_method" value="qris" required>
                    <div>
                        <strong>QRIS</strong>
                        <div class="mn-muted">Bayar instan lewat scan QR (simulasi)</div>
                    </div>
                </label>
                <div class="mn-pay-instruction" id="instruksi-qris">
                    <p style="margin: 0 0 8px;">Scan kode QR di bawah lewat aplikasi pembayaran (simulasi).</p>
                    <div class="mn-qr-box">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                            <path d="M14 14h3v3h-3zM19 14h2v2h-2zM14 19h2v2h-2zM18 18h3v3h-3z"></path>
                        </svg>
                        <span>QR simulasi</span>
                    </div>
                    <p class="mn-muted" style="margin: 0; text-align: center;">Setelah itu tekan tombol Bayar.</p>
                </div>

                <label class="mn-pay-option">
                    <input type="radio" name="payment_method" value="bank_transfer">
                    <div>
                        <strong>Transfer bank</strong>
                        <div class="mn-muted">Transfer virtual account / rekening Menora (simulasi)</div>
                    </div>
                </label>
                <div class="mn-pay-instruction" id="instruksi-bank_transfer">
                    Transfer ke rekening berikut (simulasi):<br>
                    <strong style="font-size: 16px;">1234 5678 90</strong> a.n. Menora<br>
                    Nominal: <strong class="mn-num">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong><br>
                    Setelah itu tekan tombol Bayar.
                </div>

                <div class="mn-stack-sm" style="margin-top: 16px;">
                    <button type="submit" name="hasil" value="berhasil" id="tombol-bayar" class="mn-btn mn-btn--primary mn-btn--block">
                        Bayar Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </button>
                    <button type="submit" name="hasil" value="gagal" class="mn-btn mn-btn--secondary mn-btn--block">
                        Simulasikan pembayaran gagal
                    </button>
                </div>
            </form>

            <script>
                var radios = document.querySelectorAll('input[name="payment_method"]');
                radios.forEach(function (radio) {
                    radio.addEventListener('change', function () {
                        document.querySelectorAll('.mn-pay-instruction').forEach(function (kotak) {
                            kotak.style.display = 'none';
                        });
                        document.getElementById('instruksi-' + radio.value).style.display = 'block';
                    });
                });

                var form = document.querySelector('form');
                form.addEventListener('submit', function () {
                    setTimeout(function () {
                        form.querySelectorAll('button').forEach(function (tombol) {
                            tombol.disabled = true;
                        });
                    }, 0);
                });
            </script>
        </div>
    @endif

    <div class="mn-stack-sm" style="margin-top: 20px;">
        @if (in_array($order->order_number, session('pesanan_saya', []), true))
            <a href="{{ url('/order/' . $order->order_number) }}" class="mn-btn mn-btn--dark mn-btn--block">
                Lihat status pesanan
            </a>
        @endif

        @if ($order->table->is_active)
            <a href="{{ url('/menu/' . $order->table->qr_token) }}" class="mn-btn mn-btn--secondary mn-btn--block">
                Kembali ke menu
            </a>
        @endif
    </div>
@endsection
