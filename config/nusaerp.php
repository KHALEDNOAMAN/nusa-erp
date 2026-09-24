<?php

return [

    /*
    |--------------------------------------------------------------------------
    | NusaERP Application Settings
    |--------------------------------------------------------------------------
    */

    'name' => 'NusaERP',
    'tagline' => 'ERP Modern untuk UMKM Indonesia',
    'version' => '1.0.0',
    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Tenant Configuration
    |--------------------------------------------------------------------------
    */

    'tenant' => [
        // Tenant identification method: 'subdomain' or 'path'
        'identification' => env('TENANT_IDENTIFICATION', 'path'),

        // Subdomain: {slug}.nusaerp.id
        'domain' => env('TENANT_DOMAIN', 'nusaerp.id'),

        // Super admin domain/path
        'superadmin_slug' => env('SUPERADMIN_SLUG', 'superadmin'),

        // Trial period in days
        'trial_days' => env('TENANT_TRIAL_DAYS', 14),

        // Storage path for tenant files
        'storage_path' => 'tenants/{tenant_id}',
    ],

    /*
    |--------------------------------------------------------------------------
    | Subscription Plans
    |--------------------------------------------------------------------------
    */

    'plans' => [
        'starter' => [
            'name' => 'Starter',
            'max_users' => 3,
            'max_products' => 100,
            'max_warehouses' => 1,
            'features' => ['pos', 'inventory', 'basic_reports'],
        ],
        'growth' => [
            'name' => 'Growth',
            'max_users' => 10,
            'max_products' => 1000,
            'max_warehouses' => 3,
            'features' => ['pos', 'inventory', 'sales', 'purchase', 'crm', 'finance', 'reports'],
        ],
        'enterprise' => [
            'name' => 'Enterprise',
            'max_users' => -1, // unlimited
            'max_products' => -1,
            'max_warehouses' => -1,
            'features' => ['*'], // all features
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Finance Settings
    |--------------------------------------------------------------------------
    */

    'currency' => [
        'code' => 'IDR',
        'symbol' => 'Rp',
        'decimal_places' => 0,
        'thousand_separator' => '.',
        'decimal_separator' => ',',
    ],

    'tax' => [
        'default_rate' => 11, // PPN 11%
        'enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | POS Settings
    |--------------------------------------------------------------------------
    */

    'pos' => [
        'receipt_footer' => 'Terima kasih atas kunjungan Anda!',
        'print_auto' => false,
        'allow_negative_stock' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    'pagination' => [
        'default' => 15,
        'options' => [10, 15, 25, 50, 100],
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    */

    'upload' => [
        'max_size' => 2048, // KB
        'allowed_image_types' => ['jpeg', 'jpg', 'png', 'webp', 'gif'],
        'allowed_document_types' => ['pdf', 'xlsx', 'xls', 'csv'],
        'image_quality' => 85,
        'thumbnail_width' => 300,
        'thumbnail_height' => 300,
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Log
    |--------------------------------------------------------------------------
    */

    'audit' => [
        'enabled' => true,
        'log_login' => true,
        'log_failed_login' => true,
        'retention_days' => 90, // Keep logs for 90 days
    ],

    /*
    |--------------------------------------------------------------------------
    | UI Settings
    |--------------------------------------------------------------------------
    */

    'ui' => [
        'sidebar_collapsed' => false,
        'theme' => 'light', // light | dark
        'primary_color' => '#2563EB',
        'accent_color' => '#22C55E',
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */

    'notifications' => [
        'low_stock_threshold' => true, // Use per-product min_stock
        'low_stock_channels' => ['database', 'mail'],
        'payment_reminder_days' => [3, 7, 14], // Days before due date
    ],

];
