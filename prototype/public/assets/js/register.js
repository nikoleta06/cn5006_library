'use strict';

// Show a message under a field. An empty message clears it.
function showError(fieldName, message) {
    document.getElementById(fieldName + '-error').textContent = message;
}

//Check all fields. Returns true only if everything is valid.
function validateForm(data) {
    let isValid = true;

    //Username: 3-50 characters
    const username = data.username.trim();
    if (username.length < 3 || username.length > 50) {
        showError('username', 'Το όνομα χρήστη πρέπει να έχει 3-50 χαρακτήρες.');
        isValid = false;
    } else {
        showError('username', '');
    }

    //Email: valid format, up to 190 characters
    const email = data.email.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email) || email.length > 190) {
        showError('email', 'Εισαγάγετε ένα έγκυρο email έως 190 χαρακτήρες.');
        isValid = false;
    } else {
        showError('email', '');
    }

    //Password: 12-72 characters
    const password = data.password;
    if (password.length < 12 || password.length > 72) {
        showError('password', 'Ο κωδικός πρέπει να έχει 12-72 χαρακτήρες.');
        isValid = false;
    } else {
        showError('password', '');
    }

    //Role: must be selected
    if (data.role_id === '') {
        showError('role_id', 'Παρακαλώ επιλέξτε έναν ρόλο.');
        isValid = false;
    } else {
        showError('role_id', '');
    }

    //Registration code: required
    if (data.registration_code.trim() ==='') {
        showError('registration_code', 'Εισαγάγετε τον κωδικό εγγραφής.');
        isValid = false;    
    } else {
        showError('registration_code', '');
    }

    return isValid;
}

document.getElementById('register-form').addEventListener('submit', async (event) => {
  // Stop the default page reload
  event.preventDefault();

  const data = Object.fromEntries(new FormData(event.currentTarget));

  if (!validateForm(data)) {
    return;
  }

  const button = document.getElementById('register-button');
  button.disabled = true;

  try {
    // 1. Send the data to 'api/register.php' and keep the answer in result
    const result = await postJson('api/register.php', data);

    // 2. Show result.message in 'register-result'
    showResult('register-result', result.message, result.success);

    // 3. If it succeeded, clear the form
    if (result.success) {
      document.getElementById('register-form').reset();
    }

  } catch (error) {
    // 4. Show a general connection error
    showResult(
      'register-result',
      'Παρουσιάστηκε σφάλμα επικοινωνίας με τον server.',
      false
    );

  } finally {
    button.disabled = false;
  }
});