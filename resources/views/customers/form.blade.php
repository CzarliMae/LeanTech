@extends('layouts.pos')
@section('title', $customer->exists ? 'Edit customer' : 'Add customer')
@section('content')
<section class="form-panel"><form class="pos-form" method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}">@csrf @if($customer->exists)@method('PUT')@endif
<div class="form-grid"><label class="span-2">Full name<input name="full_name" value="{{ old('full_name', $customer->full_name) }}" required maxlength="100"></label><label>Email<input type="email" name="email" value="{{ old('email', $customer->email) }}" required maxlength="100"></label><label>Phone <small>Optional</small><input name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="20"></label></div>
<div class="form-actions"><a class="button" href="{{ route('customers.index') }}">Cancel</a><button class="button button-primary">{{ $customer->exists ? 'Save changes' : 'Add customer' }}</button></div></form></section>
@endsection
