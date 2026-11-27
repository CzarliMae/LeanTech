@extends('layouts.pos')
@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('content')
<section class="form-panel"><form class="pos-form" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">@csrf @if($product->exists)@method('PUT')@endif
<div class="form-grid"><label class="span-2">Product name<input name="name" value="{{ old('name', $product->name) }}" required maxlength="100"></label><label>Price (PHP)<input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" max="99999999.99" step="0.01"></label><label>Stock quantity<input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required min="0"></label><label class="span-2">Product image <small>JPG, PNG, GIF, WEBP; maximum 2 MB</small><input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp"></label></div>
<div class="form-actions"><a class="button" href="{{ route('products.index') }}">Cancel</a><button class="button button-primary">{{ $product->exists ? 'Save changes' : 'Add product' }}</button></div></form></section>
@endsection
