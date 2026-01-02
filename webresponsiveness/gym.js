// ======================
// LOGIN POPUP
// ======================
const loginBtn = document.getElementById("loginBtn");
const popup = document.querySelector(".popup");
const closePopup = document.querySelector(".closePopup");

if (loginBtn && popup && closePopup) {
    loginBtn.addEventListener("click", () => {
        popup.classList.add("active");
    });

    closePopup.addEventListener("click", () => {
        popup.classList.remove("active");
    });

    // Close popup when clicking outside
    popup.addEventListener("click", (e) => {
        if (e.target.classList.contains("popup")) {
            popup.classList.remove("active");
        }
    });
}

// ======================
// SMOOTH FADE-IN ON SCROLL
// ======================
const faders = document.querySelectorAll(".fade-section");

const scrollObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("show");
                scrollObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.2 }
);

faders.forEach((el) => scrollObserver.observe(el));


// ======================
// GALLERY LIGHTBOX
// ======================
function openLightbox(img) {
    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.getElementById("lightbox-img");

    if (lightbox && lightboxImg) {
        lightboxImg.src = img.src;
        lightbox.classList.add("active");
    }
}

function closeLightbox() {
    const lightbox = document.getElementById("lightbox");
    if (lightbox) lightbox.classList.remove("active");
}


// ======================
// VIDEO PLAYER PER CARD
// ======================
function playVideo(card, videoSrc) {
    if (!card || !videoSrc) return;

    // Remove previously added video
    card.querySelectorAll("video").forEach((v) => v.remove());

    // Create video
    const video = document.createElement("video");
    video.src = videoSrc;
    video.controls = true;
    video.autoplay = true;
    video.classList.add("card-video");

    // Append
    card.appendChild(video);
}


// ======================
// OPTIONAL: GLOBAL SMOOTH SCROLL
// ======================
document.querySelectorAll("a[href^='#']").forEach((link) => {
    link.addEventListener("click", function (e) {
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            e.preventDefault();
            window.scrollTo({
                top: target.offsetTop - 60,
                behavior: "smooth"
            });
        }
    });
});
