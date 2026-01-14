document.getElementById('loginForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const email = document.getElementById('email').value;
  const password = document.getElementById('password').value;
  const errorMessage = document.getElementById('errorMessage');

  // Dummy login check
  if (email === 'admin@example.com' && password === 'password') {
    alert('Login successful!');
    // Redirect or load new page
  } else {
    errorMessage.textContent = 'Invalid email or password.';
  }
});