@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h3>Edit Order #{{ $order->id }}</h3>
    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="mb-3">
        <label class="form-label">Order number</label>
        <input name="order_number" class="form-control" value="{{ old('order_number', $order->order_number) }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Customer number</label>
        <input name="customer_number" class="form-control" value="{{ old('customer_number', $order->customer_number) }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
            <option value="{{ $s }}" @if($order->status === $s) selected @endif>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Total</label>
        <input name="total" type="number" step="0.01" class="form-control" value="{{ old('total', $order->total) }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control">{{ old('notes', $order->notes) }}</textarea>
      </div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
@endsection
