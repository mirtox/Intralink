document.addEventListener("DOMContentLoaded", function () {
    console.log("✅ Cookie-Skript geladen...");

    const cookieBannerElement = document.getElementById("cookieBanner");
    const acceptCookiesButton = document.getElementById("acceptCookies");
    const mainContent = document.getElementById("mainContent");
    const cookieConsent = localStorage.getItem("cookieConsent");

    // ===============================
    // 🚫 Noch keine Zustimmung? Zeige Banner
    // ===============================
    if (!cookieConsent) {
        console.log("⚠️ Keine Cookie-Zustimmung gefunden – Banner anzeigen.");
        cookieBannerElement.classList.add("show");
        cookieBannerElement.style.display = "block";

        if (mainContent) {
            mainContent.classList.add("blur-background");
        }
    } else {
        console.log("✅ Zustimmung schon vorhanden – Banner ausblenden.");
        cookieBannerElement.style.display = "none";
        checkLoginStatus(); // Erst NACH Zustimmung prüfen
    }

    // ===============================
    // ✅ Akzeptieren-Button
    // ===============================
    if (acceptCookiesButton) {
        acceptCookiesButton.addEventListener("click", function () {
            console.log("✅ Cookies akzeptiert.");
            localStorage.setItem("cookieConsent", "accepted");

            cookieBannerElement.classList.remove("show");
            cookieBannerElement.style.display = "none";

            if (mainContent) {
                mainContent.classList.remove("blur-background");
            }

            checkLoginStatus(); // Jetzt Login prüfen
        });
    } else {
        console.error("❌ Button #acceptCookies nicht gefunden.");
    }

    // ===============================
    // 🔐 Login/Registrierung anzeigen (wenn gesetzt)
    // ===============================
    function checkLoginStatus() {
        if (typeof showModal !== "undefined" && showModal) {
            if (showModal === "login") {
                console.log("🔐 Login-Popup anzeigen...");
                const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            } else if (showModal === "register") {
                console.log("📝 Registrierungs-Popup anzeigen...");
                const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
                registerModal.show();
            } else {
                console.log("ℹ️ Kein gültiges Modal gesetzt:", showModal);
            }
        }
    }
});
