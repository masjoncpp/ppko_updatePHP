</div>
</div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        // Fungsi untuk membuka/menutup sidebar
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        // Event Klik Tombol Burger
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleSidebar();
            });
        }

        // Event Klik Overlay (Menutup menu saat area gelap diklik)
        if (overlay) {
            overlay.addEventListener('click', function () {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }
    });
</script>

<script src="<?= BASE_URL ?>assets/js/script.js"></script>

<script>
    // Auto Logout 3 Menit (180.000 ms)
    (function () {
        let time;
        const logoutUrl = "<?= BASE_URL ?>admin/logout.php";
        const timeoutDuration = 180000; // 3 menit

        function resetTimer() {
            clearTimeout(time);
            time = setTimeout(logout, timeoutDuration);
        }

        function logout() {
            Swal.fire({
                title: 'Sesi Habis',
                text: 'Anda tidak aktif selama 3 menit. Silakan login kembali.',
                icon: 'warning',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = logoutUrl;
            });
        }

        // Event listener untuk aktivitas user
        const events = ['mousemove', 'keypress', 'click', 'scroll', 'touchstart'];
        events.forEach(event => {
            document.addEventListener(event, resetTimer, true);
        });

        resetTimer();
    })();
    // Splash Screen Hide
    window.addEventListener('load', function() {
        const loader = document.getElementById('pageLoader');
        if (loader) {
            // Sedikit delay agar animasi terlihat smooth
            setTimeout(function() {
                loader.style.opacity = '0';
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500); // Sesuaikan dengan durasi transition CSS
            }, 800);
        }
    });
</script>
</body>

</html>