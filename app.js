// assets/js/app.js

document.addEventListener("DOMContentLoaded", function () {

    // ==========================
    // 1. KONFIRMASI HAPUS
    // ==========================
    // Tambahkan class .js-confirm-delete di tombol/anchor Hapus
    const deleteButtons = document.querySelectorAll(".js-confirm-delete");

    deleteButtons.forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            const item = btn.getAttribute("data-item") || "data ini";
            const ok = confirm("Yakin ingin menghapus " + item + " ?");
            if (!ok) {
                e.preventDefault();
            }
        });
    });


    // ==========================
    // 2. KONFIRMASI LOGOUT
    // ==========================
    // Tambahkan id="btn-logout" di tombol Keluar (kalau mau pakai)
    const logoutBtn = document.getElementById("btn-logout");

    if (logoutBtn) {
        logoutBtn.addEventListener("click", function (e) {
            const ok = confirm("Yakin ingin keluar dari sistem?");
            if (!ok) {
                e.preventDefault();
            }
        });
    }


    // ==========================
    // 3. VALIDASI FORM SEDERHANA
    // ==========================
    // Tambahkan class .need-validation di <form> yang ingin dicek
    const forms = document.querySelectorAll("form.need-validation");

    forms.forEach(function (form) {
        form.addEventListener("submit", function (e) {
            let valid = true;

            // reset error lama
            form.querySelectorAll(".input-error").forEach(function (el) {
                el.classList.remove("input-error");
            });

            const requiredInputs = form.querySelectorAll("[required]");

            requiredInputs.forEach(function (input) {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add("input-error");
                }
            });

            if (!valid) {
                e.preventDefault();
                alert("Masih ada field yang wajib diisi. Mohon lengkapi dulu.");
            }
        });
    });


    // ==========================
    // 4. MODAL (UMUM)
    // ==========================
    // Struktur yang dipakai:
    // tombol buka:  data-modal-target="#idModal"
    // tombol tutup: data-modal-close
    // modal:        <div id="idModal" class="modal-backdrop">...</div>
    const modalOpeners = document.querySelectorAll("[data-modal-target]");
    const modalClosers = document.querySelectorAll("[data-modal-close]");

    modalOpeners.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const targetSelector = btn.getAttribute("data-modal-target");
            const modal = document.querySelector(targetSelector);
            if (modal) {
                modal.style.display = "flex";
            }
        });
    });

    modalClosers.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const modal = btn.closest(".modal-backdrop");
            if (modal) {
                modal.style.display = "none";
            }
        });
    });

    // klik di luar modal-card untuk menutup
    document.querySelectorAll(".modal-backdrop").forEach(function (backdrop) {
        backdrop.addEventListener("click", function (e) {
            if (e.target === backdrop) {
                backdrop.style.display = "none";
            }
        });
    });
});
