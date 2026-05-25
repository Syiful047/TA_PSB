function toggleText(btn) {
    const wrapper = btn.closest(".gallery-desc-wrapper");
    const short = wrapper.querySelector(".short");
    const full = wrapper.querySelector(".full");
    const btnText = btn.querySelector("span");
    const icon = btn.querySelector("i");

    if (window.getComputedStyle(full).display === "none") {
        full.style.display = "block";
        short.style.display = "none";
        btnText.innerText = "Sembunyikan";
        icon.className = "fas fa-chevron-up";
    } else {
        full.style.display = "none";
        short.style.display = "block";
        btnText.innerText = "Selengkapnya";
        icon.className = "fas fa-chevron-down";
    }
}
