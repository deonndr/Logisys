<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Role;
use App\Models\SalesOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::firstOrCreate(['role_name' => 'Admin']);

        return User::factory()->create(['role_id' => $role->role_id]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard/admin/users')->assertRedirect('/login');
    }

    public function test_non_admin_role_is_forbidden(): void
    {
        $role = Role::firstOrCreate(['role_name' => 'Staff Inbound']);
        $user = User::factory()->create(['role_id' => $role->role_id]);

        $this->actingAs($user)->get('/dashboard/admin/users')->assertForbidden();
    }

    public function test_admin_can_view_every_admin_page(): void
    {
        $admin = $this->admin();

        $pages = [
            '/dashboard/admin/users' => 'Manajemen User',
            '/dashboard/admin/master' => 'Master Barang',
            '/dashboard/admin/partners' => 'Master Supplier',
            '/dashboard/admin/purchase-orders' => 'Buat Purchase Order Baru',
            '/dashboard/admin/sales-orders' => 'Buat Sales Order Baru',
        ];

        foreach ($pages as $url => $text) {
            $this->actingAs($admin)->get($url)->assertOk()->assertSee($text);
        }
    }

    public function test_admin_can_create_a_user(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/dashboard/admin/users', [
                'name' => 'Rasya Mahendra',
                'username' => 'rasya.admin',
                'email' => 'rasya@example.test',
                'role_id' => $admin->role_id,
                'password' => 'Password123!',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'username' => 'rasya.admin',
            'status' => 'active',
        ]);
    }

    public function test_admin_can_create_master_data(): void
    {
        $admin = $this->admin();
        $category = Category::create(['category_name' => 'Elektronik']);

        $this->actingAs($admin)->post('/dashboard/admin/products', [
            'sku' => 'ELK-999',
            'category_id' => $category->category_id,
            'product_name' => 'Monitor 32 Inci',
            'uom' => 'unit',
            'safety_stock' => 5,
        ])->assertRedirect(route('admin.master.index'));

        $this->assertDatabaseHas('products', ['sku' => 'ELK-999']);

        $this->actingAs($admin)->post('/dashboard/admin/locations', [
            'bin_code' => 'Z-09-01',
            'zone' => 'Z',
            'max_capacity' => 250,
        ])->assertRedirect(route('admin.master.index'));

        $this->assertDatabaseHas('locations', ['bin_code' => 'Z-09-01']);

        $this->actingAs($admin)->post('/dashboard/admin/suppliers', [
            'supplier_name' => 'PT Demo Supplier',
            'contact' => '0800-0000-000',
            'address' => 'Jl. Demo No. 1',
        ])->assertRedirect(route('admin.partners.index'));

        $this->actingAs($admin)->post('/dashboard/admin/customers', [
            'customer_name' => 'CV Demo Customer',
            'contact' => '0800-0000-001',
            'address' => 'Jl. Demo No. 2',
        ])->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseHas('suppliers', ['supplier_name' => 'PT Demo Supplier']);
        $this->assertDatabaseHas('customers', ['customer_name' => 'CV Demo Customer']);
    }

    public function test_admin_can_create_purchase_and_sales_orders(): void
    {
        $admin = $this->admin();
        $supplier = Supplier::create(['supplier_name' => 'PT Sumber', 'contact' => '0811', 'address' => 'Alamat']);
        $customer = Customer::create(['customer_name' => 'CV Tujuan', 'contact' => '0812', 'address' => 'Alamat']);
        $category = Category::create(['category_name' => 'Umum']);
        $product = Product::create([
            'sku' => 'UM-001',
            'category_id' => $category->category_id,
            'product_name' => 'Barang Umum',
            'uom' => 'pcs',
            'safety_stock' => 1,
        ]);

        $this->actingAs($admin)->post('/dashboard/admin/purchase-orders', [
            'supplier_id' => $supplier->supplier_id,
            'order_date' => '2026-11-22',
            'product_id' => $product->product_id,
            'qty' => 60,
        ])->assertRedirect(route('admin.purchase-orders.index'));

        $this->assertDatabaseCount('purchase_orders', 1);
        $this->assertDatabaseHas('po_details', ['product_id' => $product->product_id, 'qty_ordered' => 60]);

        $this->actingAs($admin)->post('/dashboard/admin/sales-orders', [
            'customer_id' => $customer->customer_id,
            'order_date' => '2026-11-22',
            'product_id' => $product->product_id,
            'qty' => 30,
        ])->assertRedirect(route('admin.sales-orders.index'));

        $this->assertDatabaseCount('sales_orders', 1);
        $this->assertDatabaseHas('so_details', ['product_id' => $product->product_id, 'qty_ordered' => 30]);
    }

    public function test_admin_can_import_purchase_orders_from_csv(): void
    {
        $admin = $this->admin();
        Supplier::create(['supplier_name' => 'PT Import', 'contact' => '0811', 'address' => 'Alamat']);
        $category = Category::create(['category_name' => 'Umum']);
        Product::create([
            'sku' => 'IM-001',
            'category_id' => $category->category_id,
            'product_name' => 'Barang Import',
            'uom' => 'pcs',
            'safety_stock' => 1,
        ]);

        $csv = "supplier,order_date,product_sku,qty\nPT Import,2026-11-22,IM-001,60\n";
        $file = UploadedFile::fake()->createWithContent('po.csv', $csv);

        $this->actingAs($admin)->post('/dashboard/admin/purchase-orders/import', [
            'file' => $file,
        ])->assertRedirect(route('admin.purchase-orders.index'));

        $this->assertDatabaseCount('purchase_orders', 1);
        $this->assertSame(1, PurchaseOrder::query()->count());
        $this->assertSame(0, SalesOrder::query()->count());
    }
}
