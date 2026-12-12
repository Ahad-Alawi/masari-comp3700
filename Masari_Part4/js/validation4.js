/* Check register and feedback forms.
   Each function checks multiple field types and displays messages beside inputs.
   Submit when the values are valid. */
function checkField(id, good, message) {
  var field = document.getElementById(id);
  field.classList.toggle('is-invalid', !good);
  field.classList.toggle('is-valid', good);
  var error = field.parentElement.querySelector('.invalid-feedback');
  if (error) error.textContent = message;
  return good;
}
function validateRegistration(form) {
  var name = document.getElementById('regFullName').value.trim();
  var email = document.getElementById('regEmail').value.trim();
  var password = document.getElementById('regPassword').value;
  var confirm = document.getElementById('regConfirm').value;
  var phone = document.getElementById('regPhone').value.trim();
  var ok = true;
  if (!checkField('regFullName', /^[\p{L}]+(?:[ '-][\p{L}]+)+$/u.test(name) && name.length <= 60, 'Enter first and last name using letters.')) ok=false;
  if (!checkField('regEmail', /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(email), 'Enter a correct email address.')) ok=false;
  if (!checkField('regPassword', /^(?=.*[A-Za-z])(?=.*[0-9]).{8,20}$/.test(password), 'Use 8-20 characters including letters and a number.')) ok=false;
  if (!checkField('regConfirm', confirm===password && confirm!=='', 'Passwords must match.')) ok=false;
  if (!checkField('regPhone', phone==='' || /^[79][0-9]{7}$/.test(phone), 'Use an 8-digit Oman phone number starting with 7 or 9.')) ok=false;
  if (!ok) form.classList.add('was-validated');
  return ok;
}
function validateFeedback(form) {
  var name = document.getElementById('feedbackName').value.trim();
  var email = document.getElementById('feedbackEmail').value.trim();
  var stage = document.getElementById('feedbackStudent').value;
  var comment = document.getElementById('feedbackComment').value.trim();
  var phone = document.getElementById('feedbackPhone').value.trim();
  var rating = form.querySelector('input[name="rating"]:checked');
  var ok = true;
  if (!checkField('feedbackName', /^[\p{L}]+(?:[ '-][\p{L}]+)+$/u.test(name) && name.length <= 60, 'Write your first and last name.')) ok=false;
  if (!checkField('feedbackEmail', /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(email), 'Enter a correct email address.')) ok=false;
  if (!checkField('feedbackStudent', stage!=='', 'Choose your study stage.')) ok=false;
  if (!checkField('feedbackComment', comment.length>=15 && comment.length<=300 && /\p{L}/u.test(comment), 'Write between 15 and 300 characters.')) ok=false;
  if (!checkField('feedbackPhone', phone==='' || /^[79][0-9]{7}$/.test(phone), 'Enter 8 digits starting with 7 or 9.')) ok=false;
  document.getElementById('ratingMessage').textContent = rating ? '' : 'Please select a rating.';
  if (!rating) ok=false;
  if (!ok) form.classList.add('was-validated');
  return ok;
}
