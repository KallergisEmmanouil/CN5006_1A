const form = document.getElementById("registerForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    document.getElementById("usernameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("passwordError").textContent = "";
    document.getElementById("roleError").textContent = "";
    document.getElementById("specialCodeError").textContent = "";

    const username = document.getElementById("username").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;
    const specialCode = document.getElementById("specialCode").value;

    let isValid = true;

    if(username.trim() === "") {
        
        document.getElementById("usernameError").textContent = "Username is required!";
        isValid = false;
    }

    if(email.trim() === "") {

        document.getElementById("emailError").textContent = "Email is required!";
        isValid = false;

    } else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

        document.getElementById("emailError").textContent = "Please enter a valid email address!";
        isValid = false;
    }

    if(password.trim() === "") {

        document.getElementById("passwordError").textContent = "Password is required!";
        isValid = false;

    } else if(password.length < 8) {

        document.getElementById("passwordError").textContent = "Password must be at least 8 characters long!";
        isValid = false;
    }

    if(role === "") {

        document.getElementById("roleError").textContent = "Role is required!";
        isValid = false;
    }

    if(specialCode.trim() === "") {

        document.getElementById("specialCodeError").textContent = "Special code is required!";
        isValid = false;

    } else if(role === "Member" && specialCode.trim() !== "MEMB2026") {

        document.getElementById("specialCodeError").textContent = "Wrong special code!";
        isValid = false;

    } else if(role === "Librarian" && specialCode.trim() !== "LIBR2026") {

        document.getElementById("specialCodeError").textContent = "Wrong special code!";
        isValid = false;
    }

    if(!isValid) {
        return;
    }

    form.submit();
});