// js/profile.js

document.addEventListener("DOMContentLoaded", () => {
    loadProfile();

    document.getElementById("profileForm").addEventListener("submit", onSubmit);
    document.getElementById("backBtn").addEventListener("click", () => {
        window.location.href = "dashboard.php";
    });
});

async function loadProfile() {
    try {
        const res = await fetch("auth/get_profile.php");
        const data = await res.json();

        if (!data.success) {
            alert(data.error || "Failed to load profile");
            window.location.href = "Login.php";
            return;
        }

        const u = data.user;

        document.getElementById("first_name").value = u.first_name || "";
        document.getElementById("last_name").value = u.last_name || "";
        document.getElementById("email").value = u.email || "";

        const photoPreview = document.getElementById("photoPreview");
        const noPhotoText = document.getElementById("noPhotoText");

        if (u.photo_path) {
            photoPreview.src = u.photo_path;
            photoPreview.style.display = "block";
            if (noPhotoText) noPhotoText.style.display = "none";
        } else {
            photoPreview.style.display = "none";
            if (noPhotoText) noPhotoText.style.display = "inline";
        }

    } catch (err) {
        console.error(err);
        alert("Network error loading profile");
    }
}

async function onSubmit(e) {
    e.preventDefault();

    const form = document.getElementById("profileForm");
    const fd = new FormData(form);

    const newPass = fd.get("new_password") || "";
    const confirmPass = fd.get("confirm_password") || "";

    if (newPass || confirmPass) {
        if (newPass.length < 4) {
            alert("New password must be at least 4 characters");
            return;
        }
        if (newPass !== confirmPass) {
            alert("New password and confirm password do not match");
            return;
        }
    }

    try {
        const res = await fetch("auth/update_profile.php", {
            method: "POST",
            body: fd
        });

        const data = await res.json();

        if (!data.success) {
            alert(data.error || "Failed to update profile");
            return;
        }

        alert("Profile updated successfully.");
        window.location.href = "dashboard.php";

    } catch (err) {
        console.error(err);
        alert("Network error updating profile");
    }
}
