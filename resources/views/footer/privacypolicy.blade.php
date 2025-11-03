@extends('layouts.main')

@section('content')
<style>
/* ===== Unified Styling (Matches Returns Policy) ===== */
.policy-container {
  max-width: 1000px;
  margin: 120px auto 100px auto;
  padding: 0 30px;
  color: #222;
  text-align: center;
  margin-top: 10px;
}

/* Title */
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

/* Section Titles */
.policy-container h2 {
  font-size: 18px;
  font-weight: 700;
  margin-top: 40px;
  color: #000;
  text-align: left;
}

/* Paragraphs and Lists */
.policy-container p,
.policy-container ul,
.policy-container ol {
  text-align: justify;
  font-size: 15px;
  font-weight: 500;
  line-height: 1.7;
  color: #444;
}

/* Lists */
.policy-container ul,
.policy-container ol {
  margin-left: 25px;
  margin-top: 10px;
  list-style-type: disc;
}

.policy-container ul li,
.policy-container ol li {
  margin-bottom: 10px;
}

/* Links */
.policy-container a {
  color: #000;
  text-decoration: underline;
  font-weight: 600;
}

/* Note Section */
.policy-container .note {
  margin-top: 25px;
  font-size: 15px;
  font-weight: 500;
  color: #444;
  text-align: justify;
  border-top: 1px solid #ddd;
  padding-top: 15px;
}

/* Fade-in Animation */
.fade-in {
  opacity: 0;
  transform: translateY(25px);
  transition: all 0.8s ease-in-out;
}
.fade-in.visible {
  opacity: 1;
  transform: translateY(0);
}

/* Responsive */
@media (max-width: 768px) {
  .policy-container {
    padding: 0 20px;
  }
  .policy-container h1 {
    font-size: 26px;
  }
  .policy-container h2 {
    font-size: 18px;
  }
  .policy-container p,
  .policy-container ul {
    font-size: 15px;
  }
}
</style>

<div class="policy-container fade-in">
  <h1><strong>Privacy Policy</strong></h1>

  <p><b>SHARKS</b> (together with BAPE Group, “BAPE”, “we”, or “us”) respects the confidentiality of all personal data (“Personal Data”) collected from you and ensures it is kept safe in accordance with the Personal Data (Privacy) Ordinance (Cap.486) of Hong Kong.</p>

  <p>This Website is not intended for children and we do not knowingly collect Personal Data from them. Please read this Privacy Policy carefully to understand how and why we use your Personal Data. This Policy supplements other notices and is not intended to override them.</p>

  <h2><strong>Controller</strong></h2>
  <p><b>SHARKS</b> is the data controller responsible for your Personal Data. References to “BAPE”, “we”, or “us” refer to BAPE Hong Kong Limited in this Privacy Policy.</p>

  <h2><strong>What Personal Data Do We Collect And Why?</strong></h2>
  <p>We collect your Personal Data when you place orders, contact our Customer Service, sign up for marketing, browse our website, or use our services. The data collected includes:</p>
  <ul>
    <li>Personal details such as name, billing, and shipping addresses</li>
    <li>Shopping habits and viewed pages or products</li>
  </ul>
  <p>We use this data to:</p>
  <ul>
    <li>Process orders, payments, and deliveries</li>
    <li>Provide customer support and requested services</li>
    <li>Offer marketing communications and personalized experiences</li>
  </ul>

  <h2><strong>How Long Do We Keep Your Data?</strong></h2>
  <p>We retain your Personal Data only for as long as necessary to fulfill its purpose or as required by law. For example, marketing data is retained until you opt out of communications.</p>

  <h2><strong>Data Security</strong></h2>
  <p>Your Personal Data is stored in secured systems with strict access control. Access is authorized on a need-to-know basis only. Some data processing may be handled by third parties, who are contractually obligated to maintain the same level of protection.</p>

  <h2><strong>Your Rights</strong></h2>
  <p>You have the right to:</p>
  <ul>
    <li>Access and know what data we hold about you</li>
    <li>Request correction or updates to your data</li>
    <li>Withdraw consent for data processing</li>
    <li>Request deletion or data transfer</li>
  </ul>
  <p>To exercise these rights, contact us at <strong>cs@bape.com</strong>.</p>

  <h2><strong>Cookies</strong></h2>
  <p>Cookies are used to improve your browsing experience. They identify your computer and remember your preferences. You can block or delete cookies via your browser settings, but some website features may not function properly without them.</p>

  <h2><strong>Links</strong></h2>
  <p>BAPE’s website may contain links to third-party websites operated under their own privacy policies. We are not responsible for their content or data handling practices.</p>

  <h2><strong>General</strong></h2>
  <ol>
    <li>By using our website, signing up, or registering, you agree to this Privacy Policy.</li>
    <li>This Policy is governed by Hong Kong SAR law.</li>
  </ol>

  <h2><strong>Direct Marketing Statement</strong></h2>
  <p>BAPE may use your Personal Data (such as name, contact, and shopping preferences) to send marketing communications regarding products and promotions. Your data may also be shared with authorized BAPE Group members and marketing partners for the same purpose. We will always seek your consent before doing so.</p>

  <p>You can opt out anytime by contacting <strong>cs@bape.com</strong>.</p>

  <h2><strong>Contact Us</strong></h2>
  <p>If you have any questions about this Privacy Policy, please contact us at <strong>cs@bape.com</strong>.</p>

  <div class="note">
    <strong>Note:</strong><br>
    This Privacy Policy may be updated from time to time to reflect changes in our practices or for other operational, legal, or regulatory reasons.
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const fadeInEl = document.querySelector('.fade-in');
  setTimeout(() => fadeInEl.classList.add('visible'), 300);
});
</script>
@endsection
