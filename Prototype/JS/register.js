const form = document.getElementById("registerForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const username = document.getElementById("username").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;
    const specialCode = document.getElementById("specialCode").value;

    if(username.trim() === "") {
        
        alert("Username is required!");
        return;
    }

    if(email.trim() === "") {

        alert("Email is required!");
        return;

    } else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

        alert("Please enter a valid email address!");
        return;
    }

    if(password.trim() === "") {

        alert("Password is required!");
        return;

    } else if(password.length < 8) {

        alert("Password must be at least 8 characters long!");
        return;
    }

    if(role === "") {

        alert("Role is required!");
        return;

    } else if(role === "Member") {

        if(specialCode.trim() === "") {

            alert("Special code is required!");
            return;

        } else if(specialCode.trim() !== "MEMB2026") {

            alert("Wrong special code!");
            return;
        }
    } else {

        if(specialCode.trim() === "") {

            alert("Special code is required!");
            return;

        } else if(specialCode.trim() !== "LIBR2026") {

            alert("Wrong special code!");
            return;
        }
    }

    form.submit();
});