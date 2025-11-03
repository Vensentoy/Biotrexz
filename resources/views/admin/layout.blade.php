@extends('layouts.main') {{-- ✅ change this to match your existing main layout file name --}}
{{-- if your file is literally in views as this full HTML, save it as resources/views/layouts/app.blade.php first --}}

@section('content')
<div class="container mt-5" style="padding: 30px 0; color: #000; font-family: 'Poppins', sans-serif;">

    <h2 class="mb-4" style="font-weight: 600;">All Orders</h2>

    {{-- ✅ Success message --}}
    @if(session('success'))
        <div style="background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 6px; padding: 12px 18px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="table-responsive" style="border-radius: 10px; overflow: hidden;">
            <table class="table table-bordered" style="width:100%; border-collapse: collapse; text-align:center;">
                <thead style="background:#000; color:#fff;">
                    <tr>
                        <th style="padding: 12px;">ID</th>
                        <th style="padding: 12px;">User</th>
                        <th style="padding: 12px;">Total</th>
                        <th style="padding: 12px;">Payment Method</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Date</th>
                        <th style="padding: 12px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr style="border-bottom:1px solid #ddd;">
                            <td style="padding: 12px;">{{ $order->id }}</td>
                            <td style="padding: 12px;">{{ $order->user->name ?? 'N/A' }}</td>
                            <td style="padding: 12px;">₱{{ number_format($order->total ?? 0, 2) }}</td>
                            <td style="padding: 12px;">{{ $order->payment_method ?? 'N/A' }}</td>
                            <td style="padding: 12px;">{{ ucfirst($order->payment_status) }}</td>
                            <td style="padding: 12px;">{{ $order->created_at->format('M d, Y') }}</td>
                            <td style="padding: 12px;">
                                @if($order->payment_status === 'pending')
                                    <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                style="background:#000; color:#fff; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;">
                                            Confirm
                                        </button>
                                    </form>
                                @else
                                    <span style="color:green; font-weight:500;">Paid</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No orders found.</p>
    @endif
</div>
@endsection
