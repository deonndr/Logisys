<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\LogsActivity;
use App\Http\Controllers\Concerns\ProvidesDashboardNavigation;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    use LogsActivity, ProvidesDashboardNavigation;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $products = Product::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('sku', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%");
                });
            })
            ->orderBy('product_id')
            ->paginate(10, ['*'], 'product_page')
            ->withQueryString();

        $locations = Location::query()
            ->orderBy('bin_code')
            ->paginate(10, ['*'], 'location_page')
            ->withQueryString();

        return view('dashboards.admin.master', [
            'navigation' => $this->navigationFor($request),
            'products' => $products,
            'locations' => $locations,
            'categories' => Category::orderBy('category_name')->get(),
            'search' => $search,
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createProduct', [
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'category_id' => ['required', 'integer', 'exists:categories,category_id'],
            'product_name' => ['required', 'string', 'max:255'],
            'uom' => ['required', 'string', 'max:50'],
            'safety_stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = Product::create($validated);

        $this->logActivity('Menambah SKU Baru : '.$product->sku.' '.$product->product_name, 'Master Barang & Rak');

        return redirect()
            ->route('admin.master.index')
            ->with('status', 'SKU baru berhasil ditambahkan.');
    }

    public function storeLocation(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createLocation', [
            'bin_code' => ['required', 'string', 'max:255', 'unique:locations,bin_code'],
            'zone' => ['required', 'string', 'max:255'],
            'max_capacity' => ['required', 'integer', 'min:0'],
        ]);

        $location = Location::create($validated);

        $this->logActivity('Menambah Rak Baru : '.$location->bin_code, 'Master Barang & Rak');

        return redirect()
            ->route('admin.master.index')
            ->with('status', 'Rak baru berhasil ditambahkan.');
    }
}
