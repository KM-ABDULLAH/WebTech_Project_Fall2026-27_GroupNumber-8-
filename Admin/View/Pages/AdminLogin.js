document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function (event) {
            if (!validate()) {
                event.preventDefault();   // stop the submit ONLY when there are errors
            }
        });
    }
});

function validate()
{
    let valid = true;

    let email = document.getElementById("AdminEmail").value.trim();
    let emailError = document.getElementById("EmailError");
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "")
    {
        emailError.innerHTML = "Please Enter The Email";
        valid = false;
    }
    else if (!emailPattern.test(email))
    {
        emailError.innerHTML = "Please Enter The Right Email Format";
        valid = false;
    }
    else
    {
        emailError.innerHTML = "";
    }

    let password = document.getElementById("AdminPassword").value;
    let passwordError = document.getElementById("PasswordError");
    if (password === "")
    {
        passwordError.innerHTML = "Please Enter The Password";
        valid = false;
    }
    else
    {
        passwordError.innerHTML = "";
    }

    return valid;
}