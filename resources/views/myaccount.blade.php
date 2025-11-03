@php use Illuminate\Support\Str; @endphp
@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">

<style>
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');

    body {
        background-color: #f7f7f7;
        font-family: 'Poppins', sans-serif;
        color: #222;
    }

    .account-container {
        max-width: 850px;
        margin: 50px auto;
        background: #fff;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: 0.3s ease;
    }

    .account-container:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    h2, h3 {
        font-weight: 600;
        color: #111;
    }

    label {
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 6px;
        display: block;
    }

    input[type="text"],
    input[type="date"],
    input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 0.95rem;
        margin-bottom: 15px;
        transition: border 0.2s ease;
    }

    input:focus {
        border-color: #000;
        outline: none;
    }

    .profile-section {
        text-align: center;
        margin-bottom: 20px;
        position: relative;
        width: 150px;
        margin: 0 auto;
    }

    .profile-section img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #000;
        transition: transform 0.3s ease, opacity 0.3s ease;
        cursor: pointer;
    }

    .profile-section:hover img {
        transform: scale(1.05);
        opacity: 0.9;
    }

    .profile-section input[type="file"] {
        display: none;
    }

    .upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.3s ease;
        cursor: pointer;
    }

    .profile-section:hover .upload-overlay {
        opacity: 1;
        transform: scale(1.05);
    }

    .upload-overlay i {
        color: #000;
        opacity: 0.9;
    }

    .update-btn {
        background-color: #000;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .update-btn:hover {
        background-color: #333;
    }

    .success-message {
        background: #e8f5e9;
        color: #2e7d32;
        border-left: 4px solid #2e7d32;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 15px;
    }

    th, td {
        border: 1px solid #ddd;
        text-align: left;
        padding: 12px;
        vertical-align: middle;
    }

    th {
        background: #111;
        color: #fff;
        font-weight: 500;
    }

    td {
        background: #fafafa;
        font-size: 14px;
    }

    tr:hover td {
        background: #f0f0f0;
    }

    .product-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-cell img {
        width: 60px;
        height: 60px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #ccc;
    }

    .product-details {
        display: flex;
        flex-direction: column;
    }

    .product-details small {
        color: #555;
        font-size: 13px;
    }

    .empty-orders {
        text-align: center;
        padding: 30px 10px;
        color: #777;
    }

    hr {
        margin: 35px 0;
        border: none;
        border-top: 1px solid #ccc;
    }
    .hidden-row {
    display: none;
    opacity: 0;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

.order-row {
    transition: all 0.3s ease;
}

.toggle-btn {
    margin-top: 15px;
    background: #000;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    display: block;
    margin-left: auto;
    margin-right: auto;
}

.toggle-btn:hover {
    background: #333;
    transform: scale(1.03);
}

</style>

<div class="account-container">
    <h2>My Account</h2>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('myaccount.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
        @csrf
        <div class="profile-section" id="profileWrapper">
            <img id="profilePreview" 
                 src="{{ $user->profile_picture ? asset('storage/'.$user->profile_picture) : asset('images/profile-icon.png') }}" 
                 alt="Profile Picture">
            <div class="upload-overlay">
                <i class="fas fa-camera"></i>
            </div>
            <input type="file" name="profile_picture" id="profileInput" accept="image/*">
        </div>

        <div>
            <label>First Name</label>
            <input type="text" name="first_name" value="{{ $user->first_name }}">

            <label>Last Name</label>
            <input type="text" name="last_name" value="{{ $user->last_name }}">

            <label>Email</label>
            <input type="text" value="{{ $user->email }}" readonly style="background: #eee;">

            <label>Contact Number</label>
            <input type="text" name="contact_number" value="{{ $user->contact_number }}">

            <label>Birthday</label>
            <input type="date" name="birthday" value="{{ $user->birthday }}">

            <label>Home Address</label>
            <input type="text" name="address" value="{{ $user->address }}">

            <button type="submit" class="update-btn">Update Profile</button>
        </div>
    </form>

    <hr>

    <h2>🧾 Order History</h2>

    @if($orders->isEmpty())
    <div class="empty-orders">You have no orders yet.</div>
@else
    <div class="order-history-wrapper">
        <table id="orderTable">
            <thead>
                <tr>
                    <th>Product (Color & Size)</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
           <tbody>
@foreach($orders as $order)
    @foreach($order->orderItems as $item)
        <tr>
            <td class="product-cell">
                <img src="{{ $item->product && $item->product->image
                    ? (Str::startsWith($item->product->image, 'http')
                        ? $item->product->image
                        : asset($item->product->image))
                    : asset('images/default.jpg') }}"
                     alt="{{ $item->product->name ?? 'Unknown Product' }}">
                <div class="product-details">
                    <strong>{{ $item->product->name ?? 'Unknown Product' }}</strong>
                    <small>Color: {{ $item->color ?? 'N/A' }} | Size: {{ $item->size ?? 'N/A' }}</small>
                </div>
            </td>
            <td>₱{{ number_format($item->price, 2) }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
            <td>{{ ucfirst($order->status) }}</td>
        </tr>
    @endforeach
@endforeach
</tbody>

        </table>

        @if($orders->count() > 3)
            <button id="toggleOrdersBtn" class="toggle-btn">Show More</button>
        @endif
    </div>
@endif


<script>
    const profileWrapper = document.getElementById('profileWrapper');
    const fileInput = document.getElementById('profileInput');
    const preview = document.getElementById('profilePreview');

    profileWrapper.addEventListener('click', () => {
        fileInput.click();
    });

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) preview.src = URL.createObjectURL(file);
    });

    const toggleBtn = document.getElementById('toggleOrdersBtn');
if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
        const hiddenRows = document.querySelectorAll('.hidden-row');
        const isHidden = hiddenRows[0].style.display === '' || hiddenRows[0].style.display === 'none';

        hiddenRows.forEach(row => {
            if (isHidden) {
                row.style.display = 'table-row';
                setTimeout(() => {
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, 10);
            } else {
                row.style.opacity = '0';
                row.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    row.style.display = 'none';
                }, 300);
            }
        });

        toggleBtn.textContent = isHidden ? 'Show Less' : 'Show More';
    });
}

</script>
@endsection
