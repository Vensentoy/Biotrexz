@extends('layouts.main')

@section('content')

<style>

    
.contact-container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 10px 15px rgba(0,0,0,0.10 );
    font-family: 'Segoe UI', Arial, sans-serif;
    margin-top: 20px;
    margin-bottom: 100px;
}

.contact-container h2 {
    text-align: center;
    margin-bottom: 10px;
    color: #222;
}

.contact-container p.subtitle {
    text-align: center;
    color: #555;
    font-size: 14px;
    margin-bottom: 25px;
}

.contact-container label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
    color: #333;
}

.contact-container input,
.contact-container select,
.contact-container textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    margin-bottom: 20px;
    box-sizing: border-box;
}

.contact-container textarea {
    resize: vertical;
}

.contact-container button {
    width: 100%;
    background: #000000ff;
    color: #fff;
    border: none;
    padding: 12px;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s ease;
}

.contact-container button:hover {
    background: #000000ff;
}

#errorMessage {
    color: red;
    margin-top: 10px;
    display: none;
    text-align: center;
}

.success-message {
    color: green;
    text-align: center;
    margin-top: 15px;
}
</style>

<div class="contact-container">
    <h2>Contact Us</h2>
    <p class="subtitle">We’ll get back to you within 48 hours.</p>

    <form id="contactForm" action="{{ route('footer.contact.send') }}" method="POST">
        @csrf

        <label for="enquiry">TYPE OF ENQUIRY*</label>
        <select id="enquiry" name="enquiry" required>
            <option value="">--What's your concern?--</option>
            <option>Order Issue</option>
            <option>Return / Exchange</option>
            <option>Product Inquiry</option>
            <option>Payment Problem</option>
            <option>Other</option>
        </select>

        <label for="name">NAME*</label>
        <input type="text" id="name" name="name" placeholder="Jilliane Gwapo" required>

        <label for="email">EMAIL (SHARKS ACCOUNT LOGIN)*</label>
        <input type="email" id="email" name="email" placeholder="jgwapo@example.com" required>

        <label for="order">ORDER NUMBER</label>
        <input type="text" id="order" name="order" placeholder="Enter order number">

        <label for="comment">COMMENT*</label>
        <textarea id="comment" name="comment" rows="4" placeholder="Enter the details of your enquiry." required></textarea>

        <button type="submit">SUBMIT</button>

        <p id="errorMessage"></p>

        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif
    </form>
</div>

<script>
document.getElementById('contactForm').addEventListener('submit', function(event) {
    const enquiry = document.getElementById('enquiry').value.trim();
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const comment = document.getElementById('comment').value.trim();
    const errorMessage = document.getElementById('errorMessage');
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    // Reset error display
    errorMessage.style.display = 'none';
    errorMessage.textContent = '';

    if (!enquiry || !name || !email || !comment) {
        event.preventDefault();
        errorMessage.style.display = 'block';
        errorMessage.textContent = '⚠️ Please fill in all required fields.';
        return false;
    }

    if (!email.match(emailPattern)) {
        event.preventDefault();
        errorMessage.style.display = 'block';
        errorMessage.textContent = '⚠️ Please enter a valid email address.';
        return false;
    }

    alert('✅ Your message is being sent!');
    return true;
});
</script>

@endsection
