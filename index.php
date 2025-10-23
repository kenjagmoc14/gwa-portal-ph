<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Philippine College GWA Calculator</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="index.css">
</head>
<body>

<nav>
  <div class="logo">Philippine College</div>
  <ul>
    <li><a href="about.php">About Us</a></li>
    <li><a href="contact.php">Contact Us</a></li>
  </ul>
</nav>

<div class="intro">
  <h1>Welcome to the Philippine College GWA Calculator</h1>
  <p>This platform helps students compute their General Weighted Average (GWA).</p>
</div>

<div class="container" id="signUp" style="display: none;">
  <h2 class="form-title">Register</h2>
  <form method="post" action="login-process.php">
    <div class="input-group">
      <i class="fas fa-user"></i>
      <input type="text" name="fname" placeholder="First Name" required>
    </div>
    <div class="input-group">
      <i class="fas fa-user"></i>
      <input type="text" name="lname" placeholder="Last Name" required>
    </div>
    <div class="input-group">
      <i class="fas fa-envelope"></i>
      <input type="email" name="email" placeholder="Email" required>
    </div>
    <div class="input-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" placeholder="Password" required>
    </div>
    <input type="submit" class="btn" value="Sign Up" name="signUp">
  </form>

  <p class="or">------------or------------</p>

  <div class="links">
    <p>Already have an account?</p>
    <button id="signInButton">Sign In</button>
  </div>
</div>

<div class="container" id="signIn">
  <h2 class="form-title">Sign In</h2>
  <form method="post" action="login-process.php">
    <div class="input-group">
      <i class="fas fa-envelope"></i>
      <input type="email" name="email" placeholder="Email" required>
    </div>
    <div class="input-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" placeholder="Password" required>
    </div>
    <input type="submit" class="btn" value="Sign In" name="signIn">
  </form>

  <p class="or">------------or------------</p>

  <div class="links">
    <p>Don't have an account yet?</p>
    <button id="signUpButton">Sign Up</button>
  </div>
</div>

<footer>
  © 2025 Philippine College | All Rights Reserved
</footer>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const signUpButton = document.getElementById('signUpButton');
  const signInButton = document.getElementById('signInButton');
  const signInForm = document.getElementById('signIn');
  const signUpForm = document.getElementById('signUp');

  signUpButton.addEventListener('click', function () {
    signInForm.style.display = "none";
    signUpForm.style.display = "block";
  });

  signInButton.addEventListener('click', function () {
    signUpForm.style.display = "none";
    signInForm.style.display = "block";
  });
});
</script>
</body>
</html>
