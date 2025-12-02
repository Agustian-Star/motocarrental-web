// Validasi Form Login
function validateLoginForm() {
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;

    // Validasi email menggunakan regex
    var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(email)) {
        alert("Masukkan email yang valid.");
        return false;
    }

    // Validasi password minimal 6 karakter
    if (password.length < 6) {
        alert("Password harus memiliki setidaknya 6 karakter.");
        return false;
    }

    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    var dropdown = document.querySelector('.dropdown-toggle');
    var dropdownContent = document.querySelector('.dropdown-content');

    dropdown.addEventListener('click', function(event) {
        event.preventDefault();
        dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
    });

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.dropdown-toggle')) {
            if (dropdownContent.style.display === 'block') {
                dropdownContent.style.display = 'none';
            }
        }
    }
});
// Validasi Form Registrasi
function validateRegisterForm() {
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;
    var confirm_password = document.getElementById("confirm_password").value;

    // Validasi email menggunakan regex
    var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(email)) {
        alert("Masukkan email yang valid.");
        return false;
    }

    // Validasi password minimal 6 karakter
    if (password.length < 6) {
        alert("Password harus memiliki setidaknya 6 karakter.");
        return false;
    }

    // Validasi konfirmasi password
    if (password !== confirm_password) {
        alert("Konfirmasi password tidak cocok.");
        return false;
    }

    return true;
}

// Event Listener untuk setiap input
const inputs = document.querySelectorAll(".input-field");
inputs.forEach((inp) => {
    inp.addEventListener("focus", () => {
        inp.classList.add("active");
    });
    inp.addEventListener("blur", () => {
        if (inp.value != "") return;
        inp.classList.remove("active");
    });
});

// Event Listener untuk toggle mode sign-in/sign-up
const toggle_btn = document.querySelectorAll(".toggle");
const main = document.querySelector("main");
toggle_btn.forEach((btn) => {
    btn.addEventListener("click", () => {
        main.classList.toggle("sign-up-mode");
    });
});

// Fungsi untuk menggeser slider
function moveSlider() {
    let index = this.dataset.value;

    let currentImage = document.querySelector(`.img-${index}`);
    const images = document.querySelectorAll(".image");
    images.forEach((img) => img.classList.remove("show"));
    currentImage.classList.add("show");

    const textSlider = document.querySelector(".text-group");
    textSlider.style.transform = `translateY(${-(index - 1) * 2.2}rem)`;

    const bullets = document.querySelectorAll(".bullets span");
    bullets.forEach((bull) => bull.classList.remove("active"));
    this.classList.add("active");
}

// Event Listener untuk setiap bullet slider
const bullets = document.querySelectorAll(".bullets span");
bullets.forEach((bullet) => {
    bullet.addEventListener("click", moveSlider);
});
