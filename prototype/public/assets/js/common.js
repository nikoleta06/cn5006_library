'use strict';

// Show a message under a field. An empty message clears it.
function showError(fieldName, message) {
    document.getElementById(fieldName + '-error').textContent = message;
}

/**
 * Sends data as JSON with POST and returns the server's answer.
 *
 * @param {string} path The API endpoint.
 * @param {Object} data The data to be sent.
 * @returns {Promise<Object>} The server's JSON response.
 */

async function postJson(path, data) {
  // 1. Call fetch with method, headers and body
  const response = await fetch(path, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(data)
  });

  // 2. Read the answer as an object
  const result = await response.json();

  // 3. It is a success only if the HTTP status is also 200-299
  result.success = response.ok && result.success === true;
  return result;
}

/**
 * Shows a success or error message on the page.
 *
 * @param {string} elementId The ID of the HTML element.
 * @param {string} message The message to display.
 * @param {boolean} success Whether the operation was successful.
 */
function showResult(elementId, message, success) {
  // 1. Find the element and write the message
  const element = document.getElementById(elementId);

  element.textContent = message;

  // 2. Show it, with green or red colour
  element.classList.remove('is-hidden', 'is-success', 'is-danger');
  element.classList.add(success ? 'is-success' : 'is-danger');
}


// Show or hide the password
const passwordInput = document.getElementById('password');
const showButton = document.getElementById('show-password');
const eyeIcon = document.getElementById('eye-icon');

showButton.addEventListener('click', () => {
  const isHidden = passwordInput.type === 'password';
  passwordInput.type = isHidden ? 'text' : 'password';
  eyeIcon.src = isHidden ? '../pictures/icons/eye-off.svg' : '../pictures/icons/eye.svg';
  showButton.setAttribute('aria-label', isHidden ? 'Απόκρυψη κωδικού' : 'Εμφάνιση κωδικού');
});