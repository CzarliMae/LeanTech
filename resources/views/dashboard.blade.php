@extends('layouts.pos')
@section('title', 'Overview')
@section('header-action')<a class="button button-primary" href="{{ route('sales.create') }}">+ Record sale</a>@endsection
@section('content')
<section class="stat-grid">
    <article class="stat-card featured"><span>Total revenue</span><strong>&#8369;{{ number_format($stats['revenue'], 2) }}</strong><small>Across {{ number_format($stats['sales']) }} sale(s)</small></article>
    <article class="stat-card"><span>Products</span><strong>{{ number_format($stats['products']) }}</strong><small>{{ $stats['lowStock'] }} low-stock item(s)</small></article>
    <article class="stat-card"><span>Customers</span><strong>{{ number_format($stats['customers']) }}</strong><small>Registered profiles</small></article>
    <article class="stat-card"><span>Staff</span><strong>{{ number_format($stats['staff']) }}</strong><small>Active accounts</small></article>
</section>
<div class="dashboard-grid">
    <section class="panel"><div class="panel-heading"><div><p class="pos-kicker">LATEST ACTIVITY</p><h2>Recent sales</h2></div><a href="{{ route('sales.index') }}">View all</a></div>
        <div class="table-wrap"><table><thead><tr><th>Product</th><th>Customer</th><th>Qty</th><th>Total</th></tr></thead><tbody>
        @forelse($recentSales as $sale)<tr><td><strong>{{ $sale->product->name }}</strong><small>{{ $sale->created_at->format('M d, g:i A') }}</small></td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->quantity }}</td><td>&#8369;{{ number_format($sale->total_price, 2) }}</td></tr>
        @empty<tr><td colspan="4" class="empty-state">No sales yet. Record the first transaction.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="panel"><div class="panel-heading"><div><p class="pos-kicker">ATTENTION</p><h2>Low stock</h2></div></div>
        <div class="stock-list">@forelse($lowStockProducts as $product)<a href="{{ route('products.edit', $product) }}"><span>{{ $product->name }}</span><strong class="{{ $product->stock_quantity === 0 ? 'danger-text' : '' }}">{{ $product->stock_quantity }} left</strong></a>@empty<p class="empty-state">Inventory levels look healthy.</p>@endforelse</div>
    </section>
</div>
@endsection
