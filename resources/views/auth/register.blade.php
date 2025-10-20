<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Elegance Salon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body#elegance-register-page {
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    body#elegance-register-page::before {
      content: '';
      position: fixed;
      inset: 0;
      background: url('{{ asset('images/pawel-czerwinski-ZkzobNDayXo-unsplash (1).jpg') }}') no-repeat center center fixed;
      background-size: cover;
      z-index: -2;
    }

    body#elegance-register-page::after {
      content: '';
      position: fixed;
      inset: 0;
      background: rgba(11, 12, 35, 0.75);
      backdrop-filter: blur(12px);
      z-index: -1;
    }

    .elegance-register-box {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 2.8rem 2.2rem;
      width: 100%;
      max-width: 500px;
      color: #DAD8E9;
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px rgba(169, 91, 149, 0.37);
      z-index: 1;
      text-align: center;
    }

    .elegance-register-box img.logo {
      width: 200px;
      height: auto;
      display: block;
      margin: 0 auto 1rem auto;
    }

    .elegance-tagline {
      font-size: 1rem;
      color: rgb(247, 247, 247);
      margin-bottom: 1.5rem;
    }

    .elegance-label {
      color: #C6BFEE;
      font-size: 0.875rem;
      margin-bottom: 0.25rem;
      display: block;
      text-align: left;
    }

    .elegance-input {
      width: 100%;
      background-color: #13142b;
      border: 1px solid #A95B95;
      color: #DAD8E9;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      margin-top: 0.25rem;
    }

    .elegance-input:focus {
      outline: none;
      border-color: #C6BFEE;
      box-shadow: 0 0 0 2px #A95B95;
    }

    .elegance-btn {
      width: 100%;
      background-color: #A95B95;
      color: white;
      padding: 0.75rem;
      border-radius: 8px;
      margin-top: 1.25rem;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .elegance-btn:hover {
      background-color: #8d457f;
    }

    .elegance-link {
      color: #A95B95;
      font-size: 0.875rem;
      text-align: right;
      display: block;
      margin-top: 1rem;
    }

    .elegance-link:hover {
      color: #C6BFEE;
      text-decoration: underline;
    }

    .error-msg {
      color: #f87171;
      font-size: 0.75rem;
      margin-top: 0.25rem;
    }
  </style>
</head>

<body id="elegance-register-page">
  <div class="elegance-register-box">

    <!-- ✅ Clickable Logo -->
    <a href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Elegance Logo" class="logo">
    </a>
    <p class="elegance-tagline">Join the Elegance experience – beauty meets simplicity</p>

    <form method="POST" action="{{ route('register') }}">
        <form method="POST" action="{{ url('register') }}">

      @csrf

      <!-- Name -->
      <div class="mb-4 text-start">
        <label for="name" class="elegance-label">Full Name</label>
        <input id="name" type="text" name="name" class="elegance-input" value="{{ old('name') }}" required autofocus>
        @error('name')
          <div class="error-msg">{{ $message }}</div>
        @enderror
      </div>

      <!-- Email -->
      <div class="mb-4 text-start">
        <label for="email" class="elegance-label">Email Address</label>
        <input id="email" type="email" name="email" class="elegance-input" value="{{ old('email') }}" required>
        @error('email')
          <div class="error-msg">{{ $message }}</div>
        @enderror
      </div>

      <!-- Password -->
      <div class="mb-4 text-start">
        <label for="password" class="elegance-label">Password</label>
        <input id="password" type="password" name="password" class="elegance-input" required>
        @error('password')
          <div class="error-msg">{{ $message }}</div>
        @enderror
      </div>

      <!-- Confirm Password -->
      <div class="mb-4 text-start">
        <label for="password_confirmation" class="elegance-label">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="elegance-input" required>
        @error('password_confirmation')
          <div class="error-msg">{{ $message }}</div>
        @enderror
      </div>

      <!-- Hidden Role -->
      <input type="hidden" name="role" value="2">

      <!-- Already Registered -->
      <a href="{{ route('login') }}" class="elegance-link">Already have an account?</a>

      <!-- Register Button -->
      <button type="submit" class="elegance-btn">Register</button>
    </form>
  </div>

  @error('email')
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Registration Failed',
        text: '{{ $message }}'
      });
    </script>
  @enderror
</body>
</html>
