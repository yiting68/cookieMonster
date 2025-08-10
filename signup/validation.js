document.addEventListener("DOMContentLoaded", function() {
      var form = document.querySelector("form");
      var errorDiv = document.createElement("div");
      errorDiv.className = "error-message";
      form.prepend(errorDiv);
    
      form.addEventListener("submit", function(event) {
        var errors = [];
        
        var username = form.querySelector('input[name="username"]').value;
        if (!username) {
          errors.push("Username is required.");
        }
    
        var email = form.querySelector('input[name="email"]').value;
        if (!email || !validateEmail(email)) {
          errors.push("Invalid email address.");
        }
    
        var password = form.querySelector('input[name="password"]').value;
        if (password.length < 6) {
          errors.push("Password must be at least 6 characters long.");
        }
    
        if (errors.length > 0) {
          errorDiv.textContent = errors.join(" ");
          event.preventDefault();
        }
      });
    
      function validateEmail(email) {
        var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
      }
    });
    