// js/home.js
document.addEventListener('DOMContentLoaded', function() {
  // highlight nav active link (existing logic)
  const links = document.querySelectorAll('.main-nav .nav-link');
  links.forEach(a => {
    if (a.getAttribute('href') && a.getAttribute('href').split('/').pop() === window.location.pathname.split('/').pop()) {
      a.classList.add('active');
    } else {
      a.classList.remove('active');
    }
  });

  // Create Trip button behavior: check auth then redirect
  const createBtn = document.getElementById('createTripBtn');
  if (createBtn) {
    createBtn.addEventListener('click', async function () {
      try {
        const resp = await fetch('auth/check.php', { method: 'GET', cache: 'no-store' });
        const json = await resp.json();
        if (json.logged_in) {
          // user logged in, go to planner
          window.location.href = 'Trip_planner.php';
        } else {
          // not logged in -> forward to login page
          // you may want to preserve redirect after login; pass ?next=...
          const next = encodeURIComponent('Trip_planner.php');
          window.location.href = `Login.php?next=${next}`;
        }
      } catch (err) {
        console.error('Auth check failed', err);
        // fallback: redirect to login
        window.location.href = 'Login.php';
      }
    });
  }
});
