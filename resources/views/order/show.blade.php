@extends('layouts.order-customer-temp')

@section('title', 'Pesanan ' . $order->order_number)

@if (in_array($order->status, [\App\Constants\OrderStatus::PENDING, \App\Constants\OrderStatus::CONFIRMED, \App\Constants\OrderStatus::PREPARING], true))
    @push('head')
        <meta http-equiv="refresh" content="30">
    @endpush
@endif

@section('content')
    @php
        $orderBadge = match ($order->status) {
            \App\Constants\OrderStatus::COMPLETED => 'mn-badge--success',
            \App\Constants\OrderStatus::CONFIRMED => 'mn-badge--info',
            \App\Constants\OrderStatus::PREPARING, \App\Constants\OrderStatus::PENDING => 'mn-badge--warning',
            \App\Constants\OrderStatus::CANCELLED => 'mn-badge--danger',
            default => 'mn-badge--neutral',
        };
        $payBadge = match ($statusBayar) {
            \App\Constants\PaymentStatus::PAID => 'mn-badge--success',
            \App\Constants\PaymentStatus::PENDING => 'mn-badge--warning',
            \App\Constants\PaymentStatus::FAILED, \App\Constants\PaymentStatus::CANCELLED => 'mn-badge--danger',
            default => 'mn-badge--neutral',
        };
        $steps = [
            \App\Constants\OrderStatus::PENDING => 'Menunggu',
            \App\Constants\OrderStatus::CONFIRMED => 'Dikonfirmasi',
            \App\Constants\OrderStatus::PREPARING => 'Disiapkan',
            \App\Constants\OrderStatus::COMPLETED => 'Selesai',
        ];
        $stepKeys = array_keys($steps);
        $currentStepIndex = array_search($order->status, $stepKeys, true);
    @endphp

    <div class="mn-page-header">
        <h1 class="mn-page-title">Pesanan</h1>
        <p class="mn-page-subtitle">
            {{ $order->order_number }} &middot; Meja {{ $order->table->table_number }} &middot; {{ $order->created_at->format('d/m/Y H:i') }}
        </p>
    </div>

    <div class="mn-card">
        <div class="mn-flex-between" style="margin-bottom: 10px;">
            <span class="mn-muted">Status pesanan</span>
            <span class="mn-badge {{ $orderBadge }}"><strong>{{ \App\Support\OrderLabel::pesanan($order->status) }}</strong></span>
        </div>
        <div class="mn-flex-between">
            <span class="mn-muted">Status pembayaran</span>
            <span class="mn-badge {{ $payBadge }}"><strong>{{ \App\Support\OrderLabel::pembayaran($statusBayar) }}</strong></span>
        </div>

        @if ($order->status !== \App\Constants\OrderStatus::CANCELLED && $currentStepIndex !== false)
            <div class="mn-stepper" style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);">
                @foreach ($stepKeys as $idx => $key)
                    @php
                        $stateClass = $idx < $currentStepIndex ? 'is-done' : ($idx === $currentStepIndex ? 'is-current' : '');
                    @endphp
                    <div class="mn-step {{ $stateClass }}">
                        <div class="mn-step-dot">{{ $idx < $currentStepIndex ? '✓' : $idx + 1 }}</div>
                        <div class="mn-step-label">{{ $steps[$key] }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if ($bisaDibayar)
        <div style="margin-top: 16px;">
            <a class="mn-btn mn-btn--primary mn-btn--block" href="{{ url('/payment/' . $order->order_number) }}">
                Bayar sekarang
            </a>
        </div>
    @endif

    <div class="mn-card" style="margin-top: 16px;">
        <h2 class="mn-section-title" style="margin-top: 0;">Rincian</h2>

        <div class="mn-line-list">
            @foreach ($order->items as $item)
                <div class="mn-line-item">
                    <div>
                        <strong>{{ $item->menu_name }} x{{ $item->quantity }}</strong>
                    </div>
                    <div class="mn-num" style="font-weight: 700;">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mn-line-total">
            <span>Total</span>
            <span class="mn-price mn-num">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mn-card" style="margin-top: 16px;">
        <h2 class="mn-section-title" style="margin-top: 0;">Riwayat status</h2>
        <div class="mn-line-list">
            @foreach ($order->statusHistories->sortBy('id') as $h)
                <div class="mn-line-item">
                    <div>
                        <strong>{{ \App\Support\OrderLabel::pesanan($h->new_status) }}</strong>
                        @if ($h->note)
                            <p class="mn-muted" style="margin: 2px 0 0;">{{ $h->note }}</p>
                        @endif
                    </div>
                    <div class="mn-muted mn-num">{{ $h->created_at->format('d/m H:i') }}</div>
                </div>
            @endforeach
        </div>
    </div>

    @if ($order->table->is_active)
        <div style="margin-top: 20px;">
            <a href="{{ url('/menu/' . $order->table->qr_token) }}" class="mn-btn mn-btn--secondary mn-btn--block">
                Kembali ke menu
            </a>
        </div>
    @endif
@endsection
