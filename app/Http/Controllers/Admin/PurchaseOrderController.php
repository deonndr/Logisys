<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\LogsActivity;
use App\Http\Controllers\Concerns\ProvidesDashboardNavigation;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    use LogsActivity, ProvidesDashboardNavigation;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $orders = PurchaseOrder::query()
            ->with('supplier')
            ->withSum('details as total_items', 'qty_ordered')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('po_number', 'like', "%{$search}%")
                        ->orWhereHas('supplier', fn ($query) => $query->where('supplier_name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['Pending', 'Received'], true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('po_id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.admin.purchase-orders', [
            'navigation' => $this->navigationFor($request),
            'orders' => $orders,
            'suppliers' => Supplier::orderBy('supplier_name')->get(),
            'products' => Product::orderBy('product_name')->get(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createPurchaseOrder', [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,supplier_id'],
            'order_date' => ['required', 'date'],
            'product_id' => ['required', 'integer', 'exists:products,product_id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $order = PurchaseOrder::create([
                'po_number' => $this->nextNumber(),
                'supplier_id' => $validated['supplier_id'],
                'created_by' => Auth::id(),
                'order_date' => $validated['order_date'],
                'status' => 'Pending',
            ]);

            $order->details()->create([
                'product_id' => $validated['product_id'],
                'qty_ordered' => $validated['qty'],
            ]);

            $this->logActivity('Tambah Purchase Order : '.$order->po_number, 'Purchase Order');

            return $order;
        });

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('status', 'Purchase Order '.$order->po_number.' berhasil disimpan.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validateWithBag('importPurchaseOrders', [
            'file' => ['required', 'file', 'max:2048'],
        ]);

        $file = $request->file('file');

        if (! in_array(Str::lower($file->getClientOriginalExtension()), ['csv', 'txt'], true)) {
            return back()->withErrors([
                'file' => 'Format file harus CSV.',
            ], 'importPurchaseOrders');
        }

        $rows = $this->readCsv($file->getRealPath());
        $created = 0;
        $failed = 0;

        foreach ($rows as $row) {
            $supplierName = trim((string) ($row['supplier'] ?? ''));
            $sku = trim((string) ($row['product_sku'] ?? ''));
            $qty = (int) ($row['qty'] ?? 0);
            $dateRaw = trim((string) ($row['order_date'] ?? ''));
            $number = trim((string) ($row['po_number'] ?? ''));

            $supplier = Supplier::query()->where('supplier_name', $supplierName)->first();
            $product = Product::query()->where('sku', $sku)->first();

            try {
                $orderDate = Carbon::parse($dateRaw !== '' ? $dateRaw : 'now');
            } catch (\Throwable) {
                $failed++;

                continue;
            }

            if ($supplier === null || $product === null || $qty < 1) {
                $failed++;

                continue;
            }

            if ($number !== '' && PurchaseOrder::query()->where('po_number', $number)->exists()) {
                $failed++;

                continue;
            }

            DB::transaction(function () use ($supplier, $product, $qty, $orderDate, $number) {
                $order = PurchaseOrder::create([
                    'po_number' => $number !== '' ? $number : $this->nextNumber(),
                    'supplier_id' => $supplier->supplier_id,
                    'created_by' => Auth::id(),
                    'order_date' => $orderDate->toDateString(),
                    'status' => 'Pending',
                ]);

                $order->details()->create([
                    'product_id' => $product->product_id,
                    'qty_ordered' => $qty,
                ]);

                $this->logActivity('Import Purchase Order : '.$order->po_number, 'Purchase Order');
            });

            $created++;
        }

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('status', $created.' PO berhasil diimport, '.$failed.' baris gagal.');
    }

    private function nextNumber(): string
    {
        $latest = PurchaseOrder::query()
            ->where('po_number', 'like', 'PO-%')
            ->orderByDesc('po_id')
            ->value('po_number');

        $sequence = $latest !== null ? ((int) Str::after($latest, 'PO-')) + 1 : 1;

        return 'PO-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function readCsv(string $path): array
    {
        $rows = [];
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return $rows;
        }

        $header = fgetcsv($handle);

        if ($header === false) {
            fclose($handle);

            return $rows;
        }

        $header = array_map(fn ($column) => Str::lower(trim((string) $column)), $header);

        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $rows[] = array_combine($header, array_pad(array_slice($row, 0, count($header)), count($header), null));
        }

        fclose($handle);

        return $rows;
    }
}
