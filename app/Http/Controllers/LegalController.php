<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    public function privacy(): View
    {
        return view('legal.privacy', $this->legalData());
    }

    public function terms(): View
    {
        return view('legal.terms', $this->legalData());
    }

    /**
     * @return array<string, string>
     */
    private function legalData(): array
    {
        return [
            'operatorName' => (string) config('legal.operator_name'),
            'contactEmail' => (string) config('legal.contact_email'),
            'privacyVersion' => (string) config('legal.privacy_version'),
            'termsVersion' => (string) config('legal.terms_version'),
            'effectiveDate' => (string) config('legal.effective_date'),
        ];
    }
}
