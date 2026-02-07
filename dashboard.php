<?php
require_once __DIR__ . '/init.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
     <link rel="stylesheet" href="css/footer.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/dashboard.js" defer></script>
</head>

<body>

<!-- TOP NAVBAR -->
<nav class="navbar">
    <div class="brand">Travel Budget</div>
    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="Trip_planner.php">Create Trip</a>
        <a href="#" id="logoutBtn">Logout</a>
    </div>
</nav>

<div class="main">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h3>Dashboard</h3>
        <ul>
            <li><a href="#" data-filter="profile">Profile</a></li>
            <li><a href="#" data-filter="current">Current Trips</a></li>
            <li><a href="#" data-filter="past">Past Trips</a></li>
            <li><a href="#" data-filter="upcoming">Upcoming Trips</a></li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <section class="content">

        <div class="content-header">
            <h2 id="tripHeading">Profile</h2>
            <button id="editProfileBtn">Edit Profile</button>
        </div>

        <!-- TRIP LIST -->
        <div id="tripList" class="trip-list hidden"></div>

        <!-- PROFILE VIEW -->
        <div id="profileDetails">

            <div class="profile-header-row">
                <div class="profile-main-card">
                    <div class="profile-photo-wrapper">
                        <img id="profilePhoto" src="" alt="User photo">
                        <div id="profilePhotoPlaceholder" class="photo-placeholder"></div>
                    </div>
                    <div class="profile-main-text">
                        <h3 id="profileName"></h3>
                        <p id="profileEmail" class="muted-text"></p>
                    </div>
                </div>

                <div class="profile-stats-card">
                    <h4>Trip summary</h4>
                    <p>Current trips: <span id="statCurrentTrips">0</span></p>
                    <p>Past trips: <span id="statPastTrips">0</span></p>
                    <p>Upcoming trips: <span id="statUpcomingTrips">0</span></p>
                </div>
            </div>

            <div class="profile-nid-card">
                <h4>NID / National Document</h4>
                <p id="nidInfo">No NID / national document uploaded.</p>
            </div>

        </div>

        <!-- EDIT PROFILE FORM -->
        <!-- EDIT PROFILE MODAL -->
<div id="editProfileModal" class="modal-backdrop hidden">
  <div class="modal large">

    <h3>Edit Profile</h3>

    <form id="editProfileForm" enctype="multipart/form-data">
      <div class="form-grid">

        <div>
          <label>First Name</label>
          <input type="text" name="first_name" id="editFirstName" required>
        </div>

        <div>
          <label>Last Name</label>
          <input type="text" name="last_name" id="editLastName" required>
        </div>

        <div>
          <label>Email</label>
          <input type="email" name="email" id="editEmail" required>
        </div>

        <div>
          <label>Profile Photo</label>
          <input type="file" name="photo" accept="image/*">
        </div>

        <div>
          <label>NID / National Document</label>
          <input type="file" name="nid_file" accept=".pdf,image/*">
        </div>

        <div>
          <label>New Password</label>
          <input type="password" name="new_password">
        </div>

        <div>
          <label>Confirm Password</label>
          <input type="password" name="confirm_password">
        </div>

      </div>

      <div class="modal-actions">
        <button type="submit" class="btn-primary">Save Changes</button>
        <button type="button" id="closeEditProfile" class="btn-outline">Cancel</button>
      </div>
    </form>

  </div>
</div>


        <!-- TRIP DETAILS -->
        <div id="tripDetails" class="hidden">

            <h3>Spots</h3>
            <table class="spots-table">
                <thead>
                <tr>
                    <th>Spot Name</th>
                    <th>Time</th>
                    <th>Done</th>
                </tr>
                </thead>
                <tbody id="spotsBody"></tbody>
            </table>

            <h3 style="margin-top:20px;">Expenses</h3>
            <table class="expense-table">
                <thead>
                <tr>
                    <th>Expense Sector</th>
                    <th>Spot Name</th>
                    <th>Amount</th>
                </tr>
                </thead>
                <tbody id="expenseBody"></tbody>
            </table>

            <div class="analysis-row">
                <div class="chart-card">
                    <h4>Expense Breakdown</h4>
                    <canvas id="expenseChart" height="140"></canvas>
                </div>
                <div class="budget-card">
                    <h4>Budget Summary</h4>
                    <p id="budgetSummaryText"></p>
                    <p id="budgetDecisionText" class="budget-decision"></p>
                </div>
            </div>

        </div>

    </section>
</div>

<!-- EXPENSE MODAL -->
<div id="expenseModal" class="modal-backdrop hidden">
    <div class="modal">
        <h3 id="modalTitle"></h3>
        <div id="expenseRows"></div>
        <button type="button" id="addExpenseRowBtn" class="btn-secondary">+ Add sector</button>
        <div class="modal-actions">
            <button type="button" id="saveExpensesBtn" class="btn-primary">Save</button>
            <button type="button" id="cancelModalBtn" class="btn-outline">Cancel</button>
        </div>
    </div>
</div>

<script>
document.getElementById('cancelEditProfile').addEventListener('click', () => {
    document.getElementById('editProfileSection').classList.add('hidden');
    document.getElementById('profileDetails').classList.remove('hidden');
});

document.getElementById('editProfileForm').addEventListener('submit', async e => {
    e.preventDefault();
    const fd = new FormData(e.target);

    const res = await fetch('auth/update_profile.php', {
        method: 'POST',
        body: fd
    });

    const data = await res.json();
    if (data.success) {
        alert('Profile updated successfully');
        location.reload();
    } else {
        alert(data.error || 'Update failed');
    }
});
</script>
<?php include __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
