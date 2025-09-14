document.addEventListener("DOMContentLoaded", () => {
    console.log("Main-Skript geladen…");

    const basePath = window.basePath || '';

    initChatForm(basePath);
    initLogout(basePath);
    initChatInteractions(basePath);
    initImageUpload();
    initRegistrationForm(basePath);
    initPostPopup();
    makePopupDraggable();

    // === Login-Modal automatisch anzeigen, falls nötig ===
    if (window.showModal === "login") {
        const loginModalEl = document.getElementById("loginModal");
        if (loginModalEl) {
            const loginModal = new bootstrap.Modal(loginModalEl);
            loginModal.show();
        }
    }
});

// === Chat absenden ===
function initChatForm(basePath) {
    const chatForm = document.getElementById("chatForm");
    if (!chatForm) return;

    chatForm.addEventListener("submit", e => {
        e.preventDefault();
        const formData = new FormData(chatForm);

        fetch(basePath + "/send_message.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                chatForm.reset();
                document.getElementById("postPopup").style.display = "none";
                location.reload();
            } else {
                showError("Fehler: " + data.message);
            }
        })
        .catch(err => console.error("Fehler beim Senden:", err));
    });
}

// === Logout-Button ===
function initLogout(basePath) {
    const logoutButton = document.getElementById("logout");
    if (!logoutButton) return;

    logoutButton.addEventListener("click", () => {
        window.location.href = basePath + "/logout.php";
    });
}

// === Chat-Interaktionen (Like, Edit, Delete) ===
function initChatInteractions(basePath) {
    const chatBox = document.getElementById("chatBox");
    if (!chatBox) return;

    chatBox.addEventListener("click", e => {
        let target = e.target;

        if (target.closest(".like-button")) {
            target = target.closest(".like-button");
            const id = target.dataset.id;
            if (id) likeMessage(id, target, basePath);
        }

        if (target.closest(".edit-button")) {
            target = target.closest(".edit-button");
            const id = target.dataset.id;
            if (id) editMessage(id, target, basePath);
        }

        if (target.closest(".delete-button")) {
            target = target.closest(".delete-button");
            const id = target.dataset.id;
            if (id) deleteMessage(id, basePath);
        }
    });
}

// === Like / Dislike mit Herz-Animation ===
function likeMessage(id, button, basePath) {
    fetch(`${basePath}/message_action.php`, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        credentials: "include", // Session-Cookie mitsenden
        body: `action=like&messageId=${encodeURIComponent(id)}`
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) return showError("Fehler: " + data.message);

        // Zähler updaten
        const count = button.querySelector(".like-count");
        count.textContent = data.likeCount;

        // ❤️ Herz-Animation: 5 Herzen erzeugen
        for (let i = 0; i < 5; i++) {
            const heart = document.createElement("span");
            heart.className = "heart-float";
            heart.textContent = "❤️";

            // Zufällige horizontale Start-Position (zwischen 20% und 80% der Button-Breite)
            const btnWidth = button.clientWidth;
            heart.style.left = `${btnWidth * (0.2 + Math.random() * 0.6)}px`;
            heart.style.top  = `0px`;

            button.appendChild(heart);
            heart.addEventListener("animationend", () => heart.remove(), { once: true });
        }
    })
    .catch(err => {
        console.error("Like-Fehler:", err);
        showError("Netzwerkfehler beim Liken.");
    });
}


