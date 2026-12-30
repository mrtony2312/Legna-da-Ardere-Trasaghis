<?php

namespace App\Http\Controllers;

use App\Support\MerchantSiteAudit;
use Illuminate\View\View;

class AdminMerchantAuditController extends Controller
{
    public function show(MerchantSiteAudit $audit): View
    {
        return view('admin.merchant-audit', [
            'report' => $audit->run(),
        ]);
    }
}
