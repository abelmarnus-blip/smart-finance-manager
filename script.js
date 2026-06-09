
function validateForm() {

    let type = document.getElementById("type").value.trim();
    let desc = document.getElementById("desc").value.trim();
    let amount = document.getElementById("amount").value.trim();

    // Check empty fields
    if (type === "" || desc === "" || amount === "") {
        showMessage("Please fill all fields!", "error");
        return false;
    }

    // Check amount
    if (isNaN(amount) || amount <= 0) {
        showMessage("Amount must be a valid number greater than 0!", "error");
        return false;
    }

    // Success message
    showMessage("Form is valid! Saving transaction...", "success");

    return true;
}

// Custom message function
function showMessage(message, type) {
    let msgBox = document.getElementById("msg");

    if (!msgBox) {
        msgBox = document.createElement("div");
        msgBox.id = "msg";
        document.querySelector(".container").prepend(msgBox);
    }

    msgBox.innerText = message;

    if (type === "error") {
        msgBox.style.background = "#ff4d4d";
    } else {
        msgBox.style.background = "#28a745";
    }

    msgBox.style.color = "white";
    msgBox.style.padding = "10px";
    msgBox.style.marginBottom = "10px";
    msgBox.style.borderRadius = "5px";

    // Auto hide after 3 seconds
    setTimeout(() => {
        msgBox.remove();
    }, 3000);
}