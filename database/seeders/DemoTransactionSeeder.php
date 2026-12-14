<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoTransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local') && ! config('logisys.demo_seed')) {
            $this->command?->warn('DemoTransactionSeeder skipped: disabled outside local environment.');

            return;
        }

        $admin = User::query()
            ->whereHas('role', fn ($query) => $query->where('role_name', 'Admin'))
            ->first();

        $suppliers = Supplier::orderBy('supplier_id')->get();
        $customers = Customer::orderBy('customer_id')->get();
        $products = Product::orderBy('product_id')->get();

        if ($admin === null || $suppliers->isEmpty() || $customers->isEmpty() || $products->isEmpty()) {
            $this->command?->warn('DemoTransactionSeeder skipped: admin user or master data missing.');

            return;
        }

        $poStatuses = ['Received', 'Pending', 'Received', 'Pending', 'Pending', 'Received', 'Received', 'Pending'];

        foreach ($poStatuses as $index => $status) {
            $number = 'PO-'.str_pad((string) (931 + $index), 4, '0', STR_PAD_LEFT);

            if (PurchaseOrder::query()->where('po_number', $number)->exists()) {
                continue;
            }

            $orderDate = now()->subDays(8 - $index)->startOfDay();
            $product = $products[$index % $products->count()];

            $order = PurchaseOrder::create([
                'po_number' => $number,
                'supplier_id' => $suppliers[$index % $suppliers->count()]->supplier_id,
                'created_by' => $admin->user_id,
                'order_date' => $orderDate->toDateString(),
                'status' => $status,
            ]);

            $order->details()->create([
                'product_id' => $product->product_id,
                'qty_ordered' => 60,
                'qty_received' => $status === 'Received' ? 60 : 0,
            ]);

            AuditLog::create([
                'user_id' => $admin->user_id,
                'action' => 'Tambah Purchase Order : '.$number,
                'module' => 'Purchase Order',
                'timestamp' => $orderDate->copy()->addHours(9),
            ]);
        }

        $soStatuses = ['Shipped', 'Pending', 'Picked', 'Pending', 'Shipped', 'Pending', 'Picked', 'Pending'];

        foreach ($soStatuses as $index => $status) {
            $number = 'SO-'.str_pad((string) (931 + $index), 4, '0', STR_PAD_LEFT);

            if (SalesOrder::query()->where('so_number', $number)->exists()) {
                continue;
            }

            $orderDate = now()->subDays(8 - $index)->startOfDay();
            $product = $products[($index + 3) % $products->count()];

            $order = SalesOrder::create([
                'so_number' => $number,
                'customer_id' => $customers[$index % $customers->count()]->customer_id,
                'created_by' => $admin->user_id,
                'order_date' => $orderDate->toDateString(),
                'status' => $status,
            ]);

            $order->details()->create([
                'product_id' => $product->product_id,
                'qty_ordered' => 60,
                'qty_picked' => $status === 'Pending' ? 0 : 60,
            ]);

            AuditLog::create([
                'user_id' => $admin->user_id,
                'action' => 'Tambah Sales Order : '.$number,
                'module' => 'Sales Order',
                'timestamp' => $orderDate->copy()->addHours(10),
            ]);
        }
    }
}
