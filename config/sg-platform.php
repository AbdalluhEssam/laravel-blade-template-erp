<?php
/**
 * SG Platform — Application Configuration
 *
 * Contains company context, currency, locale, and platform defaults.
 * Controllers and services will override these with database values.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Default Country & Currency
    |--------------------------------------------------------------------------
    | Default country: Egypt (EG) | Default currency: EGP
    | This MUST NOT default to Saudi Arabia (SAR).
    */
    'default_country'  => env('SG_DEFAULT_COUNTRY', 'EG'),
    'default_currency' => env('SG_DEFAULT_CURRENCY', 'EGP'),
    'default_locale'   => env('SG_DEFAULT_LOCALE', 'en'),
    'default_timezone' => env('SG_DEFAULT_TIMEZONE', 'Africa/Cairo'),

    /*
    |--------------------------------------------------------------------------
    | Supported Countries
    |--------------------------------------------------------------------------
    */
    'countries' => [
        'EG' => ['name' => 'Egypt',        'currency' => 'EGP', 'flag' => '🇪🇬', 'locale' => 'ar'],
        'SA' => ['name' => 'Saudi Arabia', 'currency' => 'SAR', 'flag' => '🇸🇦', 'locale' => 'ar'],
        'AE' => ['name' => 'UAE',          'currency' => 'AED', 'flag' => '🇦🇪', 'locale' => 'ar'],
        'KW' => ['name' => 'Kuwait',       'currency' => 'KWD', 'flag' => '🇰🇼', 'locale' => 'ar'],
        'QA' => ['name' => 'Qatar',        'currency' => 'QAR', 'flag' => '🇶🇦', 'locale' => 'ar'],
        'BH' => ['name' => 'Bahrain',      'currency' => 'BHD', 'flag' => '🇧🇭', 'locale' => 'ar'],
        'OM' => ['name' => 'Oman',         'currency' => 'OMR', 'flag' => '🇴🇲', 'locale' => 'ar'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Currencies
    |--------------------------------------------------------------------------
    */
    'currencies' => [
        'EGP' => ['name' => 'Egyptian Pound',    'symbol' => 'ج.م', 'decimals' => 2],
        'SAR' => ['name' => 'Saudi Riyal',       'symbol' => 'ر.س', 'decimals' => 2],
        'AED' => ['name' => 'UAE Dirham',        'symbol' => 'د.إ', 'decimals' => 2],
        'KWD' => ['name' => 'Kuwaiti Dinar',     'symbol' => 'د.ك', 'decimals' => 3],
        'QAR' => ['name' => 'Qatari Riyal',      'symbol' => 'ر.ق', 'decimals' => 2],
        'BHD' => ['name' => 'Bahraini Dinar',    'symbol' => 'د.ب', 'decimals' => 3],
        'OMR' => ['name' => 'Omani Rial',        'symbol' => 'ر.ع', 'decimals' => 3],
        'USD' => ['name' => 'US Dollar',         'symbol' => '$',   'decimals' => 2],
        'EUR' => ['name' => 'Euro',              'symbol' => '€',   'decimals' => 2],
    ],

    /*
    |--------------------------------------------------------------------------
    | Mock Companies (demo data — replace with DB queries)
    |--------------------------------------------------------------------------
    */
    'companies' => [
        [
            'id'           => 1,
            'name'         => 'SG Group',
            'short_name'   => 'SGG',
            'description'  => 'Holding Company',
            'accent_color' => '#2563EB',
            'logo'         => 'sgg.svg',
            'currency'     => 'EGP',
            'country'      => 'EG',
        ],
        [
            'id'           => 2,
            'name'         => 'Corbits',
            'short_name'   => 'COR',
            'description'  => 'Technology Division',
            'accent_color' => '#7C3AED',
            'logo'         => 'corbits.svg',
            'currency'     => 'EGP',
            'country'      => 'EG',
        ],
        [
            'id'           => 3,
            'name'         => 'Glu Family',
            'short_name'   => 'GLU',
            'description'  => 'Consumer Products',
            'accent_color' => '#059669',
            'logo'         => 'glu.svg',
            'currency'     => 'EGP',
            'country'      => 'EG',
        ],
        [
            'id'           => 4,
            'name'         => 'M&A',
            'short_name'   => 'M&A',
            'description'  => 'Mergers & Acquisitions',
            'accent_color' => '#EA580C',
            'logo'         => 'mna.svg',
            'currency'     => 'EGP',
            'country'      => 'EG',
        ],
        [
            'id'           => 5,
            'name'         => 'Glus Family',
            'short_name'   => 'GLUS',
            'description'  => 'Regional Operations',
            'accent_color' => '#DC2626',
            'logo'         => 'glus.svg',
            'currency'     => 'EGP',
            'country'      => 'EG',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation Configuration (translation-key driven)
    |--------------------------------------------------------------------------
    | Each item uses titleKey for i18n — never hardcode English text here.
    */
    'navigation' => [
        [
            'group_key' => 'navigation.group_overview',
            'items' => [
                ['title_key' => 'navigation.dashboard',    'route' => 'dashboard',    'icon' => 'layout-dashboard', 'permission' => null],
                ['title_key' => 'navigation.ai_assistant', 'route' => 'crm.index',    'icon' => 'bot',              'permission' => null],
            ],
        ],
        [
            'group_key' => 'navigation.group_modules',
            'items' => [
                ['title_key' => 'navigation.crm',         'route' => 'crm.index',         'icon' => 'users',          'badge' => '12',  'permission' => 'crm.view'],
                ['title_key' => 'navigation.sales',       'route' => 'sales.index',       'icon' => 'trending-up',    'badge' => null,  'permission' => 'sales.view'],
                ['title_key' => 'navigation.inventory',   'route' => 'inventory.index',   'icon' => 'package',        'badge' => null,  'permission' => 'inventory.view'],
                ['title_key' => 'navigation.purchasing',  'route' => 'purchasing.index',  'icon' => 'truck',          'badge' => null,  'permission' => 'purchasing.view'],
                ['title_key' => 'navigation.accounting',  'route' => 'accounting.index',  'icon' => 'banknote',       'badge' => null,  'permission' => 'accounting.view'],
                ['title_key' => 'navigation.hr',          'route' => 'hr.index',          'icon' => 'briefcase',      'badge' => null,  'permission' => 'hr.view'],
                ['title_key' => 'navigation.projects',    'route' => 'projects.index',    'icon' => 'folder-kanban',  'badge' => null,  'permission' => 'projects.view'],
                ['title_key' => 'navigation.operations',  'route' => 'operations.index',  'icon' => 'clipboard-list', 'badge' => null,  'permission' => 'operations.view'],
            ],
        ],
        [
            'group_key' => 'navigation.group_intelligence',
            'items' => [
                ['title_key' => 'navigation.reports',   'route' => 'reports.index',   'icon' => 'pie-chart',   'badge' => null, 'permission' => 'reports.view'],
                ['title_key' => 'navigation.analytics', 'route' => 'analytics.index', 'icon' => 'bar-chart-3', 'badge' => null, 'permission' => 'analytics.view'],
            ],
        ],
        [
            'group_key' => 'navigation.group_administration',
            'items' => [
                ['title_key' => 'navigation.companies',   'route' => 'companies.index',   'icon' => 'building-2',  'badge' => null, 'permission' => 'companies.view'],
                ['title_key' => 'navigation.users',       'route' => 'users.index',       'icon' => 'users',       'badge' => null, 'permission' => 'users.view'],
                ['title_key' => 'navigation.roles',       'route' => 'roles.index',       'icon' => 'shield',      'badge' => null, 'permission' => 'roles.view'],
                ['title_key' => 'navigation.audit_logs',  'route' => 'audit-logs.index',  'icon' => 'scroll-text', 'badge' => null, 'permission' => 'audit.view'],
                ['title_key' => 'navigation.integrations','route' => 'integrations.index','icon' => 'puzzle',      'badge' => null, 'permission' => 'integrations.view'],
                ['title_key' => 'navigation.settings',    'route' => 'settings.index',    'icon' => 'settings',    'badge' => null, 'permission' => null],
            ],
        ],
    ],
];
