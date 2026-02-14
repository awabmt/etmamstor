<?php

return [
    /*
    | Add-on services that stores can purchase. When active on subscription, the related feature pages are unlocked.
    | slug => [ name_ar, name_en, description_ar, description_en, price, interval, icon, unlocks (route path prefix) ]
    */
    'addons' => [
        'warehouse' => [
            'name_ar' => 'المستودعات والفروع',
            'name_en' => 'Warehouses & Branches',
            'description_ar' => 'إدارة مستودعات متعددة، نقل المخزون بين الفروع، وجرد المخزون.',
            'description_en' => 'Manage multiple warehouses, transfer inventory between branches, and stock count.',
            'price' => 99,
            'interval' => 'monthly',
            'icon' => 'bi-building',
            'unlocks' => ['products/branches', 'products/inventory', 'products/transfer', 'products/count'],
        ],
        'orders_pro' => [
            'name_ar' => 'أدوات الطلبات المتقدمة',
            'name_en' => 'Advanced Orders Tools',
            'description_ar' => 'حالات مخصصة، تحديث جماعي، إسناد تلقائي، فواتير مخصصة، حجوزات، وقوالب تصدير.',
            'description_en' => 'Custom statuses, bulk update, auto-assign, custom invoices, reservations, and export templates.',
            'price' => 49,
            'interval' => 'monthly',
            'icon' => 'bi-bag-check',
            'unlocks' => ['orders/settings', 'orders/statuses', 'orders/bulk-status', 'orders/auto-assign', 'orders/invoices', 'orders/reservations', 'orders/custom-fields', 'orders/options', 'orders/export-templates', 'orders/auto-tags'],
        ],
        'products_pro' => [
            'name_ar' => 'أدوات المنتجات المتقدمة',
            'name_en' => 'Advanced Products Tools',
            'description_ar' => 'محرر متقدم، استيراد/تصدير، قيود منتجات، طلب مسبق، ومتاجر التجزئة.',
            'description_en' => 'Advanced editor, import/export, product restrictions, pre-order, and retail stores.',
            'price' => 59,
            'interval' => 'monthly',
            'icon' => 'bi-box-seam',
            'unlocks' => ['products/settings', 'products/categories', 'products/editor', 'products/preorder', 'products/restrictions', 'products/import-platforms', 'products/import-export', 'products/export-templates', 'products/retail'],
        ],
        'payments_pro' => [
            'name_ar' => 'عمليات الدفع والتحويلات',
            'name_en' => 'Payments & Transactions',
            'description_ar' => 'سجل عمليات الدفع الإلكتروني، التحويلات، والمحفظة.',
            'description_en' => 'Online payment transactions log, transfers, and wallet.',
            'price' => 29,
            'interval' => 'monthly',
            'icon' => 'bi-credit-card',
            'unlocks' => ['payments/transactions', 'payments/wallet'],
        ],
    ],
];
