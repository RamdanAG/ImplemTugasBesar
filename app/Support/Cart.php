<?php

namespace App\Support;

use App\Models\MenuItem;

class Cart
{
    const KEY = 'cart';
    const MAX_QTY = 99;

    public static function items(): array
    {
        return session(self::KEY, []);
    }

    public static function isEmpty(): bool
    {
        return count(self::items()) === 0;
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }

    public static function add(int $menuItemId, int $qty): void
    {
        $items = self::items();
        $items[$menuItemId] = min(self::MAX_QTY, ($items[$menuItemId] ?? 0) + $qty);
        session([self::KEY => $items]);
    }

    public static function setQty(int $menuItemId, int $qty): void
    {
        $items = self::items();

        if (isset($items[$menuItemId])) {
            $items[$menuItemId] = max(1, min(self::MAX_QTY, $qty));
            session([self::KEY => $items]);
        }
    }

    public static function remove(int $menuItemId): void
    {
        $items = self::items();
        unset($items[$menuItemId]);
        session([self::KEY => $items]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function lines(): array
    {
        $items = self::items();
        $menus = MenuItem::whereIn('id', array_keys($items))->get()->keyBy('id');

        $baris = [];
        $total = 0;
        $adaTidakTersedia = false;

        foreach ($items as $id => $qty) {
            $menu = $menus->get($id);
            $tersedia = $menu && $menu->is_available;

            $harga = $menu ? (float) $menu->price : 0;
            $subtotal = $tersedia ? round($harga * $qty, 2) : 0;

            if ($tersedia) {
                $total += $subtotal;
            } else {
                $adaTidakTersedia = true;
            }

            $baris[] = [
                'menu_item_id' => (int) $id,
                'nama' => $menu->name ?? 'Menu tidak ditemukan',
                'harga' => $harga,
                'jumlah' => (int) $qty,
                'subtotal' => $subtotal,
                'tersedia' => (bool) $tersedia,
            ];
        }

        return [
            'baris' => $baris,
            'total' => round($total, 2),
            'ada_tidak_tersedia' => $adaTidakTersedia,
        ];
    }
}
