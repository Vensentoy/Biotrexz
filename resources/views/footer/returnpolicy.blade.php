@extends('layouts.main')

@section('content')
<style>
    .policy-container {
        max-width: 1000px;
        margin: 120px auto 100px auto;
        padding: 0 30px;
        color: #222;
        text-align: center;
        margin-top: 10px;
    }

    .policy-container h1 {
        font-size: 28px;
        font-weight: 800;
        text-transform: uppercase;
        color: #000;
        letter-spacing: 1px;
        border-bottom: 3px solid #000;
        display: inline-block;
        padding-bottom: 8px;
        margin-bottom: 40px;
    }

    /* Align content left for readability */
    .policy-container p,
    .policy-container ul,
    .policy-container ol {
        text-align: justify;
        font-size: 15px;
        font-weight: 500;
        line-height: 1.7;
        color: #444;
    }

    h2 {
        font-size: 20px;
        font-weight: 700;
        margin-top: 40px;
        color: #000;
         text-align: left; /* ✅ Make h2 left-aligned */
    }

    ul, ol {
        margin-left: 25px;
        margin-top: 10px;
        list-style-type: disc;
    }

    ul li, ol li {
        margin-bottom: 10px;
    }

    a {
        color: #000;
        text-decoration: underline;
        font-weight: 600;
    }

    .note {
        margin-top: 25px;
        font-size: 15px;
        font-weight: 500;
        color: #444;
        text-align: justify;
    }

    @media (max-width: 768px) {
        .policy-container {
            padding: 0 20px;
        }

        .policy-container h1 {
            font-size: 26px;
        }

        h2 {
            font-size: 18px;
        }

        .policy-container p,
        .policy-container ul {
            font-size: 15px;
        }
    }
</style>

<div class="policy-container">
    <h1><strong>Returns Policy</strong></h1>

    <p>If you are unsatisfied with your purchase or change your mind, you can return the item for a full refund within 14 days from receiving your order. Returned items must adhere to our policy below. We reserve the right not to accept returns if the product shows signs of wear or alteration from its original condition.</p>

    <h2><strong>Conditions for Returnable Items</strong></h2>
    <ul>
        <li>Items must be returned in their original, undamaged, and unused condition, with all tags attached and original packaging included.</li>
        <li>Designer bags must include authenticity cards, dust bags, and other packaging.</li>
        <li>Footwear and accessories must be returned with branded boxes and dust bags in a protective outer box.</li>
        <li>Footwear must be tried on indoors without marking the soles or damaging the shoe box.</li>
        <li>BE@RBRICKS and collectible figures are non-refundable.</li>
        <li>Beauty and cosmetic items must be unopened, unused, and with intact seals.</li>
        <li>Hosiery, lingerie, and swimwear must include hygiene seals and unopened packaging.</li>
        <li>Lingerie and swimwear must only be tried on over undergarments.</li>
        <li>Due to hygiene reasons, face masks cannot be returned unless damaged or faulty.</li>
        <li>Jewellery must include all original branded packaging and documents.</li>
    </ul>

    <h2><strong>Delivery Costs for Returns</strong></h2>
    <p><b>1.</b> For quality-related returns, BAPE covers the delivery costs. Notify our Customer Relations Department for instructions:</p>
    <ul>
        <li>You may pay the delivery cost initially and receive an electronic coupon as reimbursement.</li>
        <li>Or, return items via our appointed courier service, and we will handle the cost directly.</li>
    </ul>
    <p>All returns must be made within 14 days of receipt. “Freight on delivery” parcels will not be accepted.</p>

    <p><b>2.</b> Items returned in worn or unsuitable condition may be denied a refund. You may need to cover return shipping if you wish to receive them back.</p>
    <p><b>3.</b> Custom duties and sales taxes are non-refundable.</p>

    <h2><strong>Return Procedures</strong></h2>
    <ul>
        <li>Ship items to the address provided by our Customer Relations Department.</li>
        <li>BAPE will inspect the returned products.</li>
        <li>Refunds are issued only if items meet our policy and conditions.</li>
    </ul>

    <h2><strong>Refunds</strong></h2>
    <ul>
        <li>Refunds are processed within 7 working days via the original payment method (excluding delivery fees).</li>
        <li>Refund time may vary depending on your bank’s processing period.</li>
        <li>No refunds for items lost or damaged in transit.</li>
        <li>BAPE’s decision in disputes is final.</li>
    </ul>

    <h2><strong>Final Sale or Sale Items</strong></h2>
    <p>All items marked “Final Sale” or “Sale” cannot be returned.</p>

    <h2><strong>Faulty Items</strong></h2>
    <p>If you receive an item that is flawed or damaged, please contact Customer Service immediately for assistance.</p>

    <h2><strong>Disclaimer</strong></h2>
    <ul>
        <li>We may employ external or internal quality control to verify damage or defects. BAPE’s decision will be final.</li>
        <li>Refunds are processed under the same payment terms as the original purchase. Discounts, coupons, and delivery costs are non-refundable.</li>
        <li>Returns without product labels or tags will not be accepted. Report missing tags within 24 hours of receipt.</li>
        <li>You are responsible for the item’s condition until we receive it. Use protective packaging and reliable couriers.</li>
        <li>We are not responsible for mistakenly returned items. Return shipping may be required to retrieve them.</li>
        <li>Colors may differ slightly due to monitor or screen settings.</li>
    </ul>

    <div class="note">
        <strong>Note:</strong><br>
        This Returns Policy may be updated periodically to reflect changes in our store’s practices or legal requirements.
    </div>
</div>
@endsection
