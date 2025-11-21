<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - HRMS</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/hrms.css') }}">

  <style>
    body {
      background: linear-gradient(135deg, #1e3a8a, #2563eb);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .auth-card {
      width: 380px;
      background: white;
      padding: 35px 30px;
      border-radius: 15px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.15);
      text-align: center;
    }

    .auth-card h2 {
      margin-bottom: 5px;
      font-weight: 600;
      color: #1e3a8a;
    }

    .auth-card p {
      color: #6b7280;
      margin-bottom: 20px;
    }

    .auth-input {
      width: 100%;
      margin-bottom: 15px;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #d1d5db;
      background: #f9fafb;
      font-size: 14px;
    }

    .auth-input:focus {
      border-color: #2563eb;
      outline: none;
      background: #fff;
      box-shadow: 0 0 0 2px rgba(37,99,235,0.15);
    }

    .auth-btn {
      width: 100%;
      padding: 12px;
      background: #2563eb;
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 500;
      cursor: pointer;
      transition: 0.2s;
      margin-top: 5px;
    }

    .auth-btn:hover {
      background: #1d4ed8;
    }

    .auth-links {
      margin-top: 15px;
      font-size: 14px;
    }

    .auth-links a {
      color: #2563eb;
      font-weight: 500;
      text-decoration: none;
    }

    .auth-links a:hover {
      text-decoration: underline;
    }

    .register-btn {
      margin-top: 15px;
      width: 100%;
      padding: 12px;
      background: #10b981;
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 500;
      cursor: pointer;
      transition: 0.2s;
    }

    .register-btn:hover {
      background: #059669;
    }

  </style>
</head>

<body>

  <div class="auth-card">
    <h2>Welcome Back</h2>
    <p>Log in to your HRMS account</p>

    <form action="#" method="POST">

      <input type="email" placeholder="Email Address" class="auth-input">
      <input type="password" placeholder="Password" class="auth-input">

      <button type="submit" class="auth-btn">Login</button>

    </form>

    <div class="auth-links">
      <p><a href="{{ route('forgot') }}">Forgot your password?</a></p>
    </div>

    <button onclick="window.location='{{ route('register') }}'" class="register-btn">
      Create an Account
    </button>

  </div>

</body>
</html>
