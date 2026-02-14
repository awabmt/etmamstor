<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ErtibatDomainService
{
    protected string $baseUrl;

    protected ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('ertibat.api_base_url', 'https://int-api-test.hawsabah.sa/api/v1'), '/');
        $this->apiKey = config('ertibat.api_key');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    /**
     * Check if a domain (name + TLD) is available.
     *
     * @param  string  $domainName  Domain name without TLD (e.g. "example")
     * @param  string  $tld  TLD including dot (e.g. ".sa", ".com")
     * @param  string  $domainCategory  "saudi" or "global"
     * @return array{domain: string, isAvailable: bool, tld: string, error?: string}
     */
    public function checkAvailability(string $domainName, string $tld = '.sa', string $domainCategory = 'saudi'): array
    {
        if (! $this->isConfigured()) {
            return ['domain' => $domainName . $tld, 'isAvailable' => false, 'tld' => $tld, 'error' => 'API not configured'];
        }

        // Same as: curl .../domain-management/check-domain -d '{"domain_name":"awab","tld":".sa","domain_category":"Saudi"}'
        $url = config('ertibat.check_domain_url');
        $categoryForApi = $domainCategory === 'global' ? 'Global' : 'Saudi';
        $body = [
            'domain_name' => preg_replace('/\.+/', '', $domainName),
            'tld' => $tld,
            'domain_category' => $categoryForApi,
        ];

        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Accept' => 'application/json, text/plain, */*',
                'Accept-Language' => 'en',
                'Content-Type' => 'application/json',
                'Language' => 'en',
            ])->timeout(15)->post($url, $body);

            $data = $response->json();
            if ($data === null && $response->successful()) {
                $raw = $response->body();
                $data = is_string($raw) ? json_decode($raw, true) : null;
            }
            if ($response->successful() && is_array($data)) {
                Log::debug('Ertibat check-domain response', ['body' => $data]);
                $normalizedTld = str_starts_with($tld, '.') ? $tld : '.' . $tld;
                $expectedDomain = $domainName . $normalizedTld;
                $parsed = $this->parseAvailabilityFromResponse($data, $expectedDomain, $normalizedTld);
                return [
                    'domain' => $parsed['domain'],
                    'isAvailable' => $parsed['isAvailable'],
                    'tld' => $parsed['tld'],
                ];
            }

            $bodyRaw = $response->body();
            $message = is_array($data) ? ($data['message'] ?? $data['error'] ?? null) : null;
            $message = $message ?: (is_string($bodyRaw) && strlen($bodyRaw) < 500 ? $bodyRaw : 'Domain check failed');
            Log::warning('Ertibat check-domain failed', [
                'status' => $response->status(),
                'url' => $url,
                'request_domain' => $domainName,
                'request_tld' => $tld,
                'body' => $data ?? $bodyRaw,
            ]);

            return [
                'domain' => $domainName . $tld,
                'isAvailable' => false,
                'tld' => $tld,
                'error' => is_string($message) ? $message : 'Domain check failed (HTTP ' . $response->status() . ')',
            ];
        } catch (\Throwable $e) {
            Log::error('Ertibat check-domain exception', ['message' => $e->getMessage()]);
            return [
                'domain' => $domainName . $tld,
                'isAvailable' => false,
                'tld' => $tld,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Parse availability from API response.
     * Supports: single object with isAvailable, or array of items (find by domain/tld).
     *
     * @param  array  $data  Response body
     * @param  string  $expectedDomain  e.g. "awab.sa"
     * @param  string  $expectedTld  e.g. ".sa"
     * @return array{domain: string, isAvailable: bool, tld: string}
     */
    protected function parseAvailabilityFromResponse(array $data, string $expectedDomain, string $expectedTld): array
    {
        $default = [
            'domain' => $expectedDomain,
            'isAvailable' => false,
            'tld' => $expectedTld,
        ];

        $checkOne = function (array $d): ?bool {
            $toBool = function ($v): bool {
                if (is_bool($v)) {
                    return $v;
                }
                if (is_string($v)) {
                    return strtolower($v) === 'true' || $v === '1';
                }
                return (bool) $v;
            };
            if (isset($d['isAvailable'])) {
                return $toBool($d['isAvailable']);
            }
            if (isset($d['is_available'])) {
                return $toBool($d['is_available']);
            }
            if (array_key_exists('available', $d)) {
                return $toBool($d['available']);
            }
            if (isset($d['domain_available'])) {
                return (bool) $d['domain_available'];
            }
            if (isset($d['status']) && is_string($d['status'])) {
                $s = strtolower($d['status']);
                if (in_array($s, ['available', 'free', 'success', 'true'], true)) {
                    return true;
                }
                if (in_array($s, ['taken', 'unavailable', 'registered', 'false'], true)) {
                    return false;
                }
            }
            if (isset($d['availability']) && is_string($d['availability'])) {
                $a = strtolower($d['availability']);
                if (in_array($a, ['available', 'free', 'yes', 'true'], true)) {
                    return true;
                }
                if (in_array($a, ['taken', 'unavailable', 'no', 'false', 'registered'], true)) {
                    return false;
                }
            }
            return null;
        };

        $findInList = function (array $list) use ($expectedDomain, $expectedTld, $checkOne, $default): array {
            foreach ($list as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $itemDomain = (string) ($item['domain'] ?? $item['domain_name'] ?? '');
                $itemTldRaw = (string) ($item['tld'] ?? '');
                $itemTld = $itemTldRaw !== '' ? (str_starts_with($itemTldRaw, '.') ? $itemTldRaw : '.' . $itemTldRaw) : '';
                $itemFull = $itemDomain !== '' && $itemTld !== '' && ! str_contains($itemDomain, '.')
                    ? $itemDomain . $itemTld
                    : $itemDomain;
                $expectedDomainLower = strtolower($expectedDomain);
                $match = strtolower($itemDomain) === $expectedDomainLower
                    || strtolower($itemFull) === $expectedDomainLower
                    || $itemTld === $expectedTld
                    || ($itemTld === $expectedTld && $itemDomain !== '' && strtolower($itemDomain . $itemTld) === $expectedDomainLower);
                if ($match) {
                    $av = $checkOne($item);
                    return [
                        'domain' => $itemFull ?: $expectedDomain,
                        'isAvailable' => $av ?? false,
                        'tld' => $itemTld ?: $expectedTld,
                    ];
                }
            }
            return $default;
        };

        // API may return array of items: [{ "domain": "x.sa", "isAvailable": true, "tld": ".sa", "classkey": null }, ...]
        $getListFromData = function (array $d): ?array {
            if (array_is_list($d)) {
                return $d;
            }
            foreach (['data', 'results', 'domains', 'items'] as $key) {
                if (isset($d[$key]) && is_array($d[$key])) {
                    $arr = $d[$key];
                    if (array_is_list($arr) || (count($arr) > 0 && is_array(reset($arr)))) {
                        return $arr;
                    }
                }
            }
            return null;
        };

        $list = $getListFromData($data);
        if ($list !== null) {
            return $findInList($list);
        }

        $value = $checkOne($data);
        if ($value !== null) {
            return [
                'domain' => $data['domain'] ?? $expectedDomain,
                'isAvailable' => $value,
                'tld' => isset($data['tld']) ? (str_starts_with($data['tld'], '.') ? $data['tld'] : '.' . $data['tld']) : $expectedTld,
            ];
        }
        $singleObjectKeys = ['data', 'result', 'response'];
        foreach ($singleObjectKeys as $key) {
            if (isset($data[$key]) && is_array($data[$key]) && ! array_is_list($data[$key])) {
                $inner = $data[$key];
                $value = $checkOne($inner);
                if ($value !== null) {
                    return [
                        'domain' => $inner['domain'] ?? $expectedDomain,
                        'isAvailable' => $value,
                        'tld' => isset($inner['tld']) ? (str_starts_with($inner['tld'], '.') ? $inner['tld'] : '.' . $inner['tld']) : $expectedTld,
                    ];
                }
            }
        }
        Log::debug('Ertibat check-domain: unknown availability format', ['keys' => array_keys($data), 'sample' => is_array($data) ? array_slice($data, 0, 3) : $data]);

        return $default;
    }

    /**
     * Check availability for multiple TLDs at once.
     *
     * @param  string  $domainName  Domain name without TLD (e.g. "example")
     * @param  array  $tlds  TLDs including dot (e.g. [".sa", ".com"])
     * @param  string  $domainCategory  "saudi" or "global"
     * @return array{results: array<int, array{domain: string, isAvailable: bool, tld: string, error?: string}>}
     */
    public function checkAvailabilityBulk(string $domainName, array $tlds = ['.sa', '.com', '.com.sa', '.net.sa', '.org.sa'], string $domainCategory = 'saudi'): array
    {
        $results = [];
        foreach ($tlds as $tld) {
            $tld = str_starts_with($tld, '.') ? $tld : '.' . $tld;
            $results[] = $this->checkAvailability($domainName, $tld, $domainCategory);
        }
        return ['results' => $results];
    }

    /**
     * Create (register) a domain via Ertibat API.
     *
     * @param  array{domain_name: string, tld: string, years?: int, domain_category?: string, contacts: array}  $params
     * @return array{status: string, domainId?: string, message?: string, error?: string}
     */
    public function createDomain(array $params): array
    {
        if (! $this->isConfigured()) {
            return ['status' => 'error', 'error' => 'API not configured'];
        }

        $url = config('ertibat.create_domain_url');
        $domainName = preg_replace('/\.+/', '', $params['domain_name'] ?? '');
        $tldRaw = $params['tld'] ?? '.sa';
        $tld = ltrim($tldRaw, '.');
        $contacts = $params['contacts'] ?? [];

        $registrant = $this->normalizeContactForApi($contacts['registrant'] ?? []);
        $fallback = $registrant;
        $body = [
            'domain_name' => $domainName,
            'tld' => $tld,
            'years' => (int) ($params['years'] ?? 1),
            'domain_category' => $params['domain_category'] ?? 'Saudi',
            'contacts' => [
                'registrant' => $registrant,
                'administrator' => $this->normalizeContactForApi($contacts['administrator'] ?? $contacts['admin'] ?? $contacts['registrant'] ?? [], $fallback),
                'technical' => $this->normalizeContactForApi($contacts['technical'] ?? $contacts['registrant'] ?? [], $fallback),
                'billing' => $this->normalizeContactForApi($contacts['billing'] ?? $contacts['registrant'] ?? [], $fallback),
            ],
            'domain_type' => $params['domain_type'] ?? config('ertibat.domain_type', 'PERSONAL_REGISTRANT'),
        ];

        if (! empty($params['ns'])) {
            $body['ns'] = $params['ns'];
        }
        if (! empty($params['support_documents'])) {
            $body['support_documents'] = $params['support_documents'];
        }
        if (! empty($params['additional_files'])) {
            $body['additional_files'] = $params['additional_files'];
        }

        Log::debug('Ertibat create-domain request', [
            'domain_name' => $body['domain_name'],
            'tld' => $body['tld'],
            'years' => $body['years'],
            'domain_category' => $body['domain_category'],
            'domain_type' => $body['domain_type'],
        ]);

        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Accept' => 'application/json, text/plain, */*',
                'Content-Type' => 'application/json',
                'Accept-Language' => config('ertibat.language', 'en'),
                'language' => config('ertibat.language', 'en'),
            ])->timeout(30)->post($url, $body);

            $data = $response->json();
            $domainInfo = $data['domain'] ?? null;
            $isSuccess = $response->successful() && is_array($data) && (
                ($data['status'] ?? '') === 'success'
                || (is_array($domainInfo) && isset($domainInfo['domain_name'], $domainInfo['tld']))
            );
            if ($isSuccess) {
                $dn = is_array($domainInfo) ? ($domainInfo['domain_name'] ?? '') : '';
                $tl = is_array($domainInfo) ? ($domainInfo['tld'] ?? '') : $tld;
                $fullDomain = $dn !== '' && $tl !== ''
                    ? $dn . (str_starts_with($tl, '.') ? $tl : '.' . $tl)
                    : $domainName . (str_starts_with($tld, '.') ? $tld : '.' . $tld);
                return [
                    'status' => 'success',
                    'domainId' => $data['domainId'] ?? $domainInfo['id'] ?? null,
                    'message' => $data['message'] ?? 'Domain created successfully',
                    'domain' => $domainInfo,
                    'full_domain' => $fullDomain,
                    'price' => $data['price'] ?? null,
                ];
            }

            $bodyRaw = $response->body();
            $message = null;
            if (is_array($data)) {
                $message = $data['message'] ?? $data['error'] ?? null;
                if (isset($data['errors']) && (is_string($data['errors']) || is_array($data['errors']))) {
                    $errStr = is_array($data['errors']) ? json_encode($data['errors']) : $data['errors'];
                    $message = $message ? $message . ' ' . $errStr : $errStr;
                }
            }
            $message = $message ?: (is_string($bodyRaw) && strlen($bodyRaw) < 500 ? $bodyRaw : 'Domain creation failed');
            Log::warning('Ertibat create-domain failed', ['status' => $response->status(), 'url' => $url, 'body' => $data ?? $bodyRaw]);

            return [
                'status' => 'error',
                'error' => is_string($message) ? $message : 'Domain creation failed (HTTP ' . $response->status() . ')',
            ];
        } catch (\Throwable $e) {
            Log::error('Ertibat create-domain exception', ['message' => $e->getMessage()]);
            return ['status' => 'error', 'error' => $e->getMessage()];
        }
    }

    /**
     * Normalize contact to Ertibat create-domain API format.
     * API expects: full_name, street_address1, city, postcode, country, mobile (+966.5xxxxxxxx), email.
     *
     * @param  array  $c  Contact data (name, email, phone, address.street, address.city, address.postal_code, address.country)
     * @param  array  $fallback  Optional fallback when fields are empty
     */
    protected function normalizeContactForApi(array $c, array $fallback = []): array
    {
        $address = $c['address'] ?? [];
        $fullName = trim((string) ($c['name'] ?? $fallback['full_name'] ?? ''));
        $street = trim((string) ($address['street'] ?? $fallback['street_address1'] ?? ''));
        $city = trim((string) ($address['city'] ?? $fallback['city'] ?? ''));
        $postcode = trim((string) ($address['postal_code'] ?? $fallback['postcode'] ?? ''));
        $countryRaw = (string) ($address['country'] ?? $fallback['country'] ?? 'SA');
        $countryCode = strtoupper(preg_replace('/[^A-Za-z]/', '', trim($countryRaw))) ?: 'SA';
        if (! preg_match('/^[A-Z]{2}$/', $countryCode)) {
            $countryCode = 'SA';
        }
        // API requires valid country code from their docs (e.g. ISO alpha-2: SA), not "saudi"
        $country = $countryCode;
        $mobile = $this->normalizeSaudiMobile($c['phone'] ?? $fallback['mobile'] ?? '');
        $email = trim((string) ($c['email'] ?? $fallback['email'] ?? ''));

        return [
            'full_name' => $fullName !== '' ? $fullName : '-',
            'street_address1' => $street !== '' ? $street : '-',
            'city' => $city !== '' ? $city : '-',
            'postcode' => $postcode !== '' ? $postcode : '-',
            'country' => (string) $country,
            'mobile' => $mobile,
            'email' => $email !== '' ? $email : 'noreply@example.com',
        ];
    }

    /**
     * Normalize phone to Saudi API format: +966.5xxxxxxxx (dot after 966, then 9 digits).
     */
    protected function normalizeSaudiMobile(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) >= 9 && (str_starts_with($digits, '966') || str_starts_with($digits, '05') || str_starts_with($digits, '5'))) {
            if (str_starts_with($digits, '966')) {
                $digits = substr($digits, 3);
            }
            if (str_starts_with($digits, '0')) {
                $digits = substr($digits, 1);
            }
            if (str_starts_with($digits, '5') && strlen($digits) === 9) {
                return '+966.' . $digits;
            }
        }
        return '+966.500000000';
    }

    protected function normalizeContact(array $c): array
    {
        $address = $c['address'] ?? [];
        return [
            'name' => $c['name'] ?? '',
            'email' => $c['email'] ?? '',
            'phone' => $c['phone'] ?? '',
            'address' => [
                'street' => $address['street'] ?? '',
                'city' => $address['city'] ?? '',
                'postal_code' => $address['postal_code'] ?? '',
                'country' => $address['country'] ?? 'SA',
            ],
        ];
    }
}
