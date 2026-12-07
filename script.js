const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

if (menuToggle) {
    menuToggle.addEventListener("click", function () {
        navMenu.classList.toggle("active");
    });
}

const navLinks = document.querySelectorAll(".nav-menu a");

navLinks.forEach(function (link) {
    link.addEventListener("click", function () {
        navMenu.classList.remove("active");
    });
});

function filterShops(category) {

    const shops = document.querySelectorAll(".shop-item");

    shops.forEach(function (shop) {

        if (category === "all" || shop.classList.contains(category)) {
            shop.style.display = "block";
        } else {
            shop.style.display = "none";
        }

    });
}

function validateForm() {

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const message = document.getElementById("message").value.trim();

    if (name === "" || email === "" || subject === "" || message === "") {
        alert("Please fill all fields.");
        return false;
    }

    alert("Thank you! Your message has been submitted.");

    return false;
}