@extends('layouts.pos')
@section('title', 'Record sale')
@section('content')
<div class="sale-layout"><section class="form-panel"><form class="pos-form" method="POST" action="{{ route('sales.store') }}">@csrf
<label>Product<select name="product_id" id="sale-product" required><option value="">Select a product</option>@foreach($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock_quantity }}" @selected(old('product_id') == $product->id)>{{ $product->name }} - {{ $product->stock_quantity }} in stock</option>@endforeach</select></label>
<label>Customer <small>Optional; leave blank for walk-in</small><select name="customer_id"><option value="">Walk-in customer</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->full_name }}</option>@endforeach</select></label>
<label>Quantity<input id="sale-quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required></label>
<div class="form-actions"><a class="button" href="{{ route('dashboard') }}">Cancel</a><button class="button button-primary" {{ $products->isEmpty() ? 'disabled' : '' }}>Complete sale</button></div></form></section>
<aside class="receipt-preview"><p class="pos-kicker">TRANSACTION PREVIEW</p><h2>Sale summary</h2><dl><div><dt>Unit price</dt><dd id="preview-price">&#8369;0.00</dd></div><div><dt>Available stock</dt><dd id="preview-stock">-</dd></div><div class="receipt-total"><dt>Total</dt><dd id="preview-total">&#8369;0.00</dd></div></dl><p>The price is read from the database and stock is checked again when the sale is submitted.</p></aside></div>
@if($products->isEmpty())<div class="alert alert-error">No products are currently in stock. Update inventory before recording a sale.</div>@endif
@endsection
