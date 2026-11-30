<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="container-luxury py-4 py-lg-5">
    <!-- Stepped Checkout Header (Section 7.2: 5 Structured Stages) -->
    <div class="mb-4 pb-4 border-bottom">
        <div class="lp-eyebrow">Secure Boutique Checkout</div>
        <h1 class="display-6 font-serif mt-1 mb-3">Penyelesaian Pesanan</h1>
        <div class="d-flex flex-wrap gap-3 gap-lg-4">
            <div class="lp-step-indicator active"><span class="step-num">1</span> Pelanggan</div>
            <div class="lp-step-indicator active"><span class="step-num">2</span> Alamat</div>
            <div class="lp-step-indicator active"><span class="step-num">3</span> Pengiriman</div>
            <div class="lp-step-indicator active"><span class="step-num">4</span> Pembayaran</div>
            <div class="lp-step-indicator active"><span class="step-num">5</span> Ringkasan</div>
        </div>
    </div>

    <form action="<?= base_url('checkout/process') ?>" method="post" id="checkoutForm">
        <?= csrf_field() ?>
        <div class="row g-4 g-xl-5">
            <div class="col-lg-7">
                <!-- STEP 1: Informasi Pelanggan (Auto-populated from Profile) -->
                <div class="bg-white border rounded-1 p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle bg-dark">1</span>
                        <h2 class="h5 font-serif mb-0">Informasi Pelanggan & Penerima</h2>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Penerima *</label>
                            <input type="text" name="recipient_name" id="f_recipient_name" required class="form-control"
                                   value="<?= old('recipient_name', $defaultAddress['recipient_name'] ?? ($currentUser['full_name'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp *</label>
                            <input type="text" name="recipient_phone" id="f_recipient_phone" required class="form-control"
                                   value="<?= old('recipient_phone', $defaultAddress['phone'] ?? ($currentUser['phone'] ?? '')) ?>" placeholder="0812xxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Email Konfirmasi & Invoice *</label>
                            <input type="email" name="recipient_email" required class="form-control"
                                   value="<?= old('recipient_email', $currentUser['email'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Alamat Pengiriman -->
                <div class="bg-white border rounded-1 p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-circle bg-dark">2</span>
                            <h2 class="h5 font-serif mb-0">Alamat Pengiriman</h2>
                        </div>
                        <?php if (! empty($addresses)): ?>
                            <select id="savedAddressPicker" class="form-select form-select-sm w-auto">
                                <option value="">Gunakan Alamat Tersimpan...</option>
                                <?php foreach ($addresses as $addr): ?>
                                    <option value="<?= esc(json_encode($addr), 'attr') ?>" <?= ($defaultAddress && (int) $defaultAddress['id'] === (int) $addr['id']) ? 'selected' : '' ?>>
                                        <?= esc($addr['label']) ?> — <?= esc($addr['city']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Provinsi *</label>
                            <select name="province" id="f_province" required class="form-select">
                                <option value="">Pilih Provinsi...</option>
                                <?php $selProv = old('province', $defaultAddress['province'] ?? $summary['shipping_province']); ?>
                                <?php foreach ($provinces as $prov): ?>
                                    <option value="<?= esc($prov) ?>" <?= $selProv === $prov ? 'selected' : '' ?>><?= esc($prov) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kabupaten / Kota *</label>
                            <input type="text" name="city" id="f_city" required class="form-control"
                                   value="<?= old('city', $defaultAddress['city'] ?? $summary['shipping_city']) ?>" placeholder="Jakarta Selatan">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Kecamatan *</label>
                            <input type="text" name="district" id="f_district" required class="form-control"
                                   value="<?= old('district', $defaultAddress['district'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Desa / Kelurahan *</label>
                            <input type="text" name="subdistrict" id="f_subdistrict" required class="form-control"
                                   value="<?= old('subdistrict', $defaultAddress['subdistrict'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kode Pos *</label>
                            <input type="text" name="postal_code" id="f_postal_code" required maxlength="5" pattern="[0-9]{5}" class="form-control tabular-nums"
                                   value="<?= old('postal_code', $defaultAddress['postal_code'] ?? '') ?>" placeholder="12190">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap *</label>
                            <textarea name="full_address" id="f_full_address" rows="2" required class="form-control" placeholder="Nama jalan, nomor bangunan, RT/RW, patokan"><?= old('full_address', $defaultAddress['full_address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Pesanan / Pesan Kartu Hadiah (Opsional)</label>
                            <input type="text" name="order_notes" value="<?= old('order_notes') ?>" class="form-control" placeholder="Contoh: Tulis kartu ucapan 'Happy Anniversary'">
                        </div>
                        <?php if (empty($addresses)): ?>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="save_address" value="1" id="chkSaveAddr" checked>
                                    <label class="form-check-label small" for="chkSaveAddr">Simpan ke buku alamat saya untuk transaksi berikutnya</label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- STEP 3: Pilihan Layanan Pengiriman -->
                <div class="bg-white border rounded-1 p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle bg-dark">3</span>
                        <h2 class="h5 font-serif mb-0">Pilihan Pengiriman Berasuransi</h2>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="border rounded-1 p-3 d-flex align-items-start gap-2 w-100 h-100" style="cursor:pointer;">
                                <input type="radio" name="shipping_tier" value="reguler" class="form-check-input mt-1 js-shipping-tier" checked>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-semibold small">Reguler Berasuransi</span>
                                        <span class="fw-bold small tabular-nums" id="lblRegulerRate">-</span>
                                    </div>
                                    <div class="text-muted" style="font-size:0.76rem;">Estimasi 2–4 hari kerja • Hardbox & bubble berlapis</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="border rounded-1 p-3 d-flex align-items-start gap-2 w-100 h-100" style="cursor:pointer;">
                                <input type="radio" name="shipping_tier" value="express" class="form-check-input mt-1 js-shipping-tier">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-semibold small">Express Priority VIP</span>
                                        <span class="fw-bold small tabular-nums" id="lblExpressRate">-</span>
                                    </div>
                                    <div class="text-muted" style="font-size:0.76rem;">Estimasi 1–2 hari kerja • Penanganan prioritas suhu sejuk</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Metode Pembayaran -->
                <div class="bg-white border rounded-1 p-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle bg-dark">4</span>
                        <h2 class="h5 font-serif mb-0">Metode Pembayaran</h2>
                    </div>

                    <div class="d-grid gap-3">
                        <?php if ($midtransEnabled): ?>
                            <label class="border rounded-1 p-3 d-flex align-items-start gap-3" style="cursor:pointer;">
                                <input type="radio" name="payment_method" value="midtrans" class="form-check-input mt-1 js-payment-method" checked>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Midtrans Payment Gateway</span>
                                        <span class="badge bg-dark rounded-1">QRIS • VA • E-Wallet • Card</span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        Pembayaran instan terenkripsi via QRIS, Virtual Account (BCA, BNI, BRI, Permata), GoPay, ShopeePay, dan Kartu Kredit.
                                    </div>
                                </div>
                            </label>
                        <?php endif; ?>

                        <?php if ($codEnabled): ?>
                            <label class="border rounded-1 p-3 d-flex align-items-start gap-3" style="cursor:pointer;">
                                <input type="radio" name="payment_method" value="cod" id="radioCod" class="form-check-input mt-1 js-payment-method" <?= (! $midtransEnabled && $codCheck['eligible']) ? 'checked' : '' ?> <?= ! $codCheck['eligible'] ? 'disabled' : '' ?>>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Cash on Delivery (COD)</span>
                                        <span class="badge rounded-1" style="background:var(--lp-beige);color:#151515;">+<?= format_rupiah((float) ($siteSettings['cod_fee'] ?? 15000)) ?></span>
                                    </div>
                                    <div class="small text-muted mt-1">Bayar tunai kepada kurir saat paket diterima.</div>
                                    <div id="codStatusHint" class="small mt-1 <?= $codCheck['eligible'] ? 'text-success' : 'text-danger' ?>">
                                        <i class="bi <?= $codCheck['eligible'] ? 'bi-check-circle' : 'bi-info-circle' ?> me-1"></i><?= esc($codCheck['reason']) ?>
                                    </div>
                                </div>
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- STEP 5: Ringkasan Pesanan -->
            <div class="col-lg-5">
                <div class="bg-white border rounded-1 p-4 sticky-lg-top" style="top:115px;">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle bg-dark">5</span>
                        <h2 class="h5 font-serif mb-0">Ringkasan Pesanan</h2>
                    </div>

                    <div class="d-grid gap-3 mb-3" style="max-height:290px;overflow-y:auto;">
                        <?php foreach ($summary['items'] as $it): ?>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= media_url($it['image']) ?>" alt="<?= esc($it['product_name']) ?>" class="rounded-1 border" style="width:52px;height:64px;object-fit:cover;">
                                <div class="flex-grow-1 small">
                                    <div class="font-serif fw-bold fs-6"><?= esc($it['product_name']) ?></div>
                                    <div class="text-muted"><?= esc($it['variant_name']) ?> × <?= (int) $it['quantity'] ?></div>
                                </div>
                                <div class="fw-semibold small tabular-nums"><?= format_rupiah($it['line_total']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-top pt-3 small d-grid gap-2 mb-3 tabular-nums">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Subtotal Produk</span>
                            <span class="fw-semibold"><?= format_rupiah($summary['subtotal']) ?></span>
                        </div>
                        <?php if ($summary['coupon_discount'] > 0): ?>
                            <div class="d-flex justify-content-between text-success">
                                <span>Voucher (<?= esc($summary['coupon_code']) ?>)</span>
                                <span>-<?= format_rupiah($summary['coupon_discount']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Biaya Pengiriman</span>
                            <span id="quoteShipping" class="fw-semibold"><?= $summary['shipping_province'] ? ($summary['shipping_cost'] > 0 ? format_rupiah($summary['shipping_cost']) : 'GRATIS') : 'Pilih provinsi' ?></span>
                        </div>
                        <div class="d-flex justify-content-between d-none" id="rowCodFee">
                            <span class="text-muted">Biaya Layanan COD</span>
                            <span id="quoteCodFee" class="fw-semibold">Rp 0</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4 tabular-nums">
                        <span class="fw-bold text-uppercase small" style="letter-spacing:0.08em;">Total Tagihan</span>
                        <span id="quoteGrandTotal" class="fs-3 fw-bold"><?= format_rupiah($summary['grand_total']) ?></span>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-gold py-3">
                            <i class="bi bi-lock-fill"></i> Konfirmasi & Buat Pesanan
                        </button>
                        <a href="<?= base_url('cart') ?>" class="btn btn-outline-luxury btn-sm">Kembali ke Tas Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const provSelect = document.getElementById('f_province');
    const methodRadios = document.querySelectorAll('.js-payment-method');
    const tierRadios = document.querySelectorAll('.js-shipping-tier');
    const radioCod = document.getElementById('radioCod');
    const codHint = document.getElementById('codStatusHint');
    const rowCodFee = document.getElementById('rowCodFee');
    const quoteShipping = document.getElementById('quoteShipping');
    const lblReg = document.getElementById('lblRegulerRate');
    const lblExp = document.getElementById('lblExpressRate');
    const quoteCodFee = document.getElementById('quoteCodFee');
    const quoteGrandTotal = document.getElementById('quoteGrandTotal');
    const addrPicker = document.getElementById('savedAddressPicker');

    const refreshQuote = async () => {
        const province = provSelect ? provSelect.value : '';
        let method = 'midtrans';
        let tier = 'reguler';
        methodRadios.forEach(r => { if (r.checked) method = r.value; });
        tierRadios.forEach(t => { if (t.checked) tier = t.value; });

        const json = await window.lpPost('checkout/quote', { province, payment_method: method, shipping_tier: tier });
        if (!json.success) return;

        if (quoteShipping) quoteShipping.textContent = json.shipping_formatted;
        if (lblReg) lblReg.textContent = json.reguler_formatted;
        if (lblExp) lblExp.textContent = json.express_formatted;

        if (radioCod) {
            radioCod.disabled = !json.cod_eligible;
            if (!json.cod_eligible && radioCod.checked) {
                const midRadio = document.querySelector('.js-payment-method[value="midtrans"]');
                if (midRadio) {
                    midRadio.checked = true;
                    return refreshQuote();
                }
            }
        }
        if (codHint) {
            codHint.className = 'small mt-1 ' + (json.cod_eligible ? 'text-success' : 'text-danger');
            codHint.innerHTML = `<i class="bi ${json.cod_eligible ? 'bi-check-circle' : 'bi-info-circle'} me-1"></i>${json.cod_reason}`;
        }
        if (rowCodFee) rowCodFee.classList.toggle('d-none', !(method === 'cod' && json.cod_fee > 0));
        if (quoteCodFee) quoteCodFee.textContent = json.cod_fee_formatted;
        if (quoteGrandTotal) quoteGrandTotal.textContent = json.total_formatted;
    };

    provSelect?.addEventListener('change', refreshQuote);
    methodRadios.forEach(r => r.addEventListener('change', refreshQuote));
    tierRadios.forEach(t => t.addEventListener('change', refreshQuote));

    addrPicker?.addEventListener('change', () => {
        if (!addrPicker.value) return;
        try {
            const a = JSON.parse(addrPicker.value);
            document.getElementById('f_recipient_name').value = a.recipient_name || '';
            document.getElementById('f_recipient_phone').value = a.phone || '';
            document.getElementById('f_province').value = a.province || '';
            document.getElementById('f_city').value = a.city || '';
            document.getElementById('f_district').value = a.district || '';
            document.getElementById('f_subdistrict').value = a.subdistrict || '';
            document.getElementById('f_postal_code').value = a.postal_code || '';
            document.getElementById('f_full_address').value = a.full_address || '';
            refreshQuote();
        } catch (_) {}
    });

    refreshQuote();
});
</script>
<?= $this->endSection() ?>
