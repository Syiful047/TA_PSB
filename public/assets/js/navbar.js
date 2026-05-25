document.addEventListener("DOMContentLoaded", function () {
    const navMenu = document.getElementById("mainNav");
    const dropdowns = document.querySelectorAll(".dropdown");
    const loader = document.getElementById("page-loader");

    // =========================
    // HERO VIDEO OPTIMIZATION
    // =========================
    const isMobile = window.innerWidth <= 768;
    const heroVideo = document.getElementById("heroVideo");

    /*
    MOBILE:
    hapus video total agar tidak di-download
    */
    if (isMobile) {
        if (heroVideo) {
            heroVideo.remove();
        }
    } else {
        /*
        DESKTOP:
        baru load video
        */
        if (heroVideo) {
            const source = document.createElement("source");
            source.src = "/assets/img/myvideo.mp4";
            source.type = "video/mp4";
            heroVideo.appendChild(source);
            heroVideo.load();
        }
    }

    // =========================
    // TOGGLE MENU MOBILE
    // =========================
    window.toggleMenu = function () {
        if (navMenu) {
            navMenu.classList.toggle("show");
            const toggleBtn = document.querySelector(".menu-toggle");
            const icon = toggleBtn.querySelector("i");

            // ubah icon
            if (navMenu.classList.contains("show")) {
                icon.classList.remove("fa-bars");
                icon.classList.add("fa-xmark");
            } else {
                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");
            }
        }
    };

    // =========================
    // CLOSE MENU WHEN CLICK OUTSIDE
    // =========================
    document.addEventListener("click", function (e) {
        const toggleBtn = document.querySelector(".menu-toggle");

        // jika menu terbuka
        if (navMenu && navMenu.classList.contains("show")) {
            // klik di luar menu & tombol
            if (!navMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
                // tutup menu
                navMenu.classList.remove("show");
                // reset icon
                const icon = toggleBtn.querySelector("i");
                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");
            }
        }
    });

    // =========================
    // DROPDOWN MOBILE
    // =========================
    dropdowns.forEach((dropdown) => {
        const trigger = dropdown.querySelector("a");
        const submenu = dropdown.querySelector(".submenu");

        if (trigger && submenu) {
            trigger.addEventListener("click", function (e) {
                // hanya mobile
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    submenu.classList.toggle("show-submenu");
                    dropdown.classList.toggle("active");
                }
            });
        }
    });

    // =========================
    // PAGE LOADER
    // =========================
    if (loader) {
        /*tampil loader saat refresh*/
        loader.classList.add("show");

        /*sembunyikan setelah halaman selesai load*/
        window.addEventListener("load", function () {
            setTimeout(() => {
                loader.classList.add("hide");

                // aktifkan scroll lagi
                document.body.style.overflow = "";

                // aktifkan klik lagi
                document.body.style.pointerEvents = "";
                setTimeout(() => {
                    loader.classList.remove("show");
                    loader.style.display = "none";
                }, 450);
            }, 500);
        });

        /*
        loader saat pindah halaman
        */
        document.querySelectorAll("a").forEach((link) => {
            const href = link.getAttribute("href");
            const disableLoader = link.classList.contains("no-loader");

            /*
            abaikan:
            - #
            - javascript
            - target blank
            - no-loader
            */
            if (
                href &&
                href !== "#" &&
                !href.startsWith("javascript") &&
                link.target !== "_blank" &&
                !disableLoader
            ) {
                link.addEventListener("click", function () {
                    // tampilkan loader
                    loader.style.display = "flex";
                    loader.classList.remove("hide");
                    loader.classList.add("show");

                    // lock scroll
                    document.body.style.overflow = "hidden";

                    // cegah klik
                    document.body.style.pointerEvents = "none";
                });
            }
        });
    }
});
