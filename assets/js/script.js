
const toggleButton = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const mainContent = document.querySelector('.main-content');

if (toggleButton) {
    toggleButton.addEventListener('click', function () {

        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('show');
        } else {
            sidebar.classList.toggle('hide');
            mainContent.classList.toggle('expand');
        }

    });
}

// Konfirmasi sebelum menghapus barang
document.querySelectorAll('.delete-form').forEach(function(form) {

    form.addEventListener('submit', function(event) {

        const yakin = confirm(
            'Apakah kamu yakin ingin menghapus barang ini?'
        );

        if (!yakin) {
            event.preventDefault();
        }

    });

});
