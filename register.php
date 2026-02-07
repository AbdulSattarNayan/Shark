<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Create Account</title>

  <link rel="stylesheet" href="css/Login.css" />
   <link rel="stylesheet" href="css/footer.css" />
  <script src="js/register.js" defer></script>
</head>

<body>

  <nav class="navbar">
    <div class="brand">Travel Budget</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="Trip_planner.php">Trip Planner</a>
      <a href="Login.php">Log in</a>
    </div>
  </nav>

  <section class="login-container">
    <div class="card">

      <form id="registerForm" enctype="multipart/form-data">
        <h2>Create account</h2>

        <label>First name</label>
        <input type="text" id="first_name" name="first_name" class="input-field"
               placeholder="First name" required />

        <label>Last name</label>
        <input type="text" id="last_name" name="last_name" class="input-field"
               placeholder="Last name" required />

        <label>NID / National Document (PDF or Image)</label>
        <input type="file" id="nid" name="nid" class="input-field" accept=".pdf, .jpg, .jpeg, .png" required />


        <label>Photo</label>
        <input type="file" id="photo" name="photo" class="input-field"
               accept="image/*" required />

        <label>Email</label>
        <input type="email" id="email" name="email" class="input-field"
               placeholder="you@example.com" required />

        <label>Password</label>
        <input type="password" id="password" name="password" class="input-field"
               placeholder="Choose a password" required />

        <label>Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" class="input-field"
               placeholder="Re-type password" required />

        <div class="form-actions">
          <button type="submit" class="btn-primary">Register</button>
          <button type="button" class="btn-back" onclick="window.location.href='Login.php'">Back</button>
        </div>

        <p style="margin-top:12px; font-size:13px; color:#666">
          Already have an account? <a href="Login.php">Sign in</a>
        </p>
      </form>

    </div>
  </section>

<?php include __DIR__ . '/partials/footer.php'; ?>


</body>
</html>
