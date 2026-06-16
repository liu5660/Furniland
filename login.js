document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector('.form');
    const errorContainer = document.getElementById('error-message');

    form.addEventListener('submit', function(e) {
        // Ambil value input
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        
        let errorMessage = "";

        // 1. Validasi Email Kosong
        if (email === "") {
            errorMessage = "Email is required.";
        }
        // 2. Validasi Format Email (Regex sederhana)
        else if (!validateEmail(email)) {
            errorMessage = "Please enter a valid email address.";
        }
        // 3. Validasi Password Kosong
        else if (password === "") {
            errorMessage = "Password is required.";
        }

        // Jika ada error
        if (errorMessage !== "") {
            e.preventDefault(); 
            errorContainer.innerText = errorMessage; 
            
            
            errorContainer.style.color = "red";
            errorContainer.style.textAlign = "center";
            errorContainer.style.fontStyle = "italic";
            errorContainer.style.display = "block";
        }
    });

   
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});