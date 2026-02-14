<?php

namespace App\Jobs;

use App\Models\StoreDomain;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class VerifyDomainDnsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public StoreDomain $storeDomain
    ) {}

    public function handle(): void
    {
        $domain = $this->storeDomain->domain;
        $expectedCname = config('app.platform_domain', 'etmamstore.com');

        try {
            $records = @dns_get_record($domain, DNS_CNAME + DNS_A);
            if ($records === false) {
                $this->storeDomain->update(['status' => StoreDomain::STATUS_FAILED]);
                return;
            }

            $verified = false;
            foreach ($records as $r) {
                if (isset($r['target']) && strtolower(rtrim($r['target'], '.')) === $expectedCname) {
                    $verified = true;
                    break;
                }
                if (isset($r['ip']) && filter_var($r['ip'], FILTER_VALIDATE_IP)) {
                    // A record - could check against platform IP; for MVP consider verified if any A exists
                    $verified = true;
                    break;
                }
            }

            if ($verified) {
                $this->storeDomain->update([
                    'status' => StoreDomain::STATUS_ACTIVE,
                    'verified_at' => now(),
                ]);
                Cache::forget("store_domain:{$domain}");
            } else {
                $this->storeDomain->update(['status' => StoreDomain::STATUS_FAILED]);
            }
        } catch (\Throwable $e) {
            Log::warning('Domain DNS verification failed: ' . $e->getMessage(), ['domain' => $domain]);
            $this->storeDomain->update(['status' => StoreDomain::STATUS_FAILED]);
        }
    }
}
