<?php $active = $activeMenu ?? 'dashboard'; ?>
<div class="bg-white border rounded-1 overflow-hidden">
    <div class="d-flex align-items-center gap-3 p-3 border-bottom" style="background:var(--lp-primary);color:#F8F6F2;">
        <?php if (! empty($currentUser['avatar'])): ?>
            <img src="<?= media_url($currentUser['avatar']) ?>" alt="Avatar" class="rounded-circle border" style="width:46px;height:46px;object-fit:cover;">
        <?php else: ?>
            <div class="rounded-circle d-flex align-items-center justify-content-center font-serif fw-bold fs-5" style="width:46px;height:46px;background:var(--lp-accent);color:#151515;">
                <?= esc(strtoupper(substr($currentUser['full_name'] ?? 'M', 0, 1))) ?>
            </div>
        <?php endif; ?>
        <div class="overflow-hidden">
            <div class="fw-semibold text-truncate small"><?= esc($currentUser['full_name'] ?? '') ?></div>
            <div class="text-truncate" style="font-size:0.72rem;color:#C4BEB4;"><?= esc($currentUser['email'] ?? '') ?></div>
        </div>
    </div>

    <!-- All 13 Customer Account Menus (Section 8) -->
    <div class="list-group lp-account-nav py-2">
        <a href="<?= base_url('account') ?>" class="list-group-item <?= $active === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid me-2"></i> Overview
        </a>
        <a href="<?= base_url('account/profile') ?>" class="list-group-item <?= $active === 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person me-2"></i> Profile
        </a>
        <a href="<?= base_url('account/addresses') ?>" class="list-group-item <?= $active === 'addresses' ? 'active' : '' ?>">
            <i class="bi bi-geo-alt me-2"></i> Address Book
        </a>
        <a href="<?= base_url('account/orders') ?>" class="list-group-item <?= $active === 'orders' ? 'active' : '' ?>">
            <i class="bi bi-bag-check me-2"></i> My Orders
        </a>
        <a href="<?= base_url('account/orders?tab=awaiting_payment') ?>" class="list-group-item ps-4 <?= $active === 'orders_awaiting_payment' ? 'active' : '' ?>">
            <i class="bi bi-hourglass-split me-2"></i> Pending Payments
        </a>
        <a href="<?= base_url('account/orders?tab=processing') ?>" class="list-group-item ps-4 <?= $active === 'orders_processing' ? 'active' : '' ?>">
            <i class="bi bi-box-seam me-2"></i> Processing
        </a>
        <a href="<?= base_url('account/orders?tab=shipped') ?>" class="list-group-item ps-4 <?= $active === 'orders_shipped' ? 'active' : '' ?>">
            <i class="bi bi-truck me-2"></i> Shipped
        </a>
        <a href="<?= base_url('account/orders?tab=completed') ?>" class="list-group-item ps-4 <?= $active === 'orders_completed' ? 'active' : '' ?>">
            <i class="bi bi-check2-circle me-2"></i> Completed
        </a>
        <a href="<?= base_url('account/orders?tab=cancelled') ?>" class="list-group-item ps-4 <?= $active === 'orders_cancelled' ? 'active' : '' ?>">
            <i class="bi bi-x-octagon me-2"></i> Cancelled
        </a>
        <a href="<?= base_url('account/wishlist') ?>" class="list-group-item <?= $active === 'wishlist' ? 'active' : '' ?>">
            <i class="bi bi-heart me-2"></i> Wishlist
        </a>
        <a href="<?= base_url('account/reviews') ?>" class="list-group-item <?= $active === 'reviews' ? 'active' : '' ?>">
            <i class="bi bi-star me-2"></i> My Reviews
        </a>
        <a href="<?= base_url('account/notifications') ?>" class="list-group-item d-flex justify-content-between align-items-center <?= $active === 'notifications' ? 'active' : '' ?>">
            <span><i class="bi bi-bell me-2"></i> Notifications</span>
            <?php if (($unreadNotifCount ?? 0) > 0): ?>
                <span class="badge bg-dark rounded-pill"><?= (int) $unreadNotifCount ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= base_url('account/change-password') ?>" class="list-group-item <?= $active === 'change_password' ? 'active' : '' ?>">
            <i class="bi bi-key me-2"></i> Change Password
        </a>
        <form action="<?= base_url('logout') ?>" method="post" class="border-top mt-2 pt-1">
            <?= csrf_field() ?>
            <button type="submit" class="list-group-item text-danger w-100 text-start">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>
</div>
