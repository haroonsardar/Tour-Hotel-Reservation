// assets/js/script.js

document.addEventListener("DOMContentLoaded", function() {
    
    // Add confirmation to all elements with class 'delete-btn'
    let deleteLinks = document.querySelectorAll("a[onclick*='confirm']");
    
    deleteLinks.forEach(function(link) {
        link.addEventListener("click", function(e) {
            // Already handled by inline onclick, but this ensures strict client side check
            if (!confirm("Are you sure you want to perform this action?")) {
                e.preventDefault();
            }
        });
    });

    // Simple Form Validation for Login/Register (making sure fields aren't just spaces)
    let forms = document.querySelectorAll("form");
    
    forms.forEach(function(form) {
        form.addEventListener("submit", function(e) {
            let textInputs = form.querySelectorAll("input[type='text'], textarea");
            for (let i = 0; i < textInputs.length; i++) {
                if (textInputs[i].value.trim() === "") {
                    alert("Please fill out all fields properly. Spaces alone are not allowed.");
                    e.preventDefault();
                    return false;
                }
            }
        });
    });

});