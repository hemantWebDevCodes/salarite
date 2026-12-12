<?php

namespace App\Http\Controllers\Employer\Concerns;

use Illuminate\Support\Facades\Storage;

/** Common bits for employer pages: sidebar account box, sample-data switch, tiny pager helper. */
trait EmployerPage
{
    /** Sample data sirf local env me (ya config('employer.show_sample') true ho). */
    protected function sample(): bool
    {
        return app()->environment('local') || (bool) config('employer.show_sample');
    }

    protected function account(): array
    {
        $draft = session('employer_draft', []);
        $logo = !empty($draft['data']['logo_path']) ? Storage::disk('public')->url($draft['data']['logo_path']) : null;

        return [
            'company_name'  => $draft['gst']['trade_name'] ?? $draft['data']['company_name'] ?? 'Your company',
            'logo_url'      => $logo,
            'support_phone' => config('employer.support_phone'),
        ];
    }

    /** Page numbers to show: first, last and the ones around the current page. */
    protected function pageList(int $page, int $last): array
    {
        return array_values(array_filter(range(1, $last), fn ($n) => $n === 1 || $n === $last || abs($n - $page) <= 1));
    }
}
