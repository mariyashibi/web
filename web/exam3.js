function validateForm() {
    let name = document.getElementById("name").value.trim();
    let regno = document.getElementById("regno").value.trim();
    let mobile = document.getElementById("mobile").value.trim();
    let year = document.getElementById("year").value;
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm").value;

    if (name === "") {
        alert("Name cannot be empty");
        return false;
    }

    if (isNaN(regno)) {
        alert("Registration number must be numeric");
        return false;
    }

    if (isNaN(mobile) || mobile.length !== 10) {
        alert("Mobile number must be 10 digits");
        return false;
    }

    if (year < 2015 || year > 2022) {
        alert("Year of joining must be between 2015 and 2022");
        return false;
    }

    if (password.length < 8 ||
        !/[A-Z]/.test(password) ||
        !/[0-9]/.test(password)) {
        alert("Password must have 8 characters, one uppercase letter and one digit");
        return false;
    }

    if (password !== confirm) {
        alert("Passwords do not match");
        return false;
    }

    alert("Registration Successful");
    return true;
}
function showActivity(activity) {
    let text = "";

    if (activity === "Workshop") {
        text = `
            <h3>Technical Workshop</h3>
            <p>Hands-on training sessions.</p>
            <img src="workshop.jpg" width="200">
        `;
    }

    if (activity === "Hackathon") {
        text = `
            <h3>Hackathon</h3>
            <p>24-hour coding competition.</p>
            <img src="hackathon.jpg" width="200">
        `;
    }

    if (activity === "Seminar") {
        text = `
            <h3>Seminar</h3>
            <p>Expert talks and discussions.</p>
            <img src="seminar.jpg" width="200">
        `;
    }

    document.getElementById("activityDetails").innerHTML = text;
}

