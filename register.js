document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector('.form');
    const errorContainer = document.getElementById('error-message');

    form.addEventListener('submit', function(e) {
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const repassword = document.getElementById('repassword').value;
        const birth = document.getElementById('birth').value;
        
        const genderMale = document.querySelector('input[name="gender"][value="Male"]');
        const genderFemale = document.querySelector('input[name="gender"][value="Female"]');
        
        let errorMessage = "";

        // 1. Validasi Username (4 - 20 Karakter)
        if (username === "" || username.length < 4 || username.length > 20) {
            errorMessage = "Username Must Between 4 - 20 Characters.";
        }
        // 2. Validasi Email (@gmail.com)
        // Regex sederhana untuk format email + pengecekan akhiran @gmail.com
        else if (!validateEmail(email) || !email.endsWith('@gmail.com')) {
            errorMessage = "Email must with @gmail.com.";
        }
        // 3. Validasi Password (Min 8 Karakter)
        else if (password === "" || password.length < 8) {
            errorMessage = "Password Minimun 8 Characters.";
        }
        // 4. Validasi Konfirmasi Password
        else if (password !== repassword) {
            errorMessage = "Password Not Match.";
        }
        // 5. Validasi Gender
        else if (!genderMale.checked && !genderFemale.checked) {
            errorMessage = "Gender Must Choose One.";
        }
        // 6. Validasi Tanggal Lahir (Tidak boleh kosong & tidak boleh hari ini/masa depan)
        else if (birth === "") {
            errorMessage = "Date Not Valid.";
        } else {
            const inputDate = new Date(birth);
            const today = new Date();
            // Set jam ke 00:00:00 agar perbandingan hanya berdasarkan tanggal
            today.setHours(0, 0, 0, 0);

            if (inputDate >= today) {
                errorMessage = "Date Not Valid (Must be in the past).";
            }
        }

        // Jika ada error
        if (errorMessage !== "") {
            e.preventDefault(); // Mencegah form dikirim ke PHP
            errorContainer.innerText = errorMessage; // Tampilkan pesan error
            errorContainer.style.color = "red";
            errorContainer.style.textAlign = "center";
            errorContainer.style.display = "block";
            
            // Scroll ke atas agar user melihat error
            window.scrollTo(0, 0);
        }
    });

    // Helper function untuk validasi format email dasar
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});