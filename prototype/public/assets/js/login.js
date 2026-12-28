'use strict';

// Check both fields. Returns true only if everything is valid.
function validateLogin(data) {
  let isValid = true;

  // 1. Email: valid format
  const email = data.email.trim();
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailPattern.test(email)) {
    showError('email', 'Εισαγάγετε ένα έγκυρο email.');
    isValid = false;
  } else {
    showError('email', '');
  }
  // 2. Password: not empty
  if (data.password === '') {
    showError('password', 'Εισαγάγετε τον κωδικό πρόσβασης.');
    isValid = false;
  } else {
    showError('password', '');
  }
  return isValid;
}

document.getElementById('login-form').addEventListener('submit', async (event) => {
  
    // 3. Stop the reload, read the data and validate them
  event.preventDefault();
  const data = Object.fromEntries(new FormData(event.currentTarget));
  if (!validateLogin(data)) {
    return;
  }
  // 4. Disable the button
  const button = document.getElementById('login-button');
  button.disabled = true;
  // 5. Send the data to the API
  try {
    const result = await postJson('api/login.php', data);
    if (result.success) {
      window.location.assign(result.redirect);
    } else {
      showResult('login-result', result.message, false);
    }
  } catch (error) {
    showResult(
      'login-result',
      'Παρουσιάστηκε σφάλμα επικοινωνίας με τον server.',
      false
    );
  } finally {
    button.disabled = false;
  }
});