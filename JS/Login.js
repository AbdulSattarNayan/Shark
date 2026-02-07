// js/login.js
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('loginForm');
  if (!form) return;

  // helper to read query parameter
  function getQueryParam(key) {
    const params = new URLSearchParams(window.location.search);
    return params.get(key);
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    try {
      const response = await fetch('auth/login.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.success) {

        // read next parameter if exists
        let next = getQueryParam('next');

        // default redirect
        if (!next) {
          next = 'dashboard.php';
        }

        // safety: convert old .html links to .php
        if (next.endsWith('.html')) {
          next = next.replace('.html', '.php');
        }

        window.location.href = next;

      } else {
        alert(result.error || 'Login failed');
      }

    } catch (error) {
      console.error(error);
      alert('Network or server error. Make sure PHP server is running.');
    }
  });
});
