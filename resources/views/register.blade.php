@extends('layouts.main')

@section('content')
<div class="signup-container">
  <div class="signup-box">
    <div class="signup-left">
      <h2>CREATE NEW CUSTOMER ACCOUNT</h2>
      <p>Please fill in the information below to create your account.</p>

      <form id="registerForm" action="{{ route('register') }}" method="POST" novalidate>
        @csrf

        <!-- PERSONAL INFO -->
        <div class="section">
          <h3>Personal Information</h3>
          <div class="name-fields">
            <div class="form-group">
              <label for="first_name">FIRST NAME*</label>
              <input type="text" id="first_name" name="first_name" required>
            </div>
            <div class="form-group">
              <label for="last_name">LAST NAME*</label>
              <input type="text" id="last_name" name="last_name" required>
            </div>
          </div>
        </div>

        <!-- SIGN-IN INFO -->
        <div class="section">
          <h3>Sign-In Information</h3>

          <div class="form-group">
            <label for="email">EMAIL*</label>
            <input type="email" id="email" name="email" required>
            <small id="emailFeedback" class="feedback"></small>
          </div>

          <div class="form-group">
            <label for="password">PASSWORD*</label>
            <input type="password" id="password" name="password" required>
            <div id="passwordBar" class="strength-bar"></div>
            <small id="passwordStrength" class="feedback"></small>
          </div>

          <div class="form-group">
            <label for="password_confirmation">CONFIRM PASSWORD*</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
            <small id="confirmFeedback" class="feedback"></small>
          </div>
        </div>

        <div class="form-group checkbox" id="termsWrapper">
          <input type="checkbox" id="agree" name="agree" required>
          <label for="agree">
            I HEREBY AGREE TO THE <a href="#">PRIVACY POLICY</a> AND 
            <a href="#">TERMS AND CONDITIONS</a> OF THE SITE*
          </label>
          <small id="termsFeedback" class="feedback"></small>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-register">REGISTER</button>
        </div>
      </form>
    </div>

    <div class="divider"></div>

    <div class="signup-right">
      <h2>ALREADY HAVE AN ACCOUNT?</h2>
      <p>If you already have an account, please sign in to access your orders, wishlists, and faster checkout.</p>
      <a href="{{ url('/signin') }}" class="btn-signin">SIGN IN</a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const emailInput = document.getElementById('email');
  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('password_confirmation');
  const agreeCheckbox = document.getElementById('agree');
  const form = document.getElementById('registerForm');

  const emailFeedback = document.getElementById('emailFeedback');
  const passwordStrength = document.getElementById('passwordStrength');
  const passwordBar = document.getElementById('passwordBar');
  const confirmFeedback = document.getElementById('confirmFeedback');
  const termsFeedback = document.getElementById('termsFeedback');
  const termsWrapper = document.getElementById('termsWrapper');

  /* -----------------------------
     EMAIL VALIDATION
  ----------------------------- */
  emailInput.addEventListener('input', () => {
    const val = emailInput.value.trim();
    const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
    if (validEmail) {
      emailFeedback.textContent = 'Valid email format';
      emailFeedback.style.color = 'green';
    } else {
      emailFeedback.textContent = 'Enter a valid email (must include "@" and ".com")';
      emailFeedback.style.color = 'red';
    }
  });

  /* -----------------------------
     PASSWORD STRENGTH CHECK
  ----------------------------- */
  passwordInput.addEventListener('input', () => {
    const val = passwordInput.value;
    const length = val.length;
    const hasUpper = /[A-Z]/.test(val);
    const hasLower = /[a-z]/.test(val);
    const hasNumber = /[0-9]/.test(val);
    const hasSymbol = /[^A-Za-z0-9]/.test(val);

    let strength = 0;
    if (length >= 8) strength++;
    if (length >= 11) strength++;
    if (hasUpper) strength++;
    if (hasLower) strength++;
    if (hasNumber) strength++;
    if (hasSymbol) strength++;

    if (length === 0) {
      passwordStrength.textContent = '';
      passwordBar.style.background = 'transparent';
    } else if (length >= 8 && length < 11) {
      passwordStrength.textContent = 'Good password';
      passwordStrength.style.color = 'orange';
      passwordBar.style.background = 'linear-gradient(to right, orange, orange)';
      passwordBar.style.width = '70%';
    } else if (length >= 11) {
      passwordStrength.textContent = 'Strong password';
      passwordStrength.style.color = 'green';
      passwordBar.style.background = 'linear-gradient(to right, green, green)';
      passwordBar.style.width = '100%';
    } else {
      passwordStrength.textContent = 'Weak password';
      passwordStrength.style.color = 'red';
      passwordBar.style.background = 'linear-gradient(to right, red, red)';
      passwordBar.style.width = '40%';
    }
  });

  /* -----------------------------
     CONFIRM PASSWORD CHECK
  ----------------------------- */
  confirmInput.addEventListener('input', () => {
    if (confirmInput.value === passwordInput.value && confirmInput.value !== '') {
      confirmFeedback.textContent = 'Passwords match';
      confirmFeedback.style.color = 'green';
    } else if (confirmInput.value === '') {
      confirmFeedback.textContent = '';
    } else {
      confirmFeedback.textContent = 'Passwords do not match';
      confirmFeedback.style.color = 'red';
    }
  });

  /* -----------------------------
     TERMS & CONDITIONS CHECK
  ----------------------------- */
  form.addEventListener('submit', (e) => {
    termsFeedback.textContent = '';
    termsWrapper.classList.remove('shake');
    if (!agreeCheckbox.checked) {
      e.preventDefault();
      termsFeedback.textContent = 'You must agree to continue.';
      termsFeedback.style.color = 'red';
      termsWrapper.classList.add('shake');
    }
  });
});
</script>

