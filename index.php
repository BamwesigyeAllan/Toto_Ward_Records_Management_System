<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Toto Ward - Kids’ Health</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500&family=Roboto&display=swap" rel="stylesheet">
<style>
/* Reset and body */
body {
    margin: 0;
    padding: 0;
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #c3f0f2, #f8e1f4);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

/* Ticker container */
.ticker {
    position: absolute;
    top: 20px;
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
    box-sizing: border-box;
}
.ticker span {
    display: inline-block;
    padding-left: 100%;
    animation: ticker 15s linear infinite;
    font-size: 18px;
    color: #1a73e8;
    font-weight: bold;
}
@keyframes ticker {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-100%); }
}

/* Login card */
.form-container {
    width: 380px;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    position: relative;
    animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Header animation */
.form-container h2 {
    text-align: center;
    color: #1a73e8;
    font-family: 'Baloo 2', cursive;
    font-size: 28px;
    margin-bottom: 20px;
    animation: bounce 1s ease infinite alternate;
}
@keyframes bounce {
    0% { transform: translateY(0px); }
    100% { transform: translateY(-10px); }
}

/* Inputs and buttons */
input, select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
    transition: 0.3s;
}
input:focus, select:focus {
    border-color: #1a73e8;
    outline: none;
    box-shadow: 0 0 8px rgba(26, 115, 232, 0.3);
}
button {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    background: #1a73e8;
    color: #fff;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #1558b0;
    transform: translateY(-2px);
}

/* Links */
.links {
    text-align: center;
    margin-top: 15px;
}
.links a {
    text-decoration: none;
    color: #1a73e8;
    font-weight: bold;
    margin: 0 8px;
    transition: 0.3s;
}
.links a:hover {
    color: #1558b0;
    text-decoration: underline;
}

/* Error message */
.error {
    text-align: center;
    color: #d00;
    margin-top: 10px;
}

/* Decorative shapes for kids’ theme */
.shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.3;
    animation: float 6s ease-in-out infinite alternate;
}
.shape1 { width: 80px; height: 80px; background: #ff9a9e; top: 50px; left: 30px; }
.shape2 { width: 120px; height: 120px; background: #fad0c4; bottom: 60px; right: 40px; }
@keyframes float {
    from { transform: translateY(0px); }
    to { transform: translateY(-20px); }
}
</style>
</head>
<body>

<!-- Animated ticker -->
<div class="ticker">
    <span>Welcome to Toto Ward – Caring for Kids 💖 | Safe & Friendly Kids’ Hospital | Expert Pediatric Care | Emergency & Routine Treatment Available</span>
</div>

<!-- Decorative floating shapes -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>

<!-- Login form -->
<div class="form-container">
    <h2>Toto Ward Login</h2>
    <form action="backend/login.php" method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <label><input type="checkbox" name="remember"> Remember me</label><br><br>
        <button type="submit" name="login">Login</button>
    </form>

    <div class="links">
        <a href="forgot.php">Forgot Password?</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>
</div>

</body>
</html>
