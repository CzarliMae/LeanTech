@extends('layouts.pos')
@section('title', 'Sales history')
@section('header-action')<a class="button button-primary" href="{{ route('sales.create') }}">+ Record sale</a>@endsection
@section('content')
<section class="panel"><div class="panel-heading"><form class="search-form"><input type="search" name="search" value="{{ request('search') }}" placeholder="Product, customer, or staff..."><button class="button">Search</button></form><span>{{ $sales->total() }} transaction(s)</span></div>
<div class="table-wrap"><table><thead><tr><th>Sale</th><th>Product</th><th>Customer</th><th>Staff</th><th>Qty</th><th>Total</th><th>Date</th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td><span class="badge">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span></td><td><strong>{{ $sale->product->name }}</strong><small>&#8369;{{ number_format($sale->unit_price, 2) }} each</small></td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->staff->full_name }}</td><td>{{ $sale->quantity }}</td><td><strong>&#8369;{{ number_format($sale->total_price, 2) }}</strong></td><td>{{ $sale->created_at->format('M d, Y') }}<small>{{ $sale->created_at->format('g:i A') }}</small></td></tr>
@empty<tr><td colspan="7" class="empty-state">No sales recorded yet.</td></tr>@endforelse</tbody></table></div>{{ $sales->links() }}</section>
@endsection
