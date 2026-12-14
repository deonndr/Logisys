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

        return view($view, ['navigation' => $this->navigationFor($request)]);
    }

    public function purchaseOrder(Request $request): View
    {
        return view('dashboards.inbound.purchase-order', ['navigation' => $this->navigationFor($request)]);
    }

    public function qcKarantina(Request $request): View
    {
        return view('dashboards.inbound.qc-karantina', ['navigation' => $this->navigationFor($request)]);
    }

    public function putaway(Request $request): View
    {
        return view('dashboards.inbound.putaway', ['navigation' => $this->navigationFor($request)]);
    }

    public function riwayatMutasi(Request $request): View
    {
        return view('dashboards.inbound.riwayat-mutasi', ['navigation' => $this->navigationFor($request)]);
    }

    private function navigationFor(Request $request): array
    {
        $role = $request->user()?->role?->role_name;

        return data_get(config('dashboard.roles'), $role, [
            'items' => [],
            'footer' => [],
        ]);
    }
}
