@extends('layouts.pos')
@section('title', 'Products')
@section('header-action')<a class="button button-primary" href="{{ route('products.create') }}">+ Add product</a>@endsection
@section('content')
<section class="panel"><div class="panel-heading"><form class="search-form"><input type="search" name="search" value="{{ request('search') }}" placeholder="Search products..."><button class="button">Search</button></form><span>{{ $products->total() }} product(s)</span></div>
<div class="table-wrap"><table><thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Created</th><th></th></tr></thead><tbody>
@forelse($products as $product)<tr><td><div class="entity"><div class="product-thumb">@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="">@else<span>LT</span>@endif</div><strong>{{ $product->name }}</strong></div></td><td>&#8369;{{ number_format($product->price, 2) }}</td><td><span class="badge {{ $product->stock_quantity <= 5 ? 'badge-low' : '' }}">{{ $product->stock_quantity }}</span></td><td>{{ $product->created_at->format('M d, Y') }}</td><td><div class="row-actions"><a href="{{ route('products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Archive this product?')">@csrf @method('DELETE')<button>Archive</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty-state">No products found.</td></tr>@endforelse
</tbody></table></div>{{ $products->links() }}</section>
@endsection
