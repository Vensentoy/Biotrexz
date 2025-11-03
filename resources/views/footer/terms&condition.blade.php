@extends('layouts.main')

@section('content')
<style>
    .terms-container {
        max-width: 1000px;
        margin: 120px auto 100px auto;
        padding: 0 30px;
        color: #222;
        text-align: center;
         margin-top: 10px;
    }

    .terms-container h1 {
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

    /* Align only content to left, not the title */
    .terms-content {
        text-align: left;
    }

    .terms-content h2 {
        font-size: 20px;
        font-weight: 700;
        margin-top: 40px;
        color: #000;
    }

    .terms-content p {
        font-size: 15px;
        line-height: 1.7;
        color: #444;
        margin-top: 10px;
        text-align: justify;
        font-weight: 500;
    }

    .terms-content ul {
        margin-left: 25px;
        margin-top: 10px;
        font-size: 13px;
        color: #444;
        line-height: 1.7;
        font-weight: 500;
    }

    .terms-content strong {
        color: #000;
    }

    /* Scroll to top button */
    .back-to-top {
        position: fixed;
        bottom: 35px;
        right: 35px;
        background-color: #000;
        color: #fff;
        border: none;
        padding: 10px 16px;
        border-radius: 50%;
        font-size: 15px;
        cursor: pointer;
        display: none;
        transition: opacity 0.3s ease;
    }

    .back-to-top:hover {
        opacity: 0.8;
    }

    @media (max-width: 768px) {
        .terms-container {
            padding: 0 20px;
        }
        .terms-container h1 {
            font-size: 28px;
        }
        .terms-content h2 {
            font-size: 18px;
        }
        .terms-content p, 
        .terms-content ul {
            font-size: 15px;
        }
    }
</style>

<div class="terms-container">
    <h1>Terms & Conditions</h1>

    <div class="terms-content">
        <p>Thank you for visiting our website <strong>https://sharks.com/</strong> (“Website”). This Website is owned and operated by <strong>SHARKS Hong Kong Limited</strong>, registered at 31/F, Tower A, Southmark, 11 Yip Hing Street, Wong Chuk Hang, Hong Kong (“BAPE”, “we”, “us” or “our”). “You”, “Your”, “Customer” or “User” shall mean any person or entity accessing, browsing, using, registering, or placing an order on the Website.</p>

        <p>By using our Website, you confirm that you have read, understood, and agreed to these Terms and Conditions in their entirety and are bound by the Agreement with immediate effect.</p>

        <h2>Modifications to the Service and Prices</h2>
        <p>Prices for our products are subject to change without notice. The prices applicable to your order will be those current at the time your order is accepted.</p>
        <p>We reserve the right at any time to modify or discontinue our services (or any part or content thereof) without prior notice.</p>
        <p>If we discover an error in the price of any product you have ordered, we may cancel the order and issue a full refund.</p>

        <h2>Products or Services</h2>
        <p>Certain products or services may be available exclusively online through the Website. These may have limited quantities and are subject to return or exchange according to our Return Policy.</p>
        <p>We make every effort to display the colours and images of our products accurately, but we cannot guarantee your monitor’s display of any colour will be exact.</p>

        <h2>Accuracy of Billing and Account Information</h2>
        <p>We reserve the right to refuse any order you place with us. We may limit or cancel quantities purchased per person, household, or order.</p>
        <p>You agree to provide current, complete, and accurate purchase and account information for all purchases made at our store.</p>

        <h2>Intellectual Property Rights</h2>
        <p>All intellectual property rights, including trademarks, copyrights, and designs featured on this Website, remain the property of BAPE and/or their respective owners. Unauthorized use or reproduction may result in civil or criminal liabilities.</p>

        <h2>Content</h2>
        <p>Content includes any text, graphics, logos, images, or audiovisual materials on this Website. We make no warranties of any kind. Use of this Website is at your own risk.</p>

        <h2>No Commercial Use</h2>
        <p>You shall not use this Website for any commercial purpose. Unauthorized copying, reproduction, dissemination, or publication of the Content is strictly prohibited.</p>

        <h2>Link to Other Websites</h2>
        <p>This Website may contain links to external sites that may be of interest to users. We disclaim all liability related to your use of these external sites.</p>

        <h2>Personal Information</h2>
        <p>Your submission of personal information through the store is governed by our 
            <a href="{{ route('footer.privacypolicy') }}" style="color:#000; text-decoration: underline;">Privacy Policy</a>.
        </p>

        <h2>Force Majeure</h2>
        <p>In case of Force Majeure, SHARKS’ obligations will be suspended. The contract between you and BAPE can be partially or fully terminated by either party.</p>

        <h2>Governing Laws</h2>
        <p>All Terms and Conditions shall be governed by the laws of Hong Kong SAR. By accessing this Website, you agree to the same. In case of inconsistency between this English version and any non-English version, this English version shall prevail.</p>
    </div>
</div>

<button class="back-to-top" id="backToTop">↑</button>

<script>
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        backToTop.style.display = window.scrollY > 300 ? 'block' : 'none';
    });
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
@endsection
