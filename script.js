
const fileInput = document.getElementById('screenshot');
const fileChosen = document.getElementById('file-chosen');
fileInput.addEventListener('change', function () {
    fileChosen.textContent = this.files.length > 0 ? this.files[0].name : 'No file chosen';
});

const nameInput = document.getElementById('name');
const phoneInput = document.getElementById('phone');
const emailInput = document.getElementById('email');
const collegeInput = document.getElementById('college');
const submitBtn = document.querySelector('.submit-btn');
const waShareBtn = document.getElementById('waShare');
const counterDisplay = document.getElementById('counter');
const message = document.getElementById('message');

let clickCount = 0;
const maxClicks = 5;

function validateForm() {
  const isFilled =
    nameInput.value.trim() &&
    phoneInput.value.trim() &&
    emailInput.value.trim() &&
    collegeInput.value.trim() &&
    fileInput.files.length > 0;
  submitBtn.disabled = !isFilled;
}

[nameInput, phoneInput, emailInput, collegeInput].forEach(input => {
  input.addEventListener('input', validateForm);
});
fileInput.addEventListener('change', validateForm);

waShareBtn.addEventListener('click', () => {
  clickCount++;
  if (clickCount > maxClicks) {
    counterDisplay.textContent = `Reached limit of ${maxClicks} shares! 🎉`;
    waShareBtn.disabled = true;
    waShareBtn.style.opacity = '0.5';
    waShareBtn.style.cursor = 'not-allowed';
    return;
  }
  counterDisplay.textContent = `Click count: ${clickCount}/${maxClicks}`;
});
