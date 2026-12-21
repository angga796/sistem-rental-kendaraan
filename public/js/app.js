(function () {
    // Konfirmasi sebelum aksi berbahaya
    document.addEventListener('submit', function (e) {
        var pesan = e.target.getAttribute('data-konfirm');
        if (pesan && !window.confirm(pesan)) {
            e.preventDefault();
        }
    });

    // Menu samping pada layar kecil
    var tombol = document.getElementById('tombol-menu');
    var menuSamping = document.getElementById('menu-samping');
    var latarMenu = document.querySelector('.menu-latar');
    if (tombol) {
        tombol.addEventListener('click', function () {
            var terbuka = document.body.classList.toggle('menu-buka');
            tombol.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
            tombol.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
        });

        function tutupMenu() {
            document.body.classList.remove('menu-buka');
            tombol.setAttribute('aria-expanded', 'false');
            tombol.setAttribute('aria-label', 'Buka menu');
        }

        if (latarMenu) latarMenu.addEventListener('click', tutupMenu);
        if (menuSamping) {
            menuSamping.addEventListener('click', function (e) {
                if (e.target.closest('a')) tutupMenu();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') tutupMenu();
        });
    }

    // Format rupiah
    window.rupiah = function (angka) {
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };
})();
