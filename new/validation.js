window.onload = function () {
    document.f1.name.focus();
}



function unamevalidation() {
    var uname = document.f1.name;
    var error = document.getElementById("unameError");
    error.innerHTML = " ";
    var letters = /^[A-Za-z]+$/;

    if (uname.value === "") {
        error.innerHTML = "Please enter the user Name";
        error.style.color = "red";
        return false;
    }

    if (!uname.value.match(letters)) {
        error.innerHTML = "User Name is invalid";
        error.style.color = "red";
        return false;
    }
    error.innerHTML = "Your User Name is accepted";
    error.style.color = "green";
    return true;
}

function pwvalidation() {
    var upass = document.f1.password;
    var error = document.getElementById("pwError");
    error.innerHTML = " ";
    var letters = /^[0-9a-zA-Z]+$/;

    if (upass.value === "") {
        error.innerHTML = "Please enter the Password";
        error.style.color = "red";
        return false;
    }

    if (!upass.value.match(letters)) {
        error.innerHTML = "Password is not matching";
        error.style.color = "red";
        return false;
    }

    error.innerHTML = "Your Password is accepted";
    error.style.color = "green";
    return true;
}


var attempt = 1; // Variable to count number of attempts.
// Below function Executes on click of login button.

function valid() {
    var username = document.getElementById("uname").value;
    var password = document.getElementById("pw").value;
    if (username === "kalpani" && password === "Kalpani123") {
        alert("Login successfully");
        window.location.href = "/reviewpage.php"; // Redirecting to other page.
        return false;
    } else {
        attempt--;// Decrementing by one.
        alert("Please enter admin email and password");
// Disabling fields after 3 attempts.
        if (attempt === 0) {
            document.getElementById("uname").disabled = true;
            document.getElementById("pw").disabled = true;
            document.getElementById("btn1").disabled = true;
            return false;
        }
    }
}
function validate() {
    if (
            emailvalidation() &&
            pwvalidation() &&
            valid()
            )
    {
        return false;
    } else {
        emailvalidation();
        pwvalidation();
        valid();
        return true;
    }

}


// window.onload = function () {
//     document.getElementById("f1").focus();
// };

// function unamevalidation() {
//     var uname = document.getElementById("uname");
//     var error = document.getElementById("unameError");
//     error.innerHTML = "";
//     var letters = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;

//     if (uname.value.trim() === "") {
//         error.innerHTML = "Please enter the Email Address";
//         error.style.color = "red";
//         return false;
//     }

//     if (!uname.value.match(letters)) {
//         error.innerHTML = "Email is invalid";
//         error.style.color = "red";
//         return false;
//     }
//     error.innerHTML = "Your Email is accepted";
//     error.style.color = "green";
//     return true;
// }

// function pwvalidation() {
//     var upass = document.getElementById("pw");
//     var error = document.getElementById("pwError");
//     error.innerHTML = "";
//     var letters = /^[0-9a-zA-Z]+$/;

//     if (upass.value.trim() === "") {
//         error.innerHTML = "Please enter the Password";
//         error.style.color = "red";
//         return false;
//     }

//     if (!upass.value.match(letters)) {
//         error.innerHTML = "Password must contain only letters and numbers";
//         error.style.color = "red";
//         return false;
//     }

//     error.innerHTML = "Your Password is accepted";
//     error.style.color = "green";
//     return true;
// }

// var attempt = 3;

// function valid() {
//     var username = document.getElementById("uname").value;
//     var password = document.getElementById("pw").value;

//     if (username === "kalpani53@@" && password === "Kalpani123") {
//         alert("Login successfully");
//         window.location.href = "./reviewpage.php"; // Redirects the user
//         return true;
//     } else {
//         attempt--;
//         alert("Invalid credentials. Attempts left: " + attempt);

//         if (attempt === 0) {
//             document.getElementById("uname").disabled = true;
//             document.getElementById("pw").disabled = true;
//             document.getElementById("btn1").disabled = true;
//         }
//         return false;
//     }
// }

// function validate() {
//     var isEmailValid = unamevalidation();
//     var isPasswordValid = pwvalidation();
    
//     if (!isEmailValid || !isPasswordValid) {
//         return false;
//     }

//     return valid();  // Run login check and allow form submission if successful
// }


