<?php

namespace App\Console\Commands;

use App\Support\MerchantSiteAudit;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('merchant:audit')]
#[Description('Audit Merchant Center readiness without publishing business data')]
class MerchantAuditCommand extends Command
{
    public function handle(MerchantSiteAudit $audit): int
    {
        $report = $audit->run();

        $this->line('Merchant audit '.$report['audited_at']);
        $this->line('Products audited: '.$report['total']);
        $this->line('Catalog products without critical blockers: '.$report['compliant']);
        $this->line('Items requiring correction: '.$report['needs_correction']);
        $this->line('Critical issues: '.$report['critical']);
        $this->line('Warnings: '.$report['warnings']);
        $this->line('Products marked in stock: '.$report['in_stock']);
        $this->line('Bank details present: '.($report['bank_details_present'] ? 'yes' : 'no'));
        $this->line('Robots sitemap: '.($report['robots_sitemap_ok'] ? 'ok' : 'mismatch'));

        foreach ($report['issues'] as $issue) {
            if ($issue['severity'] !== 'CRITICAL') {
                continue;
            }
            $this->error($issue['field'].' — '.$issue['detail']);
        }

        $this->line('Merchant Center account status was not checked. No review was submitted.');

        return $report['critical'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
