<?php

namespace App\Support;

use App\Constants\OrderStatus;
use App\Constants\PaymentStatus;

class OrderLabel
{
    public static function pesanan(string $status): string
    {
        return match ($status) {
            OrderStatus::PENDING => 'Menunggu konfirmasi',
            OrderStatus::CONFIRMED => 'Dikonfirmasi',
            OrderStatus::PREPARING => 'Sedang disiapkan',
            OrderStatus::COMPLETED => 'Selesai',
            OrderStatus::CANCELLED => 'Dibatalkan',
            default => $status,
        };
    }

    public static function pembayaran(string $status): string
    {
        return match ($status) {
            'none' => 'Belum dibayar',
            PaymentStatus::PENDING => 'Menunggu pembayaran',
            PaymentStatus::PAID => 'Sudah dibayar',
            PaymentStatus::FAILED => 'Gagal',
            PaymentStatus::CANCELLED => 'Dibatalkan',
            default => $status,
        };
    }
}