// === Nachricht editieren ===
function editMessage(id, button, basePath) {
    const msgElem    = document.querySelector(`.chat-message[data-message-id="${id}"]`);
    const contentEl  = msgElem.querySelector(".chat-content");
    const original   = contentEl.textContent;

    // Eingabefeld kreieren
    const input = document.createElement("input");
    input.type  = "text";
    input.value = original;
    input.classList.add("form-control");
    contentEl.replaceWith(input);

    // Speichern-Button
    let saveBtn = msgElem.querySelector(".save-button");
    if (!saveBtn) {
        saveBtn = document.createElement("button");
        saveBtn.className = "btn btn-success btn-sm save-button ms-2";
        saveBtn.textContent = "💾 Speichern";
        msgElem.querySelector(".message-actions").appendChild(saveBtn);
    }

    saveBtn.addEventListener("click", () => {
        const neu = input.value.trim();
        if (!neu) return showError("Nachricht darf nicht leer sein.");

        // Edit-Request
        fetch(`${basePath}/message_action.php`, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            credentials: "include",
            body: `action=edit&messageId=${encodeURIComponent(id)}&content=${encodeURIComponent(neu)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const span = document.createElement("span");
                span.className   = "chat-content";
                span.textContent = neu;
                input.replaceWith(span);
                saveBtn.remove();
            } else {
                showError("Fehler beim Speichern: " + (data.message || ""));
            }
        })
        .catch(err => {
            console.error("Fehler beim Editieren:", err);
            showError("Netzwerkfehler beim Speichern.");
        });
    });
}

// === Nachricht löschen ===
function deleteMessage(id, basePath) {
    if (!confirm("Nachricht wirklich löschen?")) return;

    fetch(`${basePath}/message_action.php`, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        credentials: "include",
        body: `action=delete&messageId=${encodeURIComponent(id)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const elem = document.querySelector(`.chat-message[data-message-id="${id}"]`);
            if (elem) elem.remove();
        } else {
            showError("Fehler beim Löschen: " + (data.message || ""));
        }
    })
    .catch(err => {
        console.error("Fehler beim Löschen:", err);
        showError("Netzwerkfehler beim Löschen.");
    });
}

// === Bild-/Video-Vorschau im Post-Popup ===
function initImageUpload() {
    const fileInput = document.getElementById("postMedia");
    const preview   = document.getElementById("previewImage");
    if (!fileInput || !preview) return;

    fileInput.addEventListener("change", () => {
        const file = fileInput.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = e => {
            if (file.type.startsWith("video/")) {
                const video = document.createElement("video");
                video.src      = e.target.result;
                video.controls = true;
                video.style.maxWidth     = "100%";
                video.style.borderRadius = "6px";
                preview.replaceWith(video);
            } else {
                preview.src           = e.target.result;
                preview.style.display = "block";
            }
        };
        reader.readAsDataURL(file);
    });
}

// === Registrierung im Modal ===
function initRegistrationForm(basePath) {
    const form = document.querySelector("#registerModal form");
    if (!form) return;

    form.addEventListener("submit", e => {
        e.preventDefault();
        const formData = new FormData(form);

        fetch(basePath + "/register.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Registrierung erfolgreich. Jetzt anmelden.");
                bootstrap.Modal.getInstance(document.getElementById("registerModal")).hide();
                new bootstrap.Modal(document.getElementById("loginModal")).show();
            } else {
                showError("Fehler: " + data.error);
            }
        })
        .catch(err => console.error("Fehler bei Registrierung:", err));
    });
}

// === Beitrag-Popup öffnen/schliessen ===
function initPostPopup() {
    const openBtn   = document.getElementById("openPostPopup");
    const popup     = document.getElementById("postPopup");
    const closeBtn  = document.getElementById("closePostPopup");
    if (!openBtn || !popup || !closeBtn) return;

    openBtn.addEventListener("click", () => {
        popup.classList.add("show");
        popup.style.display = "block";
    });
    closeBtn.addEventListener("click", () => {
        popup.classList.remove("show");
        popup.style.display = "none";
    });
}

// === Popup draggable machen ===
function makePopupDraggable() {
    const popup  = document.getElementById("postPopup");
    const header = document.getElementById("popupHeader");
    if (!popup || !header) return;

    let dragging = false, offsetX = 0, offsetY = 0;
    header.addEventListener("mousedown", e => {
        dragging = true;
        offsetX  = e.clientX - popup.offsetLeft;
        offsetY  = e.clientY - popup.offsetTop;
    });
    document.addEventListener("mousemove", e => {
        if (dragging) {
            popup.style.position = "absolute";
            popup.style.left     = `${e.clientX - offsetX}px`;
            popup.style.top      = `${e.clientY - offsetY}px`;
        }
    });
    document.addEventListener("mouseup", () => dragging = false);
}

// === Bootstrap-Fehlermodal anzeigen ===
function showError(message) {
    const errorModal = document.createElement("div");
    errorModal.innerHTML = `
    <div class="modal fade" id="errorModal" tabindex="-1">
      <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Fehler</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">${message}</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schliessen</button>
        </div>
      </div></div>
    </div>`;
    document.body.appendChild(errorModal);
    new bootstrap.Modal(document.getElementById("errorModal")).show();
}
