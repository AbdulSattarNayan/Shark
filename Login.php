<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login</title>
  <link rel="stylesheet" href="css/Login.css" />
   <link rel="stylesheet" href="css/footer.css" />
  <script src="js/login.js" defer></script>
</head>

<body>

  <nav class="navbar">
    <div class="brand">Travel Budget</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="Login.php" class="nav-link active">Login</a>
    </div>
  </nav>

  <section class="login-container">
    <div class="card">
      <form id="loginForm">
        <h2>Log in</h2>

        <label>Email</label>
        <input type="email" id="email" name="email" placeholder="Email" required />

        <label>Password</label>
        <input type="password" id="password" name="password" placeholder="Password" required />


        <div class="form-actions">
          <button type="submit" class="btn-primary">Sign in</button>
          <button type="button" class="btn-back" onclick="window.location.href='home.php'">Back</button>
        </div>
        <p style="margin-top:12px; font-size:13px; color:#666">
          Don't have an account? <a href="register.php">Create one</a>
        </p>

      </form>
    </div>
  </section>

 <?php include __DIR__ . '/partials/footer.php'; ?>


</body>

</html>