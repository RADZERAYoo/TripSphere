
// Mobile navigation
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
        navLinks.classList.toggle("show");
    });

    navLinks.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
            navLinks.classList.remove("show");
        });
    });
}

// Destination search
const searchInput = document.getElementById("destinationSearch");
const destinationCards = document.querySelectorAll(".destination-card");
const noResults = document.getElementById("noResults");

if (searchInput) {
    searchInput.addEventListener("input", () => {
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        destinationCards.forEach(card => {
            const searchableText = card.dataset.search || "";
            const matches = searchableText.includes(searchTerm);

            card.style.display = matches ? "" : "none";

            if (matches) {
                visibleCount++;
            }
        });

        if (noResults) {
            noResults.hidden = visibleCount !== 0;
        }
    });
}

// Favorite button visual interaction
document.querySelectorAll(".favorite-btn").forEach(button => {
    button.addEventListener("click", () => {
        button.classList.toggle("is-favorite");
        button.textContent = button.classList.contains("is-favorite")
            ? "♥"
            : "♡";
    });
});
