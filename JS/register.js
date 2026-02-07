document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('registerForm');
  if (!form) return;

  form.addEventListener('submit', async function(e) {
    e.preventDefault();

    const password = document.getElementById('password').value.trim();
    const confirm  = document.getElementById('confirm_password').value.trim();

    if (password.length < 4) {
      alert('Password কমপক্ষে ৪ অক্ষর হবে।');
      return;
    }

    if (password !== confirm) {
      alert('Password এবং Confirm Password মিলছে না!');
      return;
    }

    const formData = new FormData(form); // এতে ফটোসহ সব ফিল্ড চলে যাবে

    try {
      const resp = await fetch('auth/register.php', {
        method: 'POST',
        body: formData
      });

      const json = await resp.json();

      if (json.success) {
        // সফল রেজিস্ট্রেশন -> ট্রিপ প্ল্যানার বা হোমে পাঠাই
        window.location.href = 'Trip_planner.php';
      } else {
        alert(json.error || 'Registration failed');
      }
    } catch (err) {
      console.error(err);
      alert('Network বা server error. নিশ্চিত হও XAMPP/WAMP চালু আছে।');
    }
  });
});
