<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login & Register</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      width: 300px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #007BFF;
      border: none;
      border-radius: 5px;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
    .switch {
      text-align: center;
      margin-top: 10px;
    }
    .switch a {
      color: #007BFF;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container" id="login-box">
    <h2>Login</h2>
    <form>
      <input type="text" placeholder="Username or Email" required>
      <input type="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <div class="switch">
      <p>Don’t have an account? <a href="#" onclick="toggleForm()">Register</a></p>
    </div>
  </div>

  <div class="container" id="register-box" style="display:none;">
    <h2>Register</h2>
    <form action="core/function.php" method="POST">
      <input name="username" type="text" placeholder="Username" required>
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <input name="repassword" type="password" placeholder="Re-enter Password" required>
      <button type="submit" name="register"   >Register</button>
    </form>
    <div class="switch">
      <p>Already have an account? <a href="#" onclick="toggleForm()">Login</a></p>
    </div>
  </div>

  <script>
    function toggleForm() {
      let loginBox = document.getElementById("login-box");
      let registerBox = document.getElementById("register-box");
      if (loginBox.style.display === "none") {
        loginBox.style.display = "block";
        registerBox.style.display = "none";
      } else {
        loginBox.style.display = "none";
        registerBox.style.display = "block";
      }
    }
  </script>
</body>
</html>
