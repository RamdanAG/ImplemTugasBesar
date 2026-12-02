@extends('layouts.order-customer-temp')

@section('title', 'Pesanan saya')

@section('content')
    <div class="mn-page-header">
        <h1 class="mn-page-title">Pesanan saya</h1>
        <p class="mn-page-subtitle">Hanya pesanan dari perangkat ini.</p>
    </div>

    @if ($orders->isEmpty())
        <div class="mn-card mn-empty">
            <div class="mn-empty-icon">🧾</div>
            <h2>Belum ada pesanan.</h2>
            <p>Pesanan yang Anda buat di perangkat ini akan muncul di sini.</p>
            @if (session('qr_token'))
                <div style="margin-top: 20px;">
                    <a class="mn-btn mn-btn--primary" href="{{ url('/menu/' . session('qr_token')) }}">Lihat menu</a>
                </div>
            @endif
        </div>
    @else
        <div class="mn-stack-sm">
            @foreach ($orders as $o)
                @php
                    $badgeClass = match ($o->status) {
                        \App\Constants\OrderStatus::COMPLETED => 'mn-badge--success',
                        \App\Constants\OrderStatus::CONFIRMED => 'mn-badge--info',
                        \App\Constants\OrderStatus::PREPARING, \App\Constants\OrderStatus::PENDING => 'mn-badge--warning',
                        \App\Constants\OrderStatus::CANCELLED => 'mn-badge--danger',
                        default => 'mn-badge--neutral',
                    };
                @endphp
                <a href="{{ route('order.show', $o->order_number) }}" class="mn-card mn-card--tight" style="display: block;">
                    <div class="mn-flex-between">
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <strong style="font-size: 16px;">{{ $o->order_number }}</strong>
                                <span class="mn-badge {{ $badgeClass }}">{{ \App\Support\OrderLabel::pesanan($o->status) }}</span>
                            </div>
                            <p class="mn-muted" style="margin: 4px 0 0;">
                                Meja {{ $o->table->table_number }} &middot; {{ $o->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <div class="mn-price mn-num">
                            Rp {{ number_format($o->total_amount, 0, ',', '.') }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
