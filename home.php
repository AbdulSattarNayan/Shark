<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Travel Budget — Home</title>
  <link rel="stylesheet" href="css/home.css" />
  <link rel="stylesheet" href="css/footer.css" />

  <script src="js/home.js" defer></script>
</head>

<body>

  <header class="site-header">
    <div class="topbar">
      <div class="topbar-inner">
        <div class="brand">
          <div class="brand-badge">TB</div>
          <div class="brand-text">
            <div class="brand-title">Travel Budget</div>
            <div class="brand-sub">Plan trips &amp; track budgets</div>
          </div>
        </div>

        <nav class="main-nav">
          <a href="home.php" class="nav-link active">Home</a>
          <a href="Login.php" class="nav-link">Log in</a>
          <button id="createTripBtn" class="btn-cta" type="button">Create Trip</button>

        </nav>
      </div>
    </div>
  </header>

  <main class="site-main">

    <!-- HERO -->
    <section class="hero">
      <div class="hero-inner">
        <h1 class="hero-title">Streamline Trip Expenses Today</h1>
        <p class="hero-sub">Optimize your travel budget with expert strategies, ensuring efficient expense management
          for seamless journeys throughout Bangladesh.</p>
      </div>
    </section>

    <!-- 3-card rounded gallery -->
    <section class="gallery">
      <div class="gallery-inner">
        <img src="UI Photo/pexels-souvenirpixels-417074.jpg" alt="notes" class="gallery-item" />
        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1200&auto=format&fit=crop"
          alt="beach" class="gallery-item" />
        <img src="UI Photo/Altja_jõgi_Lahemaal.jpg" alt="phone" class="gallery-item" />
      </div>
    </section>

    <!-- Feature 1: image left, text right -->
    <section class="feature">
      <div class="feature-inner">
        <div class="feature-media">
          <img src="UI Photo/avenue-815297_1280.jpg" alt="budget notes" />
        </div>
        <div class="feature-content">
          <h2>Navigate Your Travel Expenses with Ease</h2>
          <p>We specialize in crafting innovative strategies that help you plan smarter and explore more, without
            breaking the bank. Whether you're planning a solo adventure or a family getaway, our approach helps your
            travel dreams become reality.</p>
          <a class="btn-outline" href="Trip_planner.php">Track Expenses Now</a>
        </div>
      </div>
    </section>

    <!-- Feature 2: image right, text left -->
    <section class="feature alt">
      <div class="feature-inner">
        <div class="feature-content">
          <h2>Efficient Expense Tracking for Travelers</h2>
          <p>Optimize your travel finances with precision. Master budgeting strategies designed for Bangladeshi
            travelers. Elevate your journey with tools that make every expense visible and manageable.</p>
          <a class="btn-outline" href="Trip_planner.php">Start Planning</a>
        </div>
        <div class="feature-media">
          <img src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?q=80&w=1400&auto=format&fit=crop"
            alt="piggy bank and calculator" />
        </div>
      </div>
    </section>

  </main>



</body>
<?php include __DIR__ . '/partials/footer.php'; ?>



</html>