@extends('layouts.main')

@section('content')
<style>
    .shipping-container {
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
    .shipping-container h1::after { content: ""; display: block; width: 100px; height: 3px; background-color: #000000ff; margin: 10px auto 0; }


    h2 {
        font-size: 18px;
        font-weight: bold;
        margin-top: 40px;
        margin-bottom: 15px;
    }

    p, ol li {
        margin-bottom: 11px;
        font-size: 15px;
        font-weight: 500;
    }

    ol {
        margin-left: 18px;
        padding-left: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
        margin-top: 25px;
        border: none;
    }

    table th, table td {
        padding: 10px;
        text-align: center;
        font-weight: bold;
        border: none; /* removes all table borders */
    }

    .note {
        margin-top: 20px;
        font-size: 15px;
        font-weight: 500;
    }

    a {
        color: #000;
        text-decoration: underline;
        font-weight: bold;
    }
</style>

<div class="shipping-container">
    <h1><strong>Shipping</strong></h1>

    <h2><strong>We currently only ship to the following countries/regions:</strong></h2>
    <p>
        <b>Japan, USA, Germany, Switzerland, Philippines, Italy, Russia, Colombia, Denmark, Estonia, Finland, Hong Kong, Hungary, India, Indonesia, Kazakhstan, Kuwait, Latvia, Lithuania, Macau, Malaysia, Malta, Mexico, New Zealand, Norway, Oman, Qatar, Romania, Saudi Arabia, Singapore, Slovenia, South Africa, South Korea, Sweden, Taiwan, Thailand, Turkey, United Arab Emirates, Vietnam</b>
    </p>

    <p>
        <b>Please note that our shipment may not be available to any remote and/or outlying areas within the above listed countries/regions.</b>
        We have the absolute discretion and right to vary, adjust, amend and update the above list from time to time without any prior notice given to you.
    </p>

    <h2><strong>Shipping</strong></h2>
    <ol>
        <li>
            Sharks currently operates with <b>JNT Express, LBC Express and SPX Express</b> as our courier service providers for delivery services.
            <b>JNT Express / LBC Express</b> delivery area covers most of the districts in China, Hong Kong SAR and Macao SAR.
            For more info:
            <a href="http://www.jtexpress.ph" target="_blank">JNT Express</a>,
            <a href="https://www.lbcexpress.com" target="_blank">LBC Express</a>,
            <a href="https://spx.ph/en" target="_blank">SPX Express</a>.
            We reserve the right to change our courier providers.
        </li>
        <li>
            If no one is available to receive the products at your delivery address, or if products don't fit in your letterbox, you will need to rearrange delivery or collect the goods from the courier. Associated costs are your responsibility.
        </li>
        <li>
            If delivery fails and you don't re-arrange or collect the goods, we may charge storage fees and eventually cancel the contract. 
            A refund (minus return delivery and other fees) will be issued in that case.
        </li>
        <li>
            We do not ship to freight forwarding addresses or PO Boxes. Residential or business addresses only.
        </li>
        <li>
            We work closely with our courier service providers to reduce the risk of delays, but we are not responsible for customs clearance delays.
        </li>
    </ol>

    <h2><strong>Shipping Costs (DDP - Delivery Duty Paid)</strong></h2>
    <p>All relevant import taxes and customs duties are included in the final purchase price at checkout.</p>

    <table>
        <thead>
            <tr>
                <th>Country / Region</th>
                <th>Currency</th>
                <th>Shipping Cost</th>
                <th>Courier</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Hong Kong</td><td>HKD</td><td>30</td><td>SF / JD</td></tr>
            <tr><td>Macau</td><td>MOP</td><td>30</td><td>SF / JD</td></tr>
            <tr><td>Australia</td><td>AUD</td><td>35</td><td>FedEx</td></tr>
            <tr><td>Indonesia</td><td>IDR</td><td>350,000</td><td>FedEx</td></tr>
            <tr><td>Malaysia</td><td>MYR</td><td>100</td><td>FedEx</td></tr>
            <tr><td>Mexico</td><td>MXN</td><td>400</td><td>FedEx</td></tr>
            <tr><td>New Zealand</td><td>NZD</td><td>45</td><td>FedEx</td></tr>
            <tr><td>Philippines</td><td>PHP</td><td>1,500</td><td>FedEx</td></tr>
            <tr><td>Qatar</td><td>QAR</td><td>80</td><td>FedEx</td></tr>
            <tr><td>Saudi Arabia</td><td>SAR</td><td>80</td><td>FedEx</td></tr>
            <tr><td>Singapore</td><td>SGD</td><td>30</td><td>FedEx</td></tr>
            <tr><td>South Africa</td><td>ZAR</td><td>450</td><td>FedEx</td></tr>
            <tr><td>South Korea</td><td>KRW</td><td>30,000</td><td>FedEx</td></tr>
            <tr><td>Taiwan</td><td>TWD</td><td>650</td><td>FedEx</td></tr>
            <tr><td>United Arab Emirates</td><td>AED</td><td>80</td><td>FedEx</td></tr>
            <tr><td>Oman</td><td>USD</td><td>30</td><td>FedEx</td></tr>
            <tr><td>Bahrain, Kuwait, Thailand, Vietnam, India</td><td>USD</td><td>20</td><td>FedEx</td></tr>
            <tr><td>Chile, Colombia</td><td>USD</td><td>25</td><td>FedEx</td></tr>
            <tr><td>Kazakhstan</td><td>USD</td><td>40</td><td>FedEx</td></tr>
            <tr><td>Argentina, Brazil</td><td>USD</td><td>40</td><td>FedEx</td></tr>
            <tr><td>Europe (Various)</td><td>EUR</td><td>20</td><td>FedEx</td></tr>
        </tbody>
    </table>

    <h2><strong>Lead Time</strong></h2>
    <ol>
        <li>
            We offer standard delivery. Orders are delivered as soon as reasonably possible — typically <strong>4–6 days</strong> after dispatch. All orders are delivered within <strong>30 days</strong> of acceptance, unless otherwise stated.
        </li>
        <li>
            If your order is placed after <strong>14:00 on a Saturday</strong>, or anytime on a <strong>Sunday</strong> or a <strong>public holiday</strong>, we will only process it during regular business hours on the next business day in <strong>Hong Kong SAR</strong>.
        </li>
        <li>
            If delays occur due to events beyond our control, we will promptly notify you and try to minimize the impact. While we are not liable for such delays, if the delay causes substantial inconvenience, you may cancel the order and receive a refund for any undelivered products.
        </li>
    </ol>

    <div class="note">
        <strong>Note:</strong><br>
        • The delivery time mentioned above is only for reference purposes. Actual delivery time depends on the courier companies.<br>
        • In case of public holidays or festive seasons, delivery time will be posted on courier websites.<br>
        • Delivery to remote areas or during bad weather may take longer.<br>
    </div>
</div>
@endsection
