@extends('layouts.main')

@section('content')
<style>
    /* ======== GENERAL PAGE STYLES ======== */
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
        max-width: 900px;
        margin: 60px auto;
        background: #e7e7e7ff;
        padding: 40px 50px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        margin-top: 10px;
    }

    .dashboard-title {
        text-align: center;
        font-weight: 700;
        color: #222;
        margin-bottom: 40px;
    }

    .overview-card {
        background: linear-gradient(135deg, #404041ff, #000000ff);
        color: #fff;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }

    .overview-card h4 {
        font-weight: 600;
        margin-bottom: 15px;
    }

    .overview-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .overview-list li {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .overview-list strong {
        font-weight: 600;
    }

    .btn-primary {
        background: #ffffffff;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        transition: all 0.2s ease;
        align-items: center;
        justify-content: center;
        display:flex;
    }
a{color:black}
    .btn-primary:hover {
        background: #6e6e6eff;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 25px;
        }
        .overview-card {
            padding: 20px;
        }
    }
</style>

<div class="dashboard-container">
    <h1 class="dashboard-title">Admin Dashboard</h1>

    {{-- Dashboard Summary --}}
    <div class="overview-card">
        <h4>Order Overview</h4>
        <p class="mb-3">
            <strong>Total Orders:</strong> {{ $totalOrders }}
        </p>

        <ul class="overview-list">
            <li><span><strong>Pending:</strong></span> <span>{{ $pending }}</span></li>
            <li><span><strong>To Pay:</strong></span> <span>{{ $toPay }}</span></li>
            <li><span><strong>To Ship:</strong></span> <span>{{ $toShip }}</span></li>
            <li><span><strong>To Receive:</strong></span> <span>{{ $toReceive }}</span></li>
        </ul>

        <div class="text-center mt-4">
            <a href="{{ route('admin.orders') }}" class="btn btn-primary">
                View All Orders
            </a>
        </div>
    </div>
</div>
@endsection
