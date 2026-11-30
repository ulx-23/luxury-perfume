<?php

namespace App\Services;

class CodService
{
    private SettingService $settings;

    public function __construct()
    {
        $this->settings = new SettingService();
    }

    public function isEnabled(): bool
    {
        return (string) $this->settings->get('cod_enabled', '1') === '1';
    }

    public function getFee(): float
    {
        return (float) $this->settings->get('cod_fee', 15000);
    }

    public function getAllowedProvinces(): array
    {
        $raw  = (string) $this->settings->get('cod_allowed_provinces', '');
        $list = array_filter(array_map('trim', explode(',', $raw)));
        return array_values($list);
    }

    /**
     * Validates COD eligibility based on active status, province allowlist, and min/max order amount (PRD 3.2.C).
     */
    public function checkEligibility(string $province, float $orderAmountBeforeCodFee): array
    {
        if (! $this->isEnabled()) {
            return ['eligible' => false, 'fee' => 0.0, 'reason' => 'Metode pembayaran COD sedang tidak diaktifkan oleh toko.'];
        }

        $min = (float) $this->settings->get('cod_min_amount', 150000);
        $max = (float) $this->settings->get('cod_max_amount', 5000000);

        if ($orderAmountBeforeCodFee < $min) {
            return ['eligible' => false, 'fee' => 0.0, 'reason' => 'Minimal transaksi untuk COD adalah ' . format_rupiah($min) . '.'];
        }

        if ($max > 0 && $orderAmountBeforeCodFee > $max) {
            return ['eligible' => false, 'fee' => 0.0, 'reason' => 'Maksimal transaksi untuk COD adalah ' . format_rupiah($max) . '.'];
        }

        $allowedProvinces = $this->getAllowedProvinces();
        if (! empty($allowedProvinces) && $province !== '') {
            $matched = false;
            foreach ($allowedProvinces as $ap) {
                if (strcasecmp($ap, trim($province)) === 0) {
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                return [
                    'eligible' => false,
                    'fee'      => 0.0,
                    'reason'   => 'Wilayah provinsi ' . $province . ' belum terjangkau layanan COD. Wilayah COD: ' . implode(', ', $allowedProvinces) . '.',
                ];
            }
        }

        return [
            'eligible' => true,
            'fee'      => $this->getFee(),
            'reason'   => 'Tersedia layanan Cash on Delivery (COD).',
        ];
    }
}
