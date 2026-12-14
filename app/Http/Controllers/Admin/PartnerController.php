<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\LogsActivity;
use App\Http\Controllers\Concerns\ProvidesDashboardNavigation;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    use LogsActivity, ProvidesDashboardNavigation;

    public function index(Request $request): View
    {
        $supplierSearch = trim((string) $request->query('supplier_q'));
        $customerSearch = trim((string) $request->query('customer_q'));

        $suppliers = Supplier::query()
            ->when($supplierSearch !== '', fn ($query) => $query->where('supplier_name', 'like', "%{$supplierSearch}%"))
            ->orderBy('supplier_id')
            ->paginate(10, ['*'], 'supplier_page')
            ->withQueryString();

        $customers = Customer::query()
            ->when($customerSearch !== '', fn ($query) => $query->where('customer_name', 'like', "%{$customerSearch}%"))
            ->orderBy('customer_id')
            ->paginate(10, ['*'], 'customer_page')
            ->withQueryString();

        return view('dashboards.admin.partners', [
            'navigation' => $this->navigationFor($request),
            'suppliers' => $suppliers,
            'customers' => $customers,
            'supplierSearch' => $supplierSearch,
            'customerSearch' => $customerSearch,
        ]);
    }

    public function storeSupplier(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createSupplier', [
            'supplier_name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $supplier = Supplier::create($validated);

        $this->logActivity('Menambah Supplier Baru : '.$supplier->supplier_name, 'Master Supplier & Customer');

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Supplier baru berhasil ditambahkan.');
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createCustomer', [
            'customer_name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $customer = Customer::create($validated);

        $this->logActivity('Menambah Customer Baru : '.$customer->customer_name, 'Master Supplier & Customer');

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Customer baru berhasil ditambahkan.');
    }
}
