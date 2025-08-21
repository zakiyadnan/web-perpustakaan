// assets/main.js

document.addEventListener("DOMContentLoaded", function () {
    // Konfirmasi sebelum hapus data
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                e.preventDefault();
            }
        });
    });

    // Highlight active link di sidebar
    const currentPage = location.pathname.split("/").pop();
    document.querySelectorAll('.list-group-item').forEach(item => {
        if (item.getAttribute("href").includes(currentPage)) {
            item.classList.add("active");
        }
    });
});
