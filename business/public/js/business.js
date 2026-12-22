const mode = new URLSearchParams(window.location.search).get("mode");
const showSignup = (mode === "signup");
document.getElementById("signupBox").classList.toggle("hidden", !showSignup);
document.getElementById("loginBox").classList.toggle("hidden", showSignup);

document.getElementById("loginForm").addEventListener("submit", function (event) {
  event.preventDefault();
  const pass = document.getElementById("password").value.trim();
  const email = document.getElementById("email").value.trim();
  const mailErr = document.getElementById("mailErr");
  const passErr = document.getElementById("passErr");
  if (pass.length < 6) {
    passErr.textContent = "Password must be at least 6 characters";
    passErr.style.display = "block";
    return;
  }

  if (email === "" || !email.includes("@") || !email.includes(".")) {
    mailErr.textContent = "Enter a valid email address";
    mailErr.style.display = "block";
    return;
  }
  this.submit();   // checks passed: send the form to PHP
});
