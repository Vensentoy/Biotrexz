@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
.my-orders {
  max-width: 1100px;
  margin: 30px auto;
  background: #fff;
  border-radius: 14px;
  padding: 25px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
.my-orders h2 {
  font-size: 26px;
  font-weight: 700;
  margin-bottom: 20px;
}
.order-card {
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 15px 20px;
  margin-bottom: 15px;
}
.order-card p {
  margin: 4px 0;
  font-size: 14px;
}
.upload-form {
  margin-top: 10px;
}
.upload-form input[type=file] {
  border: 1px solid #ddd;
  padding: 5px;
  border-radius: 6px;
  font-size: 14px;
}
.upload-form button {
  background: black;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 8px;
  margin-top: 6px;
  cursor: pointer;
}
.status-pill {
  padding: 5px 10px;
  border-radius: 6px;
  font-size: 12px;
  text-transform: capitalize;
}
.status-pill.pending { background: #f3c300; color: #fff; }
.status-pill.to-pay { background: #ff6347; color: #fff; }
.status-pill.to-ship { background: #007bff; color: #fff; }
.status-pill.to-receive { background: #17a2b8; color: #fff; }
.status-pill.to-rate { background: #28a745; color: #fff; }
.status-pill.completed { background: #6c757d; color: #fff; }
</style>

<div class="my-orders">
  <h2>My Orders</h2>

  @if(session('success'))
    <div style="background:#d1e7dd;color:#0f5132;padding:10px;border-radius:8px;margin-bottom:15px;">
      {{ session('success') }}
    </div>
  @endif

  @foreach($orders as $order)
    <div class="order-card">
      <p><b>Order #{{ $order->id }}</b></p>
      <p>Total: ₱{{ number_format($order->total, 2) }}</p>
      <p>Payment Method: {{ strtoupper($order->payment_method) }}</p>
      <p>Status: <span class="status-pill {{ str_replace(' ', '-', strtolower($order->status)) }}">{{ ucfirst($order->status) }}</span></p>
      <p>Payment Status: {{ ucfirst($order->payment_status) }}</p>

      @if(in_array($order->payment_method, ['gcash','bank']) && $order->payment_status == 'unpaid')
        <form class="upload-form" action="{{ route('upload.payment', $order->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <label><b>Upload Proof of Payment:</b></label><br>
          <input type="file" name="payment_proof" required><br>
          <button type="submit">Upload</button>
        </form>
      @elseif($order->payment_proof)
        <p><b>Uploaded Proof:</b></p>
        <img src="{{ asset('storage/'.$order->payment_proof) }}" width="150" style="border-radius:8px; border:1px solid #ccc;">
      @endif
    </div>
  @endforeach
</div>
@endsection
