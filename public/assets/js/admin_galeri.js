// ======================================================
// EDIT GALERI
// ======================================================
function editGaleri(id) {
    console.log("Fetching data for ID:", id);

    fetch(`/admin/galeri/${id}/edit`)
        .then((response) => {
            if (!response.ok) {
                throw new Error("Gagal mengambil data dari server");
            }
            return response.json();
        })
        .then((data) => {
            // isi form edit
            document.getElementById("edit_judul").value = data.judul;
            document.getElementById("edit_deskripsi").value = data.deskripsi;

            // set action form
            document.getElementById("formEditGaleri").action =
                `/admin/galeri/${id}`;

            // tampil modal
            document.getElementById("modalEdit").style.display = "flex";
        })
        .catch((error) => {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: error.message,
            });
        });
}

// ======================================================
// CLOSE MODAL
// ======================================================
function closeModal() {
    document.getElementById("modalEdit").style.display = "none";
}

// ======================================================
// CLOSE MODAL CLICK OUTSIDE
// ======================================================
window.addEventListener("click", function (event) {
    const modal = document.getElementById("modalEdit");
    if (event.target === modal) {
        closeModal();
    }
});

// ======================================================
// HAPUS GALERI
// ======================================================
function hapusGaleri(id) {
    Swal.fire({
        title: "Yakin ingin menghapus?",
        text: "Data galeri akan dihapus permanen!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#9ca3af",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal",
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`form-hapus-${id}`).submit();
        }
    });
}

// ======================================================
// LOAD MORE GALERI
// ======================================================
document.addEventListener("DOMContentLoaded", function () {
    const loadMoreBtn = document.getElementById("loadMoreBtn");
    if (!loadMoreBtn) return;

    loadMoreBtn.addEventListener("click", function () {
        let page = parseInt(this.dataset.page);

        // loading state
        loadMoreBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Memuat...`;
        loadMoreBtn.disabled = true;

        fetch(`?page=${page}`)
            .then((response) => {
                if (!response.ok) {
                    throw new Error("Gagal memuat data");
                }
                return response.text();
            })
            .then((data) => {
                const parser = new DOMParser();
                const html = parser.parseFromString(data, "text/html");
                const newRows = html.querySelector("#galeriTable");

                // cek data baru
                if (newRows) {
                    document
                        .querySelector("#galeriTable")
                        .insertAdjacentHTML("beforeend", newRows.innerHTML);
                }

                // update page
                page++;
                loadMoreBtn.dataset.page = page;

                // cek tombol loadmore di halaman berikutnya
                const nextLoadMore = html.querySelector("#loadMoreBtn");
                if (!nextLoadMore) {
                    loadMoreBtn.remove();
                } else {
                    // reset button
                    loadMoreBtn.innerHTML = `Muat Lebih Banyak`;
                    loadMoreBtn.disabled = false;
                }
            })
            .catch((error) => {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: error.message,
                });
                loadMoreBtn.innerHTML = `Muat Lebih Banyak`;
                loadMoreBtn.disabled = false;
            });
    });
});
