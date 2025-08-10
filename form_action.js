const form = document.getElementById("deliveryAddressForm");
const fullNameInput = document.getElementById("fullName");
const phoneNumberInput = document.getElementById("phoneNumber");
const stateAreaInput = document.getElementById("stateArea");
const postalCodeInput = document.getElementById("postalCode");
const addressDetailsInput = document.getElementById("addressDetails");

form.addEventListener("submit", function (event) {
    const errors = [];

    if (fullNameInput.value.trim() === '') {
        errors.push("Please enter your name.");
        fullNameInput.nextElementSibling.innerHTML = "Please enter your name";
        fullNameInput.nextElementSibling.style.color = "red";
    } else {
        fullNameInput.nextElementSibling.innerHTML = "";
    }

    if (phoneNumberInput.value.trim() === '') {
        errors.push("Please enter your phone number.");
        phoneNumberInput.nextElementSibling.innerHTML = "Please enter your phone number";
        phoneNumberInput.nextElementSibling.style.color = "red";
    } else {
        phoneNumberInput.nextElementSibling.innerHTML = "";
    }

    if (stateAreaInput.value.trim() === '') {
        errors.push("Please enter your state and area.");
        stateAreaInput.nextElementSibling.innerHTML = "Please enter your state and area";
        stateAreaInput.nextElementSibling.style.color = "red";
    } else {
        stateAreaInput.nextElementSibling.innerHTML = "";
    }

    if (postalCodeInput.value.trim() === '') {
        errors.push("Please enter your postal code.");
        postalCodeInput.nextElementSibling.innerHTML = "Please enter your postal code";
        postalCodeInput.nextElementSibling.style.color = "red";
    } else {
        postalCodeInput.nextElementSibling.innerHTML = "";
    }

    if (addressDetailsInput.value.trim() === '') {
        errors.push("Please enter your address details.");
        addressDetailsInput.nextElementSibling.innerHTML = "Please enter your address details";
        addressDetailsInput.nextElementSibling.style.color = "red";
    } else {
        addressDetailsInput.nextElementSibling.innerHTML = "";
    }

    if (errors.length > 0) {
        event.preventDefault(); 
    }
});
