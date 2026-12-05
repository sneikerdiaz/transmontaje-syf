<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function show(string $page): View
    {
        $pages = config('legal.pages', []);

        abort_unless(isset($pages[$page]), 404);

        $siteContent = SiteContent::defaults();

        if (Schema::hasTable('site_contents')) {
            $row = SiteContent::query()->first();

            if ($row) {
                $siteContent = array_merge($siteContent, $row->only(array_keys($siteContent)));
            }
        }

        $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
        $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
        $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';

        return view('public.tsyf.legal-page', [
            'pageKey' => $page,
            'pageData' => $pages[$page],
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
        ]);
    }
}
