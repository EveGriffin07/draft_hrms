<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - HRMS</title>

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
      width: 420px;
      background: white;
      padding: 35px 30px;
      border-radius: 15px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.15);
      text-align: center;
    }

    .auth-title {
      font-weight: 600;
      color: #1e3a8a;
      margin-bottom: 10px;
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
      background: #fff;
      outline: none;
      box-shadow: 0 0 0 2px rgba(37,99,235,0.15);
    }

    .auth-btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #2563eb;
      color: white;
      font-weight: 500;
      cursor: pointer;
      transition: 0.2s;
      margin-top: 10px;
    }

    .auth-btn:hover {
      background: #1d4ed8;
    }

    .auth-link {
      margin-top: 15px;
      font-size: 14px;
    }

    .auth-link a {
      color: #2563eb;
      font-weight: 500;
      text-decoration: none;
    }

    .auth-link a:hover {
      text-decoration: underline;
    }
  </style>

</head>

<body>

  <div class="auth-card">

    <h2 class="auth-title">Create Account</h2>
    <p>Fill in the details to register</p>

    <form action="#" method="POST">

      <input type="text" placeholder="Full Name" class="auth-input">
      <input type="email" placeholder="Email Address" class="auth-input">
      <input type="password" placeholder="Password" class="auth-input">
      <input type="password" placeholder="Confirm Password" class="auth-input">

      <button type="submit" class="auth-btn">Register</button>

    </form>

    <div class="auth-link">
      Already have an account?
      <a href="{{ route('login') }}">Login here</a>
    </div>

  </div>

</body>
</html>