<style>
.feedback {
  font-size: 13px;
  margin-top: 3px;
  display: block;
}

/* Password strength bar */
.strength-bar {
  width: 0%;
  height: 6px;
  border-radius: 3px;
  margin-top: 5px;
  background: transparent;
  transition: width 0.4s ease, background 0.4s ease;
}

/* Shake animation for T&C box */
@keyframes shake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-4px); }
  50% { transform: translateX(4px); }
  75% { transform: translateX(-4px); }
  100% { transform: translateX(0); }
}
.shake {
  animation: shake 0.3s ease;
}
</style>
<style>
.feedback {
  font-size: 13px;
  margin-top: 3px;
  display: block;
}
</style>
@endsection

<style>
/* ---------------- SIGNUP PAGE STYLE ---------------- */

.signup-container {
  max-width: 1200px;
  margin: 60px auto 10px;
  padding: 40px 60px;
  background: #fff;
}

.signup-box {
  display: flex;
  justify-content: space-between;
  align-items: stretch;
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  background: #fff;
}

/* LEFT AND RIGHT SIDE */
.signup-left, .signup-right {
  flex: 1;
  padding: 40px 50px;
}

.signup-left {
  border-right: 1px solid #ddd;
}

.signup-right {
  background: #f9f9f9;
  flex-direction: column;
  align-items: flex-start;
  text-align: left;
}

/* TITLES */
.signup-left h2, .signup-right h2 {
  font-size: 22px;
  letter-spacing: 1px;
  margin-bottom: 20px;
}

.signup-left p, .signup-right p {
  color: #555;
  font-size: 15px;
  margin-bottom: 5px;
}

/* FORM */
.section {
  margin-bottom: 25px;
}

.name-fields {
  display: flex;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}

.form-group.checkbox {
  flex-direction: row;
  align-items: flex-start;
  gap: 10px;
}

.form-group.checkbox label {
  flex: 1;
  font-weight: normal;
  text-align: justify;
  line-height: 1.4;
}

label {
  display: block;
  font-weight: bold;
  margin-bottom: 5px;
  font-size: 14px;
}

input[type="text"],
input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  font-size: 14px;
  border-radius: 5px;
}

/* BUTTONS */
.btn-register, .btn-signin {
  display: inline-flex;
  justify-content:start ;
  align-items: center;
  background: #000;
  color: #fff;
  border: none;
  padding: 12px 50px;
  font-size: 14px;
  font-weight: bold;
  letter-spacing: 1px;
  cursor: pointer;
  transition: background 0.3s ease;
  text-decoration: none;
  border-radius: 5px;
  margin-top: 20px;
}

.btn-register:hover, .btn-signin:hover {
  background: #333;
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .signup-box {
    flex-direction: column;
  }

  .signup-left {
    border-right: none;
    border-bottom: 1px solid #ddd;
  }

  .signup-right {
    align-items: center;
    text-align: center;
  }
}
</style>
