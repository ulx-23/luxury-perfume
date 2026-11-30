<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$s            = $settings ?? [];
$selectedProv = array_map('trim', explode(',', (string) ($s['cod_allowed_provinces'] ?? '')));
?>

<form action="<?= base_url('admin/settings/payments') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-4">
        <!-- Midtrans Snap Configuration (PRD 3.2.D) -->
        <div class="col-lg-6">
            <div class="bg-white border rounded-3 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold mb-0">Konfigurasi Midtrans Payment Gateway</h2>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="midtrans_enabled" value="1" id="mtEn" <?= ($s['midtrans_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="mtEn">Aktif</label>
                    </div>
                </div>

                <div class="alert alert-light border small mb-3">
                    <strong>Webhook Notification URL (Salin ke Dashboard Midtrans):</strong><br>
                    <code><?= base_url('webhook/midtrans') ?></code>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Environment Mode</label>
                        <select name="midtrans_environment" class="form-select form-select-sm">
                            <option value="sandbox" <?= ($s['midtrans_environment'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' ?>>Sandbox (Pengujian)</option>
                            <option value="production" <?= ($s['midtrans_environment'] ?? 'sandbox') === 'production' ? 'selected' : '' ?>>Production (Live)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Merchant ID (Opsional)</label>
                        <input type="text" name="midtrans_merchant_id" value="<?= esc($s['midtrans_merchant_id'] ?? '') ?>" class="form-control form-control-sm" placeholder="G123456789">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Midtrans Client Key (Disimpan Terenkripsi & Ditampilkan Tersamar)</label>
                        <input type="text" name="midtrans_client_key" value="<?= esc($s['midtrans_client_key'] ?? '') ?>" class="form-control form-control-sm" placeholder="SB-Mid-client-...">
                        <div class="form-text" style="font-size:0.73rem;">Biarkan bernilai tersamar (•••) jika tidak ingin mengganti Client Key yang tersimpan.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Midtrans Server Key (Rahasia Server — Tidak Pernah Diekspos ke Browser)</label>
                        <input type="password" name="midtrans_server_key" value="<?= esc($s['midtrans_server_key'] ?? '') ?>" class="form-control form-control-sm" placeholder="SB-Mid-server-...">
                        <div class="form-text" style="font-size:0.73rem;">Server Key dienkripsi menggunakan AES-256 CI4 Encrypter dan digunakan di server untuk Snap API & validasi SHA-512 Webhook.</div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Metode Pembayaran Aktif (Pisahkan Koma)</label>
                        <input type="text" name="midtrans_enabled_payments" value="<?= esc($s['midtrans_enabled_payments'] ?? '') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Batas Waktu Bayar (Jam)</label>
                        <input type="number" name="payment_expiry_hours" min="1" max="72" value="<?= (int) ($s['payment_expiry_hours'] ?? 24) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="clear_midtrans_keys" value="1" id="clrKeys">
                            <label class="form-check-label small text-danger" for="clrKeys">Kosongkan kredensial API Midtrans tersimpan (kembali ke Simulator Sandbox Lokal)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cash on Delivery (COD) Configuration (PRD 3.2.C & 3.2.D) -->
        <div class="col-lg-6">
            <div class="bg-white border rounded-3 p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold mb-0">Konfigurasi Cash on Delivery (COD)</h2>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="cod_enabled" value="1" id="codEn" <?= ($s['cod_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="codEn">Aktif</label>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Biaya Tambahan COD (Rp)</label>
                        <input type="number" name="cod_fee" value="<?= (float) ($s['cod_fee'] ?? 15000) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Min. Transaksi COD (Rp)</label>
                        <input type="number" name="cod_min_amount" value="<?= (float) ($s['cod_min_amount'] ?? 150000) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Maks. Transaksi COD (Rp)</label>
                        <input type="number" name="cod_max_amount" value="<?= (float) ($s['cod_max_amount'] ?? 5000000) ?>" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="mb-4 flex-grow-1">
                    <label class="form-label small fw-semibold">Wilayah Provinsi yang Dijangkau Layanan COD</label>
                    <div class="border rounded p-3 bg-light row g-1" style="max-height:220px;overflow-y:auto;">
                        <?php foreach ($provinces as $idx => $prov): ?>
                            <div class="col-md-6">
                                <div class="form-check small">
                                    <input class="form-check-input" type="checkbox" name="cod_provinces_list[]" value="<?= esc($prov) ?>" id="cpv<?= $idx ?>" <?= in_array($prov, $selectedProv, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="cpv<?= $idx ?>"><?= esc($prov) ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2"><i class="bi bi-shield-lock me-1"></i> Simpan Konfigurasi Pembayaran</button>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
