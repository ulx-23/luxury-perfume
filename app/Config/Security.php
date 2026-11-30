<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    public string $csrfProtection = 'session';

    public bool $tokenRandomize = false;

    public string $tokenName = 'lp_csrf_token';

    public string $headerName = 'X-CSRF-TOKEN';

    public string $cookieName = 'lp_csrf_cookie';

    public int $expires = 7200;

    /**
     * Keep false so AJAX cart/wishlist/Snap calls and multi-tab navigation work smoothly
     * while preserving per-session CSRF protection.
     */
    public bool $regenerate = false;

    public bool $redirect = (ENVIRONMENT === 'production');
}
