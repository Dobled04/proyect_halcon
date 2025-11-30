@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h3>Order {{ $order->order_number }}</h3>
    <p><strong>Customer:</strong> {{ $order->customer_number }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Total:</strong> {{ $order->total }}</p>
    <p><strong>Notes:</strong> {{ $order->notes }}</p>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to list</a>
  </div>
</div>
@endsection
