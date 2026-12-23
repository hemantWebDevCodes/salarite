<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\Concerns\EmployerPage;
use Illuminate\Http\Request;

/**
 * Users: All Admins / All Employees of this employer account.
 *
 * DATABASE JODNE KE LIYE sirf users() aur store() badlein. Har row ke keys:
 *   id, type (1 = admin, 2 = employee), name, email, phone, is_manager (bool), status (active|inactive)
 */
class UsersController extends Controller
{
    use EmployerPage;

    public const TYPES = [1 => 'All Admins', 2 => 'All Employees'];

    public function index(Request $request)
    {
        $all = $this->users();
        $type = array_key_exists((int) $request->query('type'), self::TYPES) ? (int) $request->query('type') : 2;
        $q = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['active', 'inactive'], true) ? $request->query('status') : '';
        $page = max(1, (int) $request->query('page', 1));
        $per = 10;

        $counts = [];
        foreach (array_keys(self::TYPES) as $t) {
            $counts[$t] = count(array_filter($all, fn ($u) => $u['type'] === $t));
        }

        $rows = array_values(array_filter($all, function ($u) use ($type, $q, $status) {
            if ($u['type'] !== $type) return false;
            if ($status !== '' && $u['status'] !== $status) return false;
            return $q === '' || str_contains(mb_strtolower($u['name'].' '.$u['email'].' '.$u['phone']), mb_strtolower($q));
        }));

        $found = count($rows);
        $lastPage = max(1, (int) ceil($found / $per));
        $page = min($page, $lastPage);

        return view('pages.employer.users', [
            'account' => $this->account(), 'isSample' => $this->sample(),
            'rows' => array_slice($rows, ($page - 1) * $per, $per),
            'types' => self::TYPES, 'type' => $type, 'counts' => $counts, 'q' => $q, 'status' => $status,
            'page' => $page, 'lastPage' => $lastPage, 'found' => $found, 'per' => $per,
            'pages' => $this->pageList($page, $lastPage),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:80',
            'email'      => 'required|email|max:120',
            'phone'      => ['required', 'regex:/^[0-9+\-\s]{8,15}$/'],
            'is_manager' => 'nullable|boolean',
        ]);

        // TODO: yahan employee create karein (User::create([... 'type' => 2 ...])).

        return redirect()->route('employer.users', ['type' => 2])->with('status', $data['name'].' added as an employee.');
    }

    private function users(): array
    {
        if (! $this->sample()) {
            return []; // TODO: apne database se
        }

        return [
            ['id' => 1, 'type' => 1, 'name' => 'Testing emp', 'email' => 'testing.emp@salarite.com', 'phone' => '9876543210', 'is_manager' => true, 'status' => 'active'],
            ['id' => 2, 'type' => 1, 'name' => 'Rahul Sharma', 'email' => 'rahul.sharma@salarite.com', 'phone' => '9811122233', 'is_manager' => true, 'status' => 'active'],
            ['id' => 3, 'type' => 2, 'name' => 'test u', 'email' => 'testu@mailinator.com', 'phone' => '0123456789', 'is_manager' => false, 'status' => 'active'],
            ['id' => 4, 'type' => 2, 'name' => 'test employee', 'email' => 'testemp1@mailinator.com', 'phone' => '0123456789', 'is_manager' => false, 'status' => 'active'],
            ['id' => 5, 'type' => 2, 'name' => 'Diksha Tiwari', 'email' => 'diksha.tiwari+01@salarite.com', 'phone' => '1234567890', 'is_manager' => true, 'status' => 'active'],
        ];
    }
}
