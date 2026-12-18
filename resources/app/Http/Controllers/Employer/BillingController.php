<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\Concerns\EmployerPage;
use Illuminate\Http\Request;

/**
 * Billing & Payments: invoice list with status tabs, search, sort and pagination.
 *
 * DATABASE JODNE KE LIYE sirf invoices() badlein. Har row ke keys:
 *   id, status (completed|pending|failed), created_at (Y-m-d H:i:s), name, amount (number), order_no (optional)
 */
class BillingController extends Controller
{
    use EmployerPage;

    public const TABS = ['all' => 'All', 'completed' => 'Completed', 'pending' => 'Pending'];
    public const SORTS = ['newest' => 'Newest first', 'oldest' => 'Oldest first', 'high' => 'Amount: high to low', 'low' => 'Amount: low to high'];

    public function index(Request $request)
    {
        $all = $this->invoices();

        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'all';
        $sort = array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'newest';
        $per = in_array((int) $request->query('per'), [10, 20, 50], true) ? (int) $request->query('per') : 10;
        $q = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));

        $counts = ['all' => count($all)];
        foreach (['completed', 'pending'] as $s) {
            $counts[$s] = count(array_filter($all, fn ($r) => $r['status'] === $s));
        }

        $paid = array_sum(array_map(fn ($r) => $r['status'] === 'completed' ? $r['amount'] : 0, $all));
        $due = array_sum(array_map(fn ($r) => $r['status'] === 'pending' ? $r['amount'] : 0, $all));
        $last = collect($all)->where('status', 'completed')->sortByDesc('created_at')->first();
        $stats = [
            'paid' => $paid, 'due' => $due, 'invoices' => count($all),
            'last' => $last ? date('j M Y', strtotime($last['created_at'])) : '—',
        ];

        $rows = array_values(array_filter($all, function ($r) use ($tab, $q) {
            if ($tab !== 'all' && $r['status'] !== $tab) return false;
            if ($q !== '') {
                $hay = mb_strtolower($r['name'].' '.$r['created_at'].' '.$r['amount'].' '.($r['order_no'] ?? '').' '.$r['status']);
                if (! str_contains($hay, mb_strtolower($q))) return false;
            }
            return true;
        }));

        usort($rows, match ($sort) {
            'oldest' => fn ($a, $b) => strcmp($a['created_at'], $b['created_at']),
            'high'   => fn ($a, $b) => $b['amount'] <=> $a['amount'],
            'low'    => fn ($a, $b) => $a['amount'] <=> $b['amount'],
            default  => fn ($a, $b) => strcmp($b['created_at'], $a['created_at']),
        });

        $found = count($rows);
        $lastPage = max(1, (int) ceil($found / $per));
        $page = min($page, $lastPage);

        return view('pages.employer.billing', [
            'account' => $this->account(), 'isSample' => $this->sample(),
            'rows' => array_slice($rows, ($page - 1) * $per, $per),
            'tabs' => self::TABS, 'counts' => $counts, 'tab' => $tab, 'sorts' => self::SORTS, 'sort' => $sort,
            'q' => $q, 'per' => $per, 'page' => $page, 'lastPage' => $lastPage, 'found' => $found,
            'pages' => $this->pageList($page, $lastPage), 'stats' => $stats,
        ]);
    }

    public function invoice(int $id)
    {
        abort_if(collect($this->invoices())->firstWhere('id', $id) === null, 404);
        // TODO: invoice PDF yahan stream/download karein.
        return back()->with('status', 'Invoice download yahan connect karein.');
    }

    public function pay(int $id)
    {
        abort_if(collect($this->invoices())->firstWhere('id', $id) === null, 404);
        // TODO: payment gateway par redirect.
        return back()->with('status', 'Payment gateway yahan connect karein.');
    }

    private function invoices(): array
    {
        if (! $this->sample()) {
            return []; // TODO: apne database se
        }

        $rows = [
            ['completed', '2026-11-26 13:21:42', 3007.82], ['completed', '2026-08-20 17:47:29', 3007.82],
            ['completed', '2026-08-01 17:53:29', 3538.82], ['completed', '2026-07-28 17:37:27', 3538.82],
            ['completed', '2026-07-28 15:16:25', 3538.82], ['completed', '2026-07-14 16:37:47', 3538.82],
            ['completed', '2026-07-13 18:32:44', 3538.82], ['completed', '2026-07-09 12:23:58', 3007.82],
            ['completed', '2026-07-08 19:06:16', 3007.82], ['completed', '2026-07-08 18:03:38', 3007.82],
            ['completed', '2026-07-08 17:41:21', 3007.82], ['completed', '2026-07-08 17:23:24', 3007.82],
            ['completed', '2026-07-04 14:51:56', 3007.82], ['pending', '2025-01-10 16:29:49', 472.00],
            ['pending', '2025-01-10 16:23:54', 1770.00], ['completed', '2025-01-10 13:33:58', 1180.00],
        ];

        return array_map(fn ($r, $i) => [
            'id' => $i + 1, 'status' => $r[0], 'created_at' => $r[1], 'name' => 'testing emp',
            'amount' => $r[2], 'order_no' => 'INV-'.str_pad((string) (1040 - $i), 5, '0', STR_PAD_LEFT),
        ], $rows, array_keys($rows));
    }
}
