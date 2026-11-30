<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount, bool $withPrefix = true): string
    {
        $val       = (float) ($amount ?? 0);
        $formatted = number_format($val, 0, ',', '.');
        return $withPrefix ? 'Rp ' . $formatted : $formatted;
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, string $fallback = 'uploads/products/oud-velours.webp'): string
    {
        $target = trim((string) $path);
        if ($target === '') {
            $target = $fallback;
        }
        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return $target;
        }
        return base_url(ltrim($target, '/'));
    }
}

if (! function_exists('menu_href')) {
    function menu_href(?string $url): string
    {
        $u = trim((string) $url);
        if ($u === '' || $u === '#') {
            return '#';
        }
        if (str_starts_with($u, 'http://') || str_starts_with($u, 'https://')) {
            return $u;
        }
        return base_url(ltrim($u, '/'));
    }
}

if (! function_exists('order_status_label')) {
    function order_status_label(?string $status): string
    {
        return match ($status) {
            'awaiting_payment'      => 'Menunggu Pembayaran',
            'awaiting_confirmation' => 'Menunggu Konfirmasi',
            'payment_success'       => 'Pembayaran Berhasil',
            'processing'            => 'Sedang Diproses',
            'packed'                => 'Dikemas',
            'shipped'               => 'Dikirim',
            'in_transit'            => 'Dalam Perjalanan',
            'delivered'             => 'Diterima',
            'completed'             => 'Selesai',
            'cancelled'             => 'Dibatalkan',
            default                 => ucfirst(str_replace('_', ' ', (string) $status)),
        };
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(?string $status): string
    {
        $cls = match ($status) {
            'awaiting_payment', 'awaiting_confirmation' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'payment_success', 'processing', 'packed'   => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'shipped', 'in_transit', 'delivered'        => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
            'completed'                                 => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            'cancelled'                                 => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            default                                     => 'bg-secondary-subtle text-secondary-emphasis',
        };
        return '<span class="badge rounded-pill px-3 py-2 fw-medium ' . $cls . '">' . esc(order_status_label($status)) . '</span>';
    }
}

if (! function_exists('payment_status_label')) {
    function payment_status_label(?string $status): string
    {
        return match ($status) {
            'unpaid'    => 'Belum Lunas',
            'pending'   => 'Menunggu Pembayaran',
            'paid'      => 'Lunas',
            'failed'    => 'Gagal',
            'expired'   => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            'refunded'  => 'Refund',
            default     => ucfirst((string) $status),
        };
    }
}

if (! function_exists('payment_status_badge')) {
    function payment_status_badge(?string $status): string
    {
        $cls = match ($status) {
            'paid'                 => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            'pending', 'unpaid'    => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'failed', 'expired', 'cancelled' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            'refunded'             => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
            default                => 'bg-light text-dark',
        };
        return '<span class="badge rounded-pill px-3 py-2 fw-medium ' . $cls . '">' . esc(payment_status_label($status)) . '</span>';
    }
}

if (! function_exists('mask_secret')) {
    function mask_secret(?string $secret): string
    {
        $val = trim((string) $secret);
        if ($val === '') {
            return '';
        }
        $len = strlen($val);
        if ($len <= 8) {
            return str_repeat('•', $len);
        }
        return substr($val, 0, 5) . str_repeat('•', max(8, min(16, $len - 9))) . substr($val, -4);
    }
}

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        $u = session()->get('auth_user');
        return is_array($u) ? $u : null;
    }
}

if (! function_exists('has_permission')) {
    function has_permission(string $permission): bool
    {
        $u = current_user();
        if (! $u) {
            return false;
        }
        if (($u['role_name'] ?? '') === 'super_admin') {
            return true;
        }
        $perms = $u['permissions'] ?? [];
        return in_array($permission, $perms, true);
    }
}

if (! function_exists('is_staff_user')) {
    function is_staff_user(): bool
    {
        $u = current_user();
        return $u !== null && ($u['role_name'] ?? 'customer') !== 'customer';
    }
}

if (! function_exists('indonesia_provinces')) {
    function indonesia_provinces(): array
    {
        return [
            'DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur',
            'Bali', 'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau',
            'Jambi', 'Sumatera Selatan', 'Lampung', 'Bangka Belitung', 'Bengkulu',
            'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
            'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo', 'Sulawesi Barat',
            'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat',
        ];
    }
}
