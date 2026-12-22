document.getElementById("signupForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const err = document.getElementById("formError");
  if (document.getElementById("pass").value !== document.getElementById("pass2").value) {
    err.textContent = "Passwords missmatched. Use the same password.";
    err.style.display = "block";
    return;
  }
  this.submit();   
});

// here I used ajax
document.getElementById("email").addEventListener("blur", function () {
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "index.php?page=check_email&email=" + encodeURIComponent(this.value));
  xhr.onload = function () {
    const msg = document.getElementById("emailMsg");
    msg.textContent = xhr.responseText;
    msg.style.display = "block";
  };
  xhr.send();
});
