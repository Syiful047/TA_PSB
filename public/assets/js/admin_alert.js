function showSuccess(message) {
    if (!message) return;

    Swal.fire({
        icon: "success",
        title: "Berhasil!",
        text: message,
        timer: 2000,
        showConfirmButton: false,
    });
}

function hapusPendaftar(id) {
    Swal.fire({
        title: "Yakin?",
        text: "Data pendaftar akan dihapus!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#aaa",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal",
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById("form-hapus-" + id).submit();
        }
    });
}