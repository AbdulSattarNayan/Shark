<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/profile.css">
     <link rel="stylesheet" href="css/footer.css" />
    <script src="js/profile.js" defer></script>
</head>

<body>

    <nav class="navbar">
        <div class="brand">Travel Budget</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="Trip_planner.php">Create Trip</a>
            <a href="Login.php" id="logoutLink">Logout</a>
        </div>
    </nav>

    <section class="container">
        <div class="card">
            <h2>Edit Profile</h2>

            <form id="profileForm">

                <div class="form-row">
                    <label for="first_name">First name</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>

                <div class="form-row">
                    <label for="last_name">Last name</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>

                <div class="form-row">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-row">
                    <label>Current photo</label>
                    <div class="photo-row">
                        <img id="photoPreview" src="" alt="Profile photo">
                        <span id="noPhotoText">No photo</span>
                    </div>
                </div>

                <div class="form-row">
                    <label for="photo">New photo (optional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                </div>

                <hr class="divider">

                <p class="section-title">Change password (optional)</p>

                <div class="form-row">
                    <label for="new_password">New password</label>
                    <input type="password" id="new_password" name="new_password"
                        placeholder="Leave blank to keep current password">
                </div>

                <div class="form-row">
                    <label for="confirm_password">Confirm new password</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Update</button>
                    <button type="button" class="btn-outline" id="backBtn">Back</button>
                </div>
            </form>
        </div>
    </section>

    <?php include __DIR__ . '/partials/footer.php'; ?>


</body>

</html>