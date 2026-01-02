document.addEventListener("DOMContentLoaded", () => {
    const params = new URLSearchParams(window.location.search);
    const status = params.get("status");
    const toast = document.getElementById("toast");

    if (!status || !toast) return;

    // RESET state
    toast.classList.remove("success", "error");
    toast.style.opacity = "0";
    toast.style.transform = "translateY(50px)";

    if (status === "success") {
        toast.textContent = "✅ Message sent successfully!";
        toast.classList.add("success");
    } 
    else if (status === "error") {
        toast.textContent = "❌ Failed to send message. Please try again.";
        toast.classList.add("error");
    } 
    else {
        return;
    }

    // show toast
    requestAnimationFrame(() => {
        toast.style.opacity = "1";
        toast.style.transform = "translateY(0)";
    });

    // auto hide
    setTimeout(() => {
        toast.style.opacity = "0";
        toast.style.transform = "translateY(50px)";
    }, 3000);

    // clean URL
    setTimeout(() => {
        window.history.replaceState({}, document.title, "contact.html");
    }, 3500);
});
