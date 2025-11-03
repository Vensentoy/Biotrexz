@extends('layouts.main')

@section('content')
<style>
    .cookies-container {
        max-width: 960px;
        margin: 100px auto;
        padding: 0 30px;
        margin-top: 5px;
    }

    h1 {
        font-size: 28px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
    }

    .cookies-container h1::after {
        content: "";
        display: block;
        width: 100px;
        height: 3px;
        background-color: #000;
        margin: 10px auto 0;
    }

    h2 {
        font-size: 18px;
        font-weight: bold;
        margin-top: 40px;
        margin-bottom: 15px;
    }

    p, ol li, ul li {
        margin-bottom: 11px;
        font-size: 15px;
        font-weight: 500;
        line-height: 1.6;
    }

    ol, ul {
        margin-left: 18px;
        padding-left: 0;
    }

    a {
        color: #000;
        text-decoration: underline;
        font-weight: bold;
    }

    .scroll-top {
        display: none;
        position: fixed;
        bottom: 40px;
        right: 30px;
        background: #000;
        color: #fff;
        padding: 10px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: opacity 0.3s ease;
    }

    .scroll-top:hover {
        opacity: 0.8;
    }
</style>

<div class="cookies-container">
    <h1><strong>Cookies Policy</strong></h1>

    <p>Thank you for visiting our Website. This Cookies Policy explains the information that we collect, how we use it, and the safety measures we adopt to protect it. This Policy forms part of our Terms and Conditions, and all users of this Website shall be bound by it.</p>

    <h2><strong>What is a Cookie?</strong></h2>
    <p>A cookie is a small file of letters and numbers that we store on your browser or device if you agree. Cookies help us improve your user experience, remember your preferences, and enhance our website functionality. You can disable cookies anytime through your browser settings.</p>

    <h2><strong>What Information Do We Collect? How Do We Use It?</strong></h2>
    <ol>
        <li>We use cookies and similar tracking technologies to authenticate visitors, store preferences, improve services, and prevent fraud. Information such as IP addresses, browser type, and device identifiers may also be collected for analytics and security purposes.</li>
    </ol>

    <p><strong>We use the following cookies:</strong></p>
    <ul>
        <li><strong>Strictly Necessary Cookies:</strong> Enable essential website functions like login and shopping cart operations.</li>
        <li><strong>Analytical/Performance Cookies:</strong> Track visitor statistics and site performance to enhance usability.</li>
        <li><strong>Functionality Cookies:</strong> Remember user settings such as region, language, and preferences.</li>
        <li><strong>Targeting Cookies:</strong> Help deliver relevant ads and measure campaign effectiveness.</li>
    </ul>

    <p><strong>The Cookies we use serve the following purposes:</strong></p>
    <ul>
        <li>Operate and store products added to your shopping cart.</li>
        <li>Allow secure access without repeated logins.</li>
        <li>Record user activity within sessions.</li>
        <li>Analyze and improve website design and ads.</li>
        <li>Measure advertisement performance and minimize errors.</li>
        <li>Remember your settings and prior service interactions.</li>
        <li>Enable targeted promotions and personalized content.</li>
    </ul>

    <p>These Cookies may be accessed by <strong>our company</strong> and trusted partners such as analytics or advertising providers.</p>

    <h2><strong>What Happens If Cookies Are Disabled?</strong></h2>
    <p>Disabling cookies may prevent our website from functioning properly and could limit your personalized experience.</p>

    <p><strong>Ways to change browser settings:</strong></p>
    <ul>
        <li>Google Chrome</li>
        <li>Mozilla Firefox</li>
        <li>Safari</li>
        <li>Microsoft Edge</li>
    </ul>

    <p>You can block cookies in your browser settings, but doing so may limit access to some parts of the website.</p>

    <h2><strong>Storage of Personal Information</strong></h2>
    <p>Unless required by law, cookie-related data is stored only for as long as necessary to fulfill its intended purpose.</p>

    <h2><strong>Changes to This Policy</strong></h2>
    <p>We may update this Cookies Policy periodically. Updates will be posted on this page, and continued use of our services indicates your agreement to the revised terms.</p>

    <p><strong>Note:</strong><br>
        • You can review your browser documentation for steps on how to manage or delete cookies.<br>
        • Some third-party cookies may require you to manage preferences directly with those providers.
    </p>
</div>

<!-- Scroll-to-top button -->
<div class="scroll-top" id="scrollTopBtn">↑ Top</div>

<script>
    const scrollBtn = document.getElementById("scrollTopBtn");
    window.addEventListener("scroll", () => {
        scrollBtn.style.display = window.scrollY > 200 ? "block" : "none";
    });
    scrollBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
</script>
@endsection
