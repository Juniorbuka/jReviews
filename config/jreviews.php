<?php

return [
    // Require manager moderation before newly submitted reviews appear on the frontend.
    'moderation' => true,

    // Allowed rating scale bounds (1 to 5 stars).
    'min_rate' => 1,
    'max_rate' => 5,

    // Default number of reviews per page in listings and manager dashboard.
    'per_page' => 20,
    'manager_per_page' => 25,

    // Honeypot field name (must remain empty on legitimate submissions).
    'honeypot' => 'website',

    // Minimum seconds between token issuance and form submission (anti-bot).
    'min_submit_seconds' => 2,

    // Maximum lifetime of a signed submission token in seconds (2 hours).
    'token_ttl_seconds' => 7200,

    // Reject reviews or author names containing URLs (http://, https://, www., t.me/).
    'block_links' => true,

    // Reject identical review text submitted for the same resource within this window in seconds (0 = disabled).
    'dedupe_seconds' => 600,

    // Optional Cloudflare Turnstile verification (active only when secret_key is set).
    'turnstile' => [
        'site_key' => '',
        'secret_key' => '',
    ],

    // Per-IP and global rate limiting for frontend review submissions.
    'rate_limit' => [
        'attempts' => 5,
        'decay_seconds' => 300,
        'global_attempts' => 120,
        'global_decay_seconds' => 60,
    ],

    // Optional whitelist of SiteContent template IDs allowed to receive reviews (empty = all templates).
    'allowed_templates' => [],

    // Whether email is required on frontend review submissions.
    'require_email' => false,

    // Manager permission required to access the jReviews moderation module.
    'manager_permission' => 'edit_document',
];
