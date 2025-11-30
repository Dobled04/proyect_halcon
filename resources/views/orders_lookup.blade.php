@extends('layouts.app')
@section('title','Order Lookup')
@section('content')

@verbatim
<div id="order-lookup-app">
  <div class="card">
    <div class="card-body">
      <h3>Lookup Order</h3>

      <div class="mb-3">
        <label class="form-label">Order number</label>
        <input v-model="order_number" class="form-control" placeholder="123456" />
      </div>

      <div class="mb-3">
        <label class="form-label">Customer number</label>
        <input v-model="customer_number" class="form-control" placeholder="CUST-001" />
      </div>

      <div class="mb-3">
        <button class="btn btn-primary" @click="search" :disabled="loading">Lookup</button>
      </div>

      <div v-if="error" class="alert alert-danger">{{ error }}</div>
      <div v-if="success" class="alert alert-success">{{ success }}</div>

      <div v-if="order" class="mt-3">
        <h5>Order found</h5>
        <ul class="list-group">
          <li class="list-group-item"><strong>Order:</strong> {{ order.order_number }}</li>
          <li class="list-group-item"><strong>Customer:</strong> {{ order.customer_number }}</li>
          <li class="list-group-item"><strong>Status:</strong> {{ order.status }}</li>
          <li class="list-group-item"><strong>Total:</strong> {{ order.total }}</li>
          <li class="list-group-item"><strong>Notes:</strong> {{ order.notes }}</li>
        </ul>
      </div>
    </div>
  </div>
</div>
@endverbatim

@push('scripts')
<!-- Vue 3 from CDN -->
<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script>
const { createApp } = Vue;
createApp({
  data() {
    return {
      order_number: '',
      customer_number: '',
      loading: false,
      order: null,
      error: null,
      success: null,
    }
  },
  methods: {
    async search(){
      this.error = null; this.success = null; this.order = null;

      if(!this.order_number || !this.customer_number){
        this.error = 'Order number and customer number are required.'; return;
      }

      this.loading = true;
      try{
        const res = await fetch('/api/orders/lookup', {
          method: 'POST',
          headers: { 
            'Content-Type': 'application/json', 
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ order_number: this.order_number, customer_number: this.customer_number })
        });

        const body = await res.json();

        if(!res.ok){
          this.error = body.message || 'Order not found.';
        } else {
          this.order = body.data;
          this.success = 'Order retrieved successfully.';
        }
      } catch(err){
        this.error = 'Network error.';
      } finally {
        this.loading = false;
      }
    }
  }
}).mount('#order-lookup-app')
</script>
@endpush
@endsection