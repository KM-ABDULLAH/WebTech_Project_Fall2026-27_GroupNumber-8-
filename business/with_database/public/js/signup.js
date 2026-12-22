document.getElementById("signupForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const err = document.getElementById("formError");
  if (document.getElementById("pass").value !== document.getElementById("pass2").value) {
    err.textContent = "Passwords missmatched. Use the same password.";
    err.style.display = "block";
    return;
  }
  this.submit();   // checks passed: send the form to PHP
});
