@extends('layouts.main')

@section('content')

<style>
.faq-container {
  max-width: 960px;
  margin: 100px auto;
  padding: 0 30px;
  margin-top: 10px;
}

/* Title */
.faq-container h1 {
  text-align: center;
  font-size: 28px;
  font-weight: bold;
  color: #000;
  margin-bottom: 30px;
  margin-top: 10px;
}

.faq-container h1::after {
  content: "";
  display: block;
  width: 100px;
  height: 3px;
  background-color: #000;
  margin: 10px auto 0;
}

/* FAQ items */
.faq-item {
  margin-bottom: 25px;
  padding-bottom: 10px;
  border-bottom: 1px solid #e0e0e0;
}

/* Question button */
.faq-question {
  background: none;
  border: none;
  outline: none;
  width: 100%;
  text-align: left;
  font-size: 17px;
  font-weight: 700;
  color: #111;
  cursor: pointer;
  padding: 10px 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: color 0.3s ease;
}

.faq-question:hover {
  color: #555;
}

/* Answer text */
.faq-answer {
  display: none;
  margin-top: 8px;
  padding-left: 2px;
  font-size: 15px;
  line-height: 1.7;
  color: #444;
  font-weight: 500;
}

.faq-answer ul {
  margin-left: 20px;
  list-style-type: disc;
}

.faq-answer li {
  margin-bottom: 5px;
}

.icon {
  font-size: 18px;
  transition: transform 0.3s ease;
}

.icon.rotate {
  transform: rotate(45deg);
}

/* Scroll to top button (matching your other policy pages) */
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

/* Mobile */
@media (max-width: 600px) {
  .faq-container {
    padding: 0 20px;
  }
  .faq-question {
    font-size: 16px;
  }
}
</style>

<div class="faq-container">
  <h1>Frequently Asked Questions</h1>

  <div class="faq-item">
    <button class="faq-question">
      How do I make a purchase?
      <span class="icon">+</span>
    </button>
    <div class="faq-answer">
      <p><strong>Making a purchase with Sharks is simple:</strong></p>
      <ul>
        <li>Browse SHOP, COLLECTIONS, or LOOKBOOK.</li>
        <li>Choose your size and click ‘ADD TO SHOPPING BAG’.</li>
        <li>Review items via the ‘SHOPPING BAG’ link.</li>
        <li>Edit your basket or remove items as needed.</li>
        <li>Click ‘PROCEED TO PURCHASE’ to complete your order.</li>
      </ul>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question">
      Do I need to set up an account to place an order?
      <span class="icon">+</span>
    </button>
    <div class="faq-answer">
      <p><strong>Yes. Registering allows you to:</strong></p>
      <ul>
        <li>Track current and past orders</li>
        <li>Request returns or exchanges</li>
        <li>Save addresses and payment info</li>
        <li>Manage preferences and order history</li>
      </ul>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question">
      I've forgotten my password. What should I do?
      <span class="icon">+</span>
    </button>
    <div class="faq-answer">
      <p>If you forget your password, click on <strong>“Forgot Password”</strong> on the Sign-In page and follow the instructions.  
      For security reasons, passwords cannot be sent via email.</p>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question">
      Which size should I choose?
      <span class="icon">+</span>
    </button>
    <div class="faq-answer">
      <p>Use the<strong>"Sizing Chart"</strong>  on the product page. Sizes may vary, so check the given measurements or for personalized advice.</p>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-question">
      How do I know if an item is in stock?
      <span class="icon">+</span>
    </button>
    <div class="faq-answer">
      <p>Items are in stock unless marked <strong>“Sold Out.”</strong> Items in your bag are not reserved until checkout.  
      If out of stock, add it to your Wish List to be notified when it’s available again.</p>
    </div>
  </div>
</div>

<!-- Scroll-to-top button -->
<div class="scroll-top" id="scrollTopBtn">↑ Top</div>

<script>
// Accordion functionality
document.querySelectorAll('.faq-question').forEach(button => {
  button.addEventListener('click', () => {
    const answer = button.parentElement.querySelector('.faq-answer');
    const icon = button.querySelector('.icon');
    const isOpen = answer.style.display === 'block';

    // Close all
    document.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
    document.querySelectorAll('.icon').forEach(i => i.classList.remove('rotate'));

    // Open selected
    if (!isOpen) {
      answer.style.display = 'block';
      icon.classList.add('rotate');
    }
  });
});

// Scroll-to-top
const scrollBtn = document.getElementById("scrollTopBtn");
window.addEventListener("scroll", () => {
  scrollBtn.style.display = window.scrollY > 200 ? "block" : "none";
});
scrollBtn.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
</script>

@endsection
