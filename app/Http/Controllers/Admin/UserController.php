<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\LogsActivity;
use App\Http\Controllers\Concerns\ProvidesDashboardNavigation;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Rules\Username;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    use LogsActivity, ProvidesDashboardNavigation;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $roleId = $request->query('role');

        $users = User::query()
            ->with('role')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(is_numeric($roleId), fn ($query) => $query->where('role_id', $roleId))
            ->orderBy('user_id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.admin.users', [
            'navigation' => $this->navigationFor($request),
            'users' => $users,
            'roles' => Role::orderBy('role_name')->get(),
            'search' => $search,
            'roleId' => $roleId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createUser', [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:30', new Username],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role_id' => ['required', 'integer', 'exists:roles,role_id'],
            'password' => ['required', 'string', Password::defaults()],
        ]);

        $validated['status'] = 'active';

        $user = User::create($validated);

        $this->logActivity('Menambah User Baru : '.$user->name, 'Manajemen User');

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User baru berhasil ditambahkan.');
    }
}
