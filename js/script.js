console.log("Enrollment System Loaded");

function clearForm(){

    alert("Form Cleared");

}

window.addEventListener("DOMContentLoaded", function () {

    document.getElementById("loginForm").addEventListener("submit", function (event) {

        const username = document.getElementById("username").value;

        const pattern = /^[A-Za-z]+$/;

        if (!pattern.test(username)) {

            event.preventDefault(); // STOP redirect

            document.getElementById("errorMessage").textContent =
                "Username must contain letters only.";

        }

    });

});