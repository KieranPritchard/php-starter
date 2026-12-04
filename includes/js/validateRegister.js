"use strict";

// Stores custom rules used for this form
const customRules = {
    // Handles the email
    full_name: (field) => {
        // Gets the value and checks if it is there
        const value = field.value.trim();
        if (!value) {
            return ""
        }

        // require at least two words (first and last name)
        return value.split(/\s+/).length >= 2 ? "" : "Please enter your full name."
    },

    // Handles passswords
    password: (field) => {
        // Gets the value and checks if it is there
        const value = field.value.trim();
        if (!value) {
            return ""
        }

        return value.match(/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/) ? "" : "Please enter a strong password"
    },

    // handles the confirm passwords
    password_confirm: (field, form) => {
        // Extracts the password field
        const password = form.querySelector('[id="password"]')
        
        // Checks if the password is entered
        if (!password) return ""

        // Returns the error if there is any
        return field.value === password.value ? "" : "Passwords must match."
    },
}

// Gets the feedback elements
function getFeedbackElement(field) {
    // Checks sibling first (standard Bootstrap placement), then parent container
    if (field.nextElementSibling?.classList.contains("invalid-feedback")) {
        return field.nextElementSibling;
    }
    return field.parentElement?.querySelector(".invalid-feedback") || null
}

// Functions to validate an indivual field
function validateField(field, form) {
    field.setCustomValidity("");

    // Extracts the custom message
    const key = field.name || field.id;
    const rule = customRules[key];
    const customMessage = rule ? rule(field, form) || "" : ""

    // Checks if there is a custom message already there
    if (customMessage) {
        field.setCustomValidity(customMessage);
    }

    // Checks the field validately
    const valid = field.checkValidity();
    field.classList.toggle("is-valid", valid);
    field.classList.toggle("is-invalid", !valid);

    // Gets the feedback for the field from the function
    const feedback = getFeedbackElement(field);

    // Checks if there is any feedback to be provided
    if (feedback) {
        // Save the original HTML text once so built-in errors can restore or override it
        if (!feedback.dataset.defaultMessage) {
            feedback.dataset.defaultMessage = feedback.textContent.trim()
        }

        // Checks if the fields are valid
        if (valid) {
            feedback.textContent = feedback.dataset.defaultMessage
        } else {
            feedback.textContent =
                customMessage || field.validationMessage || feedback.dataset.defaultMessage
        }
    }

    return valid;
}

// Function to validate the entire field
function validateForm(form) {
    // Gets the fields and the first invalid
    const fields = [...form.querySelectorAll("input, select, textarea")]
    const firstInvalid = fields.find((field) => !validateField(field, form))

    // Checks if there is an invalid and then focuses on it
    if (firstInvalid) {
        firstInvalid.focus()
        return false;
    }

    // Returns true
    return true;
}

// Event listner for checking if the page has loaded
document.addEventListener("DOMContentLoaded", () => {
    // Selects all of the forms that need validation
    document.querySelectorAll(".needs-validation").forEach((form) => {
        // Checks if there are any chances to the input
        form.addEventListener("change", (event) => {
            const field = event.target.closest("input, select, textarea");
            if (field) validateField(field, form);
        });

        // Checks is an iput has been clicked off of
        form.addEventListener("focusout", (event) => {
            const field = event.target.closest("input, select, textarea");
            if (field) validateField(field, form);
        });

        // Checks for if the form is submitted
        form.addEventListener("submit", (event) => {
            if (!validateForm(form)) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add("was-validated");
        });
    });
});
