@extends('admin.layout')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .orders-container {
        max-width: 1100px;
        margin: 60px auto;
        background: #fff;
        padding: 40px 50px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        margin-top: 10px;
    }

    .orders-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .orders-header h2 {
        font-weight: 700;
        color: #222;
    }

    .orders-header span {
        color: #6c757d;
        font-size: 14px;
    }

    table th {
        background-color: #f1f1f1;
        color: #333;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        padding: 12px 15px;
    }

    table td {
        padding: 14px 15px;
        vertical-align: middle;
        font-size: 14px;
    }

    table tr:hover {
        background-color: #f9f9f9;
    }

    .badge {
        font-size: 13px;
        padding: 6px 10px;
        border-radius: 8px;
    }

    .btn-dark {
        font-size: 13px;
        padding: 6px 12px;
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
    }

    .btn-dark:hover {
        background-color: #333;
        transform: translateY(-1px);
    }

    .status-select {
        font-size: 13px;
        border-radius: 6px;
        padding: 5px 8px;
        border: 1px solid #ccc;
    }

    @media (max-width: 768px) {
        .orders-container {
            padding: 20px;
        }
        table {
            font-size: 13px;
        }
    }
</style>

<div class="orders-container">
    <div class="orders-header">
        <h2>All Orders</h2>
        <span>{{ $orders->count() }} total orders</span>
    </div>

    @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped align-middle text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Payment Method</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr id="order-row-{{ $order->id }}">
                            <td>{{ $order->id }}</td>

                            <td>
                                @if($order->user)
                                    {{ $order->user->first_name }} {{ $order->user->last_name }}
                                @else
                                    <span class="text-muted">Unknown User</span>
                                @endif
                            </td>

                            <td>
                                @if($order->orderItems && $order->orderItems->count() > 0)
                                    @foreach($order->orderItems as $item)
                                        {{ $item->product->name ?? 'Unnamed Product' }}<br>
                                    @endforeach
                                @else
                                    <p class="text-muted mb-0">No items</p>
                                @endif
                            </td>

                            {{-- ✅ STATUS --}}
                            <td>
                                <span class="badge bg-secondary status-badge">
                                    {{ ucfirst($order->status ?? 'Pending') }}
                                </span>
                            </td>

                            {{-- ✅ PAYMENT METHOD --}}
                            <td>
                                @php
                                    $color = match($order->payment_method) {
                                        'COD' => 'bg-dark',
                                        'Gcash' => 'bg-info text-dark',
                                        'Bank' => 'bg-primary',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $color }}">{{ $order->payment_method ?? 'N/A' }}</span>
                            </td>

                            <td>{{ $order->created_at->format('M d, Y') }}</td>

                            {{-- ✅ ACTION --}}
                            <td>
                                <select class="status-select" data-id="{{ $order->id }}">
                                    <option disabled selected>Change status</option>
                                    <option value="pending">Pending</option>
                                    <option value="to pay">To Pay</option>
                                    <option value="to ship">To Ship</option>
                                    <option value="to receive">To Receive</option>
                                    <option value="to rate">To Rate</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted text-center py-4">No orders found.</p>
    @endif
</div>

{{-- ✅ SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', async function() {
            const orderId = this.dataset.id;
            const newStatus = this.value;
            const row = document.querySelector(`#order-row-${orderId}`);

            try {
                const response = await fetch(`/admin/orders/${orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                const data = await response.json();

                if (data.success) {
                    const badge = row.querySelector('.status-badge');
                    badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                    badge.className = 'badge status-badge ' + getBadgeColor(newStatus);
                } else {
                    alert('Failed to update status');
                }
            } catch (error) {
                console.error(error);
                alert('An error occurred.');
            }
        });
    });

    function getBadgeColor(status) {
        switch (status) {
            case 'pending': return 'bg-secondary';
            case 'to pay': return 'bg-warning text-dark';
            case 'to ship': return 'bg-info text-dark';
            case 'to receive': return 'bg-primary';
            case 'to rate': return 'bg-success';
            default: return 'bg-secondary';
        }
    }
});
</script>
@endsection
