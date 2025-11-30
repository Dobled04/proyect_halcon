@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h3>Create Order</h3>
    <form action="{{ route('admin.orders.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Order number</label>
        <input name="order_number" class="form-control" value="{{ old('order_number') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Customer number</label>
        <input name="customer_number" class="form-control" value="{{ old('customer_number') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="pending">Pending</option>
          <option value="processing">Processing</option>
          <option value="shipped">Shipped</option>
          <option value="delivered">Delivered</option>
          <option value="cancelled">Cancelled</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Total</label>
        <input name="total" type="number" step="0.01" class="form-control" value="{{ old('total') }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
      </div>
      <button class="btn btn-primary">Create</button>
    </form>
  </div>
</div>
@endsection
