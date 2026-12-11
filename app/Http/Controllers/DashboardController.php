<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->user()?->role?->role_name;

        $view = match ($role) {
            'Admin' => 'dashboards.admin',
            'Staff Inbound' => 'dashboards.inbound',
            'Staff Inventory Control' => 'dashboards.inventory',
            'Staff Outbound' => 'dashboards.outbound',
            'Warehouse Manager' => 'dashboards.manager',
            default => null,
        };

        abort_if($view === null, 403);

        $navigation = data_get(config('dashboard.roles'), $role, [
            'items' => [],
            'footer' => [],
        ]);

        return view($view, ['navigation' => $navigation]);
    }
}
