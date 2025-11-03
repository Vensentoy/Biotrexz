<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>

  <style>
    /* ===== Reset & Base ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      background: #000;
      overflow: hidden;
    }

    /* ===== Background (3 columns) ===== */
    .background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      z-index: 0;
    }

    .background div {
      background-size: cover;
      background-position: center;
      opacity: 0.75;
      transition: transform 8s ease;
    }

    /* Optional gentle zoom animation for subtle movement */
    .background div:hover {
      transform: scale(1.05);
    }

    .bg1 { background-image: url('{{ asset('images/penklily.jpg') }}'); }
    .bg2 { background-image: url('{{ asset('images/lily.jpg') }}'); }
    .bg3 { background-image: url('{{ asset('images/bluesky.jpg') }}'); }

    /* ===== Glass Effect Login Box ===== */
    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 400px;
      padding: 40px 35px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.4);
      text-align: center;
      animation: fadeIn 1s ease forwards;
    }

    .login-container h2 {
      margin-bottom: 24px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #fff;
    }

    .login-container input {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      outline: none;
      font-size: 15px;
      transition: 0.3s ease;
    }

    .login-container input::placeholder {
      color: rgba(255, 255, 255, 0.8);
    }

    .login-container input:focus {
      background: rgba(255, 255, 255, 0.3);
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      background: #fff;
      color: #000;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .login-container button:hover {
      background: #000;
      color: #fff;
      border: 1px solid #fff;
    }

    .login-container p {
      margin-top: 15px;
      color: #ff4d4d;
      font-size: 14px;
    }

    /* ===== Animation ===== */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ===== Responsive ===== */
    @media (max-width: 600px) {
      .background {
        grid-template-columns: 1fr;
      }
      .login-container {
        margin: 20px;
        padding: 30px;
      }
    }
  </style>
</head>

<body>
  <div class="background">
    <div class="bg1"></div>
    <div class="bg2"></div>
    <div class="bg3"></div>
  </div>

  <div class="login-container">
    <h2>Admin Login</h2>
    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
      </div>
      <div>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit">Login</button>
    </form>

    @if($errors->any())
      <p>{{ $errors->first('email') }}</p>
    @endif
  </div>
</body>
</html>
