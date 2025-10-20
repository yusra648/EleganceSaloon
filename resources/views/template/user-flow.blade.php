<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Select User Type | Elegance Salon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body#user-flow {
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

    body#user-flow::before {
      content: '';
      position: fixed;
      inset: 0;
      background: url('{{ asset('images/pawel-czerwinski-ZkzobNDayXo-unsplash (1).jpg') }}') no-repeat center center fixed;
      background-size: cover;
      z-index: -2;
    }

    body#user-flow::after {
      content: '';
      position: fixed;
      inset: 0;
      background: rgba(11, 12, 35, 0.75);
      backdrop-filter: blur(12px);
      z-index: -1;
    }

    .elegance-userflow-box {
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

    .elegance-userflow-box img.logo {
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

    .elegance-btn-select {
      width: 100%;
      background-color: #A95B95;
      color: white;
      padding: 0.75rem;
      border-radius: 8px;
      margin-top: 1rem;
      font-weight: 600;
      transition: 0.3s ease;
      font-size: 1rem;
    }

    .elegance-btn-select:hover {
      background-color: #8d457f;
    }
  </style>
</head>

<body id="user-flow">
  <div class="elegance-userflow-box">
    <!-- Logo + Tagline -->
    <a href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Elegance Logo" class="logo">
    </a>
    <p class="elegance-tagline">Choose Your Role to Continue</p>

    <!-- ✅ Updated: Role Buttons -->
    <a href="{{ route('register') }}?role=1">
      <button class="elegance-btn-select">I'm an Admin</button>
    </a>

    <a href="{{ route('register') }}?role=3">
      <button class="elegance-btn-select">I'm a Staff Member</button>
    </a>

    <a href="{{ route('register') }}?role=2">
      <button class="elegance-btn-select">I'm a Client</button>
    </a>

    <!-- Back to login -->
    <a href="{{ route('login') }}">
      <button class="elegance-btn-select" style="background-color: #13142b; border: 1px solid #A95B95; margin-top: 2rem;">
        Back to Login
      </button>
    </a>
  </div>
</body>
</html>
