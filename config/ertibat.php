<?php

return [
    'api_base_url' => env('ERTIBAT_API_BASE_URL', 'https://int-api-test.hawsabah.sa/api/v1'),
    'api_key' => env('ERTIBAT_API_KEY'),
    'default_tld' => env('ERTIBAT_DEFAULT_TLD', '.sa'),
    'default_domain_category' => env('ERTIBAT_DEFAULT_CATEGORY', 'saudi'),
    // التحقق من توفر النطاق (domain-management/check-domain)
    'check_domain_url' => env('ERTIBAT_CHECK_DOMAIN_URL', 'https://int-api-test.hawsabah.sa/api/v1/domain-management/check-domain'),
    // إنشاء/شراء نطاق (domain-management/create-domain)
    'create_domain_url' => env('ERTIBAT_CREATE_DOMAIN_URL', 'https://int-api-test.hawsabah.sa/api/v1/domain-management/create-domain'),
    'domain_type' => env('ERTIBAT_DOMAIN_TYPE', 'PERSONAL_REGISTRANT'),
    'language' => env('ERTIBAT_LANGUAGE', 'en'),
];
