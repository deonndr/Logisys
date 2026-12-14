<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\LogsActivity;
use App\Http\Controllers\Concerns\ProvidesDashboardNavigation;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    use LogsActivity, ProvidesDashboardNavigation;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $orders = SalesOrder::query()
            ->with('customer')
            ->withSum('details as total_items', 'qty_ordered')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('so_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($query) => $query->where('customer_name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['Pending', 'Picked', 'Shipped'], true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('so_id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.admin.sales-orders', [
            'navigation' => $this->navigationFor($request),
            'orders' => $orders,
            'customers' => Customer::orderBy('customer_name')->get(),
            'products' => Product::orderBy('product_name')->get(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createSalesOrder', [
            'customer_id' => ['required', 'integer', 'exists:customers,customer_id'],
            'order_date' => ['required', 'date'],
            'product_id' => ['required', 'integer', 'exists:products,product_id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $order = SalesOrder::create([
                'so_number' => $this->nextNumber(),
                'customer_id' => $validated['customer_id'],
                'created_by' => Auth::id(),
                'order_date' => $validated['order_date'],
                'status' => 'Pending',
            ]);

            $order->details()->create([
                'product_id' => $validated['product_id'],
                'qty_ordered' => $validated['qty'],
            ]);

            $this->logActivity('Tambah Sales Order : '.$order->so_number, 'Sales Order');

            return $order;
        });

        return redirect()
            ->route('admin.sales-orders.index')
            ->with('status', 'Sales Order '.$order->so_number.' berhasil disimpan.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validateWithBag('importSalesOrders', [
            'file' => ['required', 'file', 'max:2048'],
        ]);

        $file = $request->file('file');

        if (! in_array(Str::lower($file->getClientOriginalExtension()), ['csv', 'txt'], true)) {
            return back()->withErrors([
                'file' => 'Format file harus CSV.',
            ], 'importSalesOrders');
        }

        $rows = $this->readCsv($file->getRealPath());
        $created = 0;
        $failed = 0;

        foreach ($rows as $row) {
            $customerName = trim((string) ($row['customer'] ?? ''));
            $sku = trim((string) ($row['product_sku'] ?? ''));
            $qty = (int) ($row['qty'] ?? 0);
            $dateRaw = trim((string) ($row['order_date'] ?? ''));
            $number = trim((string) ($row['so_number'] ?? ''));

            $customer = Customer::query()->where('customer_name', $customerName)->first();
            $product = Product::query()->where('sku', $sku)->first();

            try {
                $orderDate = Carbon::parse($dateRaw !== '' ? $dateRaw : 'now');
            } catch (\Throwable) {
                $failed++;

                continue;
            }

            if ($customer === null || $product === null || $qty < 1) {
                $failed++;

                continue;
            }

            if ($number !== '' && SalesOrder::query()->where('so_number', $number)->exists()) {
                $failed++;

                continue;
            }

            DB::transaction(function () use ($customer, $product, $qty, $orderDate, $number) {
                $order = SalesOrder::create([
                    'so_number' => $number !== '' ? $number : $this->nextNumber(),
                    'customer_id' => $customer->customer_id,
                    'created_by' => Auth::id(),
                    'order_date' => $orderDate->toDateString(),
                    'status' => 'Pending',
                ]);

                $order->details()->create([
                    'product_id' => $product->product_id,
                    'qty_ordered' => $qty,
                ]);

                $this->logActivity('Import Sales Order : '.$order->so_number, 'Sales Order');
            });

            $created++;
        }

        return redirect()
            ->route('admin.sales-orders.index')
            ->with('status', $created.' SO berhasil diimport, '.$failed.' baris gagal.');
    }

    private function nextNumber(): string
    {
        $latest = SalesOrder::query()
            ->where('so_number', 'like', 'SO-%')
            ->orderByDesc('so_id')
            ->value('so_number');

        $sequence = $latest !== null ? ((int) Str::after($latest, 'SO-')) + 1 : 1;

        return 'SO-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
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
