document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".developer-card");

    cards.forEach((card, index) => {
        setTimeout(() => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 200);
    });
});
