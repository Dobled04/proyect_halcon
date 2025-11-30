@extends('layouts.app')
@section('title','Orders - Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Orders</h2>
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">Create Order</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->order_number }}</td>
                    <td>{{ $o->customer_number }}</td>
                    <td>{{ ucfirst($o->status) }}</td>
                    <td>{{ $o->total }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('admin.orders.edit', $o) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.orders.destroy', $o) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete order?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}
    </div>
</div>
@endsection
