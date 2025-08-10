document.querySelector("form").addEventListener("submit", function(event) {
    event.preventDefault();
    
    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const messageInput = document.getElementById("message");
    
    let errors = [];

    if (nameInput.value.trim() === '') {
        errors.push("Please enter your name.");
        nameInput.nextElementSibling.innerHTML = "Please enter your name";
        nameInput.nextElementSibling.style.color = "red";
    } else {
        nameInput.nextElementSibling.innerHTML = "";
    }

    if (emailInput.value.trim() === '') {
        errors.push("Please enter your email.");
        emailInput.nextElementSibling.innerHTML = "Please enter your email";
        emailInput.nextElementSibling.style.color = "red";
    } else {
        emailInput.nextElementSibling.innerHTML = "";
    }

    if (messageInput.value.trim() === '') {
        errors.push("Please enter your message.");
        messageInput.nextElementSibling.innerHTML = "Please enter your message";
        messageInput.nextElementSibling.style.color = "red";
    } else {
        messageInput.nextElementSibling.innerHTML = "";
    }

    if (errors.length === 0) {
        this.submit(); // If no errors, submit the form
    }
});
