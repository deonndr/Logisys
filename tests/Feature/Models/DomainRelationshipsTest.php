<?php

namespace Tests\Feature\Models;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\PoDetail;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\SoDetail;
use App\Models\StockAdjustment;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_domain_relationships_are_wired_correctly(): void
    {
        $actor = User::factory()->create();
        $approver = User::factory()->create();

        $category = Category::create(['category_name' => 'Elektronik']);
        $product = Product::create([
            'sku' => 'ELK-001',
            'category_id' => $category->category_id,
            'product_name' => 'Monitor LED 24 Inci',
            'uom' => 'unit',
            'safety_stock' => 10,
        ]);
        $supplier = Supplier::create([
            'supplier_name' => 'PT Sinar Elektronik',
            'contact' => '0811-2000-101',
            'address' => 'Jl. Raya Elektronik No. 12, Sidoarjo',
        ]);
        $customer = Customer::create([
            'customer_name' => 'PT Retail Maju',
            'contact' => '0815-6000-505',
            'address' => 'Jl. Perdagangan No. 10, Surabaya',
        ]);
        $location = Location::create([
            'bin_code' => 'A-01-01',
            'zone' => 'A',
            'max_capacity' => 500,
        ]);

        $purchaseOrder = PurchaseOrder::create([
            'po_number' => 'PO-2026-001',
            'supplier_id' => $supplier->supplier_id,
            'created_by' => $actor->user_id,
            'order_date' => '2026-12-10',
            'status' => 'Pending',
        ]);
        $poDetail = PoDetail::create([
            'po_id' => $purchaseOrder->po_id,
            'product_id' => $product->product_id,
            'qty_ordered' => 25,
            'qty_received' => 0,
        ]);

        $salesOrder = SalesOrder::create([
            'so_number' => 'SO-2026-001',
            'customer_id' => $customer->customer_id,
            'created_by' => $actor->user_id,
            'order_date' => '2026-12-10',
            'status' => 'Pending',
        ]);
        $soDetail = SoDetail::create([
            'so_id' => $salesOrder->so_id,
            'product_id' => $product->product_id,
            'qty_ordered' => 5,
            'qty_picked' => 0,
        ]);

        $inventory = Inventory::create([
            'product_id' => $product->product_id,
            'location_id' => $location->location_id,
            'lot_number' => 'LOT-001',
            'expiry_date' => '2027-12-10',
            'qty' => 25,
            'status' => 'Good',
        ]);
        $adjustment = StockAdjustment::create([
            'inventory_id' => $inventory->inventory_id,
            'requested_by' => $actor->user_id,
            'approved_by' => $approver->user_id,
            'qty_diff' => -1,
            'reason' => 'Barang rusak saat pengecekan',
            'status' => 'Pending',
        ]);
        $movement = StockMovement::create([
            'inventory_id' => $inventory->inventory_id,
            'user_id' => $actor->user_id,
            'movement_type' => 'Inbound',
            'qty_change' => 25,
            'reference_no' => 'PO-2026-001',
            'timestamp' => now(),
        ]);
        $auditLog = AuditLog::create([
            'user_id' => $actor->user_id,
            'action' => 'Create',
            'module' => 'Purchase Order',
            'timestamp' => now(),
        ]);

        $this->assertTrue($category->products->contains($product));
        $this->assertTrue($product->category->is($category));

        $this->assertTrue($supplier->purchaseOrders->contains($purchaseOrder));
        $this->assertTrue($purchaseOrder->supplier->is($supplier));
        $this->assertTrue($purchaseOrder->creator->is($actor));
        $this->assertTrue($purchaseOrder->details->contains($poDetail));
        $this->assertTrue($poDetail->purchaseOrder->is($purchaseOrder));
        $this->assertTrue($poDetail->product->is($product));
        $this->assertTrue($product->poDetails->contains($poDetail));
        $this->assertTrue($actor->purchaseOrders->contains($purchaseOrder));

        $this->assertTrue($customer->salesOrders->contains($salesOrder));
        $this->assertTrue($salesOrder->customer->is($customer));
        $this->assertTrue($salesOrder->creator->is($actor));
        $this->assertTrue($salesOrder->details->contains($soDetail));
        $this->assertTrue($soDetail->salesOrder->is($salesOrder));
        $this->assertTrue($soDetail->product->is($product));
        $this->assertTrue($product->soDetails->contains($soDetail));
        $this->assertTrue($actor->salesOrders->contains($salesOrder));

        $this->assertTrue($product->inventories->contains($inventory));
        $this->assertTrue($inventory->product->is($product));
        $this->assertTrue($inventory->location->is($location));
        $this->assertTrue($location->inventories->contains($inventory));

        $this->assertTrue($inventory->stockAdjustments->contains($adjustment));
        $this->assertTrue($adjustment->inventory->is($inventory));
        $this->assertTrue($adjustment->requester->is($actor));
        $this->assertTrue($adjustment->approver->is($approver));
        $this->assertTrue($actor->requestedStockAdjustments->contains($adjustment));
        $this->assertTrue($approver->approvedStockAdjustments->contains($adjustment));

        $this->assertTrue($inventory->stockMovements->contains($movement));
        $this->assertTrue($movement->inventory->is($inventory));
        $this->assertTrue($movement->user->is($actor));
        $this->assertTrue($actor->stockMovements->contains($movement));

        $this->assertTrue($auditLog->user->is($actor));
        $this->assertTrue($actor->auditLogs->contains($auditLog));

        $this->assertSame(10, $product->safety_stock);
        $this->assertSame(25, $inventory->qty);
        $this->assertSame(-1, $adjustment->qty_diff);
        $this->assertSame(25, $movement->qty_change);
        $this->assertTrue($purchaseOrder->order_date->isSameDay('2026-12-10'));
        $this->assertTrue($inventory->expiry_date->isSameDay('2027-12-10'));
    }
}
