@extends('layouts.pos')
@section('title', 'Customers')
@section('header-action')<a class="button button-primary" href="{{ route('customers.create') }}">+ Add customer</a>@endsection
@section('content')
<section class="panel"><div class="panel-heading"><form class="search-form"><input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email..."><button class="button">Search</button></form><span>{{ $customers->total() }} customer(s)</span></div>
<div class="table-wrap"><table><thead><tr><th>Customer</th><th>Phone</th><th>Sales</th><th>Joined</th><th></th></tr></thead><tbody>
@forelse($customers as $customer)<tr><td><strong>{{ $customer->full_name }}</strong><small>{{ $customer->email }}</small></td><td>{{ $customer->phone ?: '-' }}</td><td>{{ $customer->sales_count }}</td><td>{{ $customer->created_at->format('M d, Y') }}</td><td><div class="row-actions"><a href="{{ route('customers.edit', $customer) }}">Edit</a><form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Archive this customer?')">@csrf @method('DELETE')<button>Archive</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty-state">No customers found.</td></tr>@endforelse</tbody></table></div>{{ $customers->links() }}</section>
@endsection
