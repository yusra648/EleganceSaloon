<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"> 
  <title>Login | Elegance Salon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body#jani-login {
      position: relative;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      font-family: 'Inter', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      background: transparent;
      overflow: hidden;
    }

    body#jani-login::before {
      content: '';
      position: fixed;
      inset: 0;
      background: url('{{ asset('images/pawel-czerwinski-ZkzobNDayXo-unsplash (1).jpg') }}') no-repeat center center fixed;
      background-size: cover;
      z-index: -2;
    }

    body#jani-login::after {
      content: '';
      position: fixed;
      inset: 0;
      background: rgba(11, 12, 35, 0.75);
      backdrop-filter: blur(12px);
      z-index: -1;
    }

    .jani-login-box {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 2.8rem 2.2rem;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 8px 32px rgba(169, 91, 149, 0.35);
      color: #DAD8E9;
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      z-index: 1;
      text-align: center;
    }

    .jani-login-box img.logo {
      width: 200px;
      height: auto;
      display: block;
      margin: 0 auto 1rem auto;
    }

    .jani-tagline {
      font-size: 1rem;
      color: rgb(247, 247, 247);
      margin-bottom: 1.5rem;
    }

    .jani-label {
      color: #C6BFEE;
      font-size: 0.875rem;
      margin-bottom: 0.25rem;
      display: block;
      text-align: left;
    }

    .jani-input {
      width: 100%;
      background-color: #13142b;
      border: 1px solid #A95B95;
      color: #DAD8E9;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      margin-top: 0.25rem;
    }

    .jani-input:focus {
      outline: none;
      border-color: #C6BFEE;
      box-shadow: 0 0 0 2px #A95B95;
    }

    .jani-btn {
      width: 100%;
      background-color: #A95B95;
      color: white;
      padding: 0.75rem;
      border-radius: 8px;
      margin-top: 1.25rem;
      font-weight: 600;
      transition: 0.3s ease;
    }

    .jani-btn:hover {
      background-color: #8d457f;
    }

    .jani-links {
      display: flex;
      justify-content: space-between;
      font-size: 0.875rem;
      margin-top: 1rem;
    }

    .jani-links a {
      color: #A95B95;
      text-decoration: none;
    }

    .jani-links a:hover {
      color: #C6BFEE;
      text-decoration: underline;
    }

    .error-msg {
      color: #f87171;
      font-size: 0.75rem;
      margin-top: 0.25rem;
    }

    /* ✅ Custom Styled Checkbox */
    input[type="checkbox"] {
      appearance: none;
      background-color: #13142b;
      margin: 0;
      font: inherit;
      width: 18px;
      height: 18px;
      border: 2px solid #A95B95;
      border-radius: 4px;
      display: inline-grid;
      place-content: center;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }

    input[type="checkbox"]::before {
      content: "";
      width: 10px;
      height: 10px;
      transform: scale(0);
      transition: 120ms transform ease-in-out;
      background-color: #C6BFEE;
      border-radius: 2px;
    }

    input[type="checkbox"]:checked::before {
      transform: scale(1);
    }

    input[type="checkbox"]:focus {
      outline: none;
      box-shadow: 0 0 0 2px #A95B95;
    }
  </style>
</head>

<body id="jani-login">
  <div class="jani-login-box">

    <!-- ✅ Clickable Logo -->
    <a href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Elegance Logo" class="logo">
    </a>
    <p class="jani-tagline">Join the Elegance experience – beauty meets simplicity</p>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Email -->
      <div class="mb-4 text-start">
        <label for="email" class="jani-label">Email Address</label>
        <input type="email" id="email" name="email" class="jani-input" value="{{ old('email') }}" required>
        @error('email')
          <div class="error-msg">{{ $message }}</div>
        @enderror
      </div>

      <!-- Password -->
      <div class="mb-4 text-start">
        <label for="password" class="jani-label">Password</label>
        <input type="password" id="password" name="password" class="jani-input" required>
        @error('password')
          <div class="error-msg">{{ $message }}</div>
        @enderror
      </div>

      <!-- Remember Me (inline style) -->
      <div class="mb-4 text-start" style="display: flex; align-items: center; gap: 8px;">
        <input type="checkbox" id="remember_me" name="remember">
        <label for="remember_me" class="jani-label" style="margin: 0;">Remember Me</label>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="jani-btn">Sign In</button>

      <!-- Navigation Links -->
      <div class="jani-links mt-4">
        <a href="{{ route('user.flow') }}">Create Account</a>
        <a href="{{ route('password.request') }}">Forgot Password?</a>
      </div>
    </form>
  </div>

  @error('email')
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: '{{ $message }}'
      });
    </script>
  @enderror
</body>
</html>
