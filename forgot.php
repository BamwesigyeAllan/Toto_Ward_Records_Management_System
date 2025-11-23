<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password - Toto Ward</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* 🌈 Background and Layout */
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #2196F3, #21CBF3);
      overflow: hidden;
    }

    /* ✨ Animated background bubbles */
    .bubbles {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      top: 0;
      left: 0;
      z-index: 0;
    }

    .bubble {
      position: absolute;
      bottom: -150px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      animation: rise 20s infinite ease-in;
    }

    @keyframes rise {
      0% { transform: translateY(0) scale(1); opacity: 1; }
      100% { transform: translateY(-1000px) scale(1.5); opacity: 0; }
    }

    /* 💎 Form container */
    .form-container {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 40px 30px;
      width: 360px;
      text-align: center;
      color: #fff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-container h2 {
      margin-bottom: 20px;
      font-size: 1.6em;
      letter-spacing: 0.5px;
    }

    .form-container input[type="email"] {
      width: 85%;
      padding: 12px;
      margin: 15px 0;
      border: none;
      border-radius: 8px;
      font-size: 1em;
      outline: none;
      transition: 0.3s;
    }

    .form-container input[type="email"]:focus {
      box-shadow: 0 0 8px rgba(255,255,255,0.6);
    }

    .form-container button {
      width: 90%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #0d47a1;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      font-size: 1em;
      transition: 0.3s;
    }

    .form-container button:hover {
      background: #1565c0;
      transform: scale(1.05);
    }

    .form-container p {
      margin-top: 20px;
      font-size: 0.9em;
    }

    .form-container a {
      color: #fff;
      text-decoration: underline;
      transition: 0.3s;
    }

    .form-container a:hover {
      color: #e0f7fa;
    }
  </style>
</head>
<body>

  <!-- ✨ Floating background bubbles -->
  <div class="bubbles">
    <div class="bubble" style="width:40px; height:40px; left:10%; animation-delay:0s;"></div>
    <div class="bubble" style="width:25px; height:25px; left:30%; animation-delay:2s;"></div>
    <div class="bubble" style="width:50px; height:50px; left:60%; animation-delay:4s;"></div>
    <div class="bubble" style="width:35px; height:35px; left:80%; animation-delay:1s;"></div>
    <div class="bubble" style="width:20px; height:20px; left:90%; animation-delay:3s;"></div>
  </div>

  <div class="form-container">
    <h2>Forgot Your Password?</h2>
    <p>Enter your registered email, and we’ll send a reset link to recover your account.</p>
    <form action="backend/forgot_password.php" method="POST">
      <input type="email" name="email" placeholder="Enter your email address" required>
      <button type="submit" name="reset">Send Reset Link</button>
    </form>
    <p><a href="index.php">← Back to Login</a></p>
  </div>

</body>
</html>
