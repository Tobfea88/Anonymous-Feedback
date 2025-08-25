const form = document.getElementById('feedbackForm');
const statusText = document.getElementById('status');

// Show admin link if ?admin=true
if (window.location.search.includes('admin=true')) {
  document.body.classList.add('admin');
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const feedback = document.getElementById('feedback').value.trim();

  if (!feedback) {
    statusText.textContent = 'Please enter your feedback.';
    statusText.style.color = 'Red';
    return;
  }

  try {
    await fakeSubmit(feedback);
    statusText.textContent = 'Feedback submitted successfully!';
    statusText.style.color = 'lightgreen';
form.reset();
  } catch {
    statusText.textContent = 'Error occurred. Try again.';
    statusText.style.color = 'red';
  }
});

function fakeSubmit(msg) {
  return new Promise((res) => setTimeout(res, 1000));
}