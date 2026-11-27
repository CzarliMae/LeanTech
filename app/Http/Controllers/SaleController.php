<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::with(['product', 'customer', 'staff'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%'.$request->string('search').'%';
                $query->whereHas('product', fn ($q) => $q->withTrashed()->where('name', 'like', $search))
                    ->orWhereHas('customer', fn ($q) => $q->withTrashed()->where('full_name', 'like', $search))
                    ->orWhereHas('staff', fn ($q) => $q->withTrashed()->where('full_name', 'like', $search));
            })->latest()->paginate(15)->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        return view('sales.create', [
            'products' => Product::where('stock_quantity', '>', 0)->orderBy('name')->get(),
            'customers' => Customer::orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);

        $sale = DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            if ($data['quantity'] > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock_quantity} unit(s) of {$product->name} are available.",
                ]);
            }

            $total = round((float) $product->price * $data['quantity'], 2);
            $sale = Sale::create([
                'product_id' => $product->id,
                'customer_id' => $data['customer_id'] ?? null,
                'sold_by' => auth()->id(),
                'quantity' => $data['quantity'],
                'unit_price' => $product->price,
                'total_price' => $total,
            ]);
            $product->decrement('stock_quantity', $data['quantity']);

            return $sale;
        });

        return redirect()->route('sales.index')->with('success', "Sale #{$sale->id} recorded successfully.");
    }
}
