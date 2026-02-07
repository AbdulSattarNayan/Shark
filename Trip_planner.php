<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Plan a Trip</title>
  <link rel="stylesheet" href="css/Trip_planner.css" />
   <link rel="stylesheet" href="css/footer.css" />
  <script src="js/Trip_planner.js" defer></script>
</head>

<body>

  <nav class="navbar">
    <div class="brand">Travel Budget</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="Trip_planner.php">Trip Planner</a>
      <a href="Login.php">Login</a>
    </div>
  </nav>

  <section class="container">
    <div class="card">
      <h2>Plan a Trip</h2>

      <form id="tripForm">

        <div class="form-row">
          <label for="tripTitle">Trip Title</label>
          <input type="text" id="tripTitle" name="tripTitle" placeholder="e.g., Cox's Bazar Tour" required />
        </div>

        <div class="form-row two-cols">
          <div>
            <label for="startDate">Start Date</label>
            <input type="date" id="startDate" name="startDate" required />
          </div>
          <div>
            <label for="targetBudget">Target Budget</label>
            <input type="number" id="targetBudget" name="targetBudget" placeholder="e.g., 15000" min="0" />
          </div>
        </div>

        <div class="spots-header">
          <h3>Spots</h3>
          <button type="button" id="addSpotBtn" class="btn-secondary">+ Add Spot</button>
        </div>

        <div id="spotsList"></div>

        <div class="form-actions">
          <button type="submit" class="btn-primary">Save Plan</button>
          <button type="button" class="btn-outline" id="resetBtn">Reset</button>
        </div>
      </form>
    </div>
  </section>

<?php include __DIR__ . '/partials/footer.php'; ?>


</body>

</html>