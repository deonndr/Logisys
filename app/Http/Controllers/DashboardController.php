<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->user()?->role?->role_name;

        if ($role === 'Admin') {
            return view('dashboards.admin', [
                'navigation' => $this->navigationFor($request),
                'summary' => $this->adminSummary(),
                'latestPurchaseOrders' => PurchaseOrder::query()
                    ->with('supplier')
                    ->latest('order_date')
                    ->latest('po_id')
                    ->take(5)
                    ->get(),
                'latestSalesOrders' => SalesOrder::query()
                    ->with('customer')
                    ->latest('order_date')
                    ->latest('so_id')
                    ->take(5)
                    ->get(),
                'activities' => AuditLog::query()
                    ->with('user')
                    ->latest('timestamp')
                    ->latest('log_id')
                    ->take(5)
                    ->get(),
            ]);
        }

        $view = match ($role) {
            'Staff Inbound' => 'dashboards.inbound',
            'Staff Inventory Control' => 'dashboards.inventory',
            'Staff Outbound' => 'dashboards.outbound',
            'Warehouse Manager' => 'dashboards.manager',
            default => null,
        };

        abort_if($view === null, 403);

        return view($view, ['navigation' => $this->navigationFor($request)]);
    }

    private function adminSummary(): array
    {
        $supplierCount = Supplier::count();
        $customerCount = Customer::count();

        return [
            [
                'label' => 'MASTER PRODUK',
                'value' => Product::count().' SKU',
                'caption' => 'Aktif di Katalog',
                'accent' => 'bg-[#0030BF]',
                'caption_class' => 'text-[#0030BF]',
            ],
            [
                'label' => 'SUPPLIER & CUSTOMER',
                'value' => $supplierCount.' / '.$customerCount,
                'caption' => 'Mitra Terdaftar',
                'accent' => 'bg-[#00BF20]',
                'caption_class' => 'text-[#00BF20]',
            ],
            [
                'label' => 'PO MENUNGGU PROSES',
                'value' => PurchaseOrder::where('status', 'Pending')->count().' Order',
                'caption' => 'Status : Pending',
                'accent' => 'bg-[#E69D3A]',
                'caption_class' => 'text-[#E69D3A]',
            ],
            [
                'label' => 'SO MENUNGGU PROSES',
                'value' => SalesOrder::where('status', 'Pending')->count().' Order',
                'caption' => 'Status : Pending',
                'accent' => 'bg-[#2C3A4F]',
                'caption_class' => 'text-[#2C3A4F]',
            ],
        ];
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
