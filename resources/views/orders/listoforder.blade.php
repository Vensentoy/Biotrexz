@php use Illuminate\Support\Str; @endphp
@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">

<style>
/* ---- Container ---- */
.order-container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 20px;
}
.order-header {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #eee;
}

/* ---- Order Item ---- */
.order-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    transition: opacity 0.4s ease, background 0.3s ease;
    position: relative;
}
.order-item.cancelled {
    opacity: 0.6;
    background: #f9f9f9;
    animation: cancelledHighlight 1s ease;
}
.order-item img {
    width: 110px;
    height: 110px;
    border-radius: 10px;
    object-fit: cover;
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}
.order-info {
    flex: 1;
}
.order-info h4 {
    font-size: 18px;
    margin-bottom: 8px;
    font-weight: bold;
    color: #222;
}
.order-info p {
    margin: 3px 0;
    color: #555;
    font-size: 14px;
}

/* ---- Right-Side Actions ---- */
.order-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: center;
    text-align: right;
    min-width: 130px;
}
.status-label {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: bold;
    font-size: 13px;
    text-transform: capitalize;
    margin-bottom: 8px;
}
.status-pending { background: #fff2cc; color: #b37400; }
.status-cancelled { background: #f2f2f2; color: #888; }
.status-completed { background: #d4edda; color: #155724; }

.cancel-btn {
    background: #ff4d4f;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
    transition: background 0.25s ease, transform 0.2s ease;
}
.cancel-btn:hover {
    background: #d9363e;
    transform: scale(1.05);
}

/* ---- Empty Orders ---- */
.empty-orders {
    text-align: center;
    padding: 60px 20px;
    font-size: 18px;
    color: #888;
}

/* ---- Toast ---- */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #111;
    color: #fff;
    padding: 14px 20px;
    border-radius: 10px;
    font-size: 0.95rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateY(-15px);
    transition: opacity 0.4s ease, transform 0.4s ease;
    z-index: 9999;
}
.toast.show {
    opacity: 1;
    transform: translateY(0);
}

/* ---- Confirm Modal ---- */
.confirm-modal {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
}
.confirm-modal.show { display: flex; }
.confirm-box {
    background: #1e1e1e;
    color: #f1f1f1;
    border-radius: 14px;
    padding: 25px 30px;
    text-align: center;
    width: 340px;
    box-shadow: 0 4px 25px rgba(0,0,0,0.35);
    animation: popIn 0.25s ease;
}
.confirm-box h3 { margin-bottom: 8px; font-size: 22px; }
.confirm-box p { color: #ccc; margin-bottom: 20px; font-size: 15px; }
.confirm-actions {
    display: flex;
    justify-content: space-around;
}
.btn-cancel, .btn-confirm {
    border: none;
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 14px;
}
.btn-cancel { background: #444; color: #fff; }
.btn-cancel:hover { background: #555; }
.btn-confirm { background: #ff4d4f; color: #fff; }
.btn-confirm:hover { background: #d9363e; transform: scale(1.05); }

@keyframes popIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
@keyframes cancelledHighlight {
    from { background-color: #ffecec; }
    to { background-color: #f9f9f9; }
}
</style>

<div class="order-container">
    <div class="order-header">My Orders</div> 

    @if($orders->isEmpty())
        <div class="empty-orders">You have no orders yet.</div>
    @else
        @foreach($orders as $order)
            @php $status = strtolower($order->status ?? 'pending'); @endphp

            <div class="order-group" id="order-{{ $order->id }}">
                <h3 style="margin-bottom:10px;">Order #{{ $order->id }}</h3>

                @foreach($order->orderItems as $item)
                    <div class="order-item {{ $status === 'cancelled' ? 'cancelled' : '' }}">
                        <img src="{{ 
                            $item->image
                                ? (Str::startsWith($item->image, 'http') 
                                    ? $item->image 
                                    : asset($item->image))
                                : ($item->product && $item->product->image
                                    ? asset($item->product->image)
                                    : asset('images/default.jpg'))
                        }}" 
                        alt="{{ $item->product_name ?? 'Product Image' }}">

                        <div class="order-info">
<h4>{{ $item->product_name ?? ($item->product->name ?? 'Unknown Product') }}</h4>
                            <p><strong>Color:</strong> {{ $item->color ?? 'N/A' }}</p>
                            <p><strong>Size:</strong> {{ $item->size ?? 'N/A' }}</p>
                            <p><strong>Quantity:</strong> {{ $item->quantity }}</p>
                            <p><strong>Price:</strong> ₱{{ number_format($item->price, 2) }}</p>
                        </div>

                        <div class="order-actions">
                            <span class="status-label status-{{ $status }}">{{ ucfirst($status) }}</span>
                            @if($status === 'pending')
                                <button class="cancel-btn" onclick="confirmCancel({{ $order->id }})">
                                    Cancel Order
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div style="padding: 10px 20px;">
                    <p><strong>Shipping:</strong> ₱{{ number_format($order->shipping_fee, 2) }}</p>
<p><strong>Total:</strong> ₱{{ number_format($order->total, 2) }}</p>
                    <p style="color: gray;">Ordered on {{ $order->created_at->format('F d, Y h:i A') }}</p>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Confirm Modal -->
<div id="confirmModal" class="confirm-modal">
    <div class="confirm-box">
        <h3>Cancel Order?</h3>
        <p>Are you sure you want to cancel this order?</p>
        <div class="confirm-actions">
            <button class="btn-cancel" onclick="hideConfirm()">No</button>
            <button class="btn-confirm" id="confirmYesBtn">Yes, Cancel</button>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="toast">Order cancelled successfully.</div>

<script>
let pendingOrderId = null;
function confirmCancel(orderId){pendingOrderId=orderId;document.getElementById('confirmModal').classList.add('show');}
function hideConfirm(){document.getElementById('confirmModal').classList.remove('show');}
function showToast(message){const t=document.getElementById('toast');t.textContent=message;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2500);}
document.getElementById('confirmYesBtn').addEventListener('click',()=>{
    if(!pendingOrderId)return;
    fetch(`/orders/${pendingOrderId}/cancel`,{
        method:'DELETE',
        headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json','Content-Type':'application/json'},
        credentials:'same-origin'
    })
    .then(async res=>{
        const type=res.headers.get('content-type')||'';let data=null;
        if(type.includes('application/json'))data=await res.json();else{const text=await res.text();throw new Error('Invalid response:'+text);}
        hideConfirm();
        if(data.success){
            const item=document.getElementById(`order-${pendingOrderId}`);
            if(item){
                item.classList.add('cancelled');
                item.querySelectorAll('.status-label').forEach(l=>{l.className='status-label status-cancelled';l.textContent='Cancelled';});
                const btn=item.querySelector('.cancel-btn');if(btn)btn.remove();
            }
            showToast(data.message||'Order cancelled successfully.');
            pendingOrderId=null;return;
        }
        showToast(data.message||'Failed to cancel order.');pendingOrderId=null;
    })
    .catch(err=>{console.error('Cancel error:',err);hideConfirm();showToast('Something went wrong.');pendingOrderId=null;});
});
</script>
@endsection
