<script>
    // Toggle dark mode functionality
    function updateDarkModeButtons(isDark) {
        const icon = isDark ? '☀️' : '🌙';
        const toggleButton = document.getElementById('darkModeToggle');
        const toggleButtonDesktop = document.getElementById('darkModeToggleDesktop');

        [toggleButton, toggleButtonDesktop].forEach(function (button) {
            if (!button) {
                return;
            }
            button.innerHTML = `<span aria-hidden="true">${icon}</span>`;
            button.setAttribute('aria-pressed', String(isDark));
        });
    }

    function toggleDarkMode() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('darkMode', String(isDark));
        updateDarkModeButtons(isDark);
    }

    // Toggle mobile menu functionality
    function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        const menuToggle = document.getElementById('mobileMenuToggle');
        if (!mobileMenu || !menuToggle) {
            return;
        }

        const isHidden = mobileMenu.classList.toggle('hidden');
        menuToggle.setAttribute('aria-expanded', String(!isHidden));

        // Cambiar el icono del botón
        if (isHidden) {
            menuToggle.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            `;
        } else {
            menuToggle.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            `;
        }
    }

    // Check for saved dark mode preference
    document.addEventListener('DOMContentLoaded', function () {
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
            updateDarkModeButtons(true);
        }

        // Configurar los botones
        const toggleButton = document.getElementById('darkModeToggle');
        const toggleButtonDesktop = document.getElementById('darkModeToggleDesktop');
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        if (toggleButton) toggleButton.onclick = toggleDarkMode;
        if (toggleButtonDesktop) toggleButtonDesktop.onclick = toggleDarkMode;
        if (mobileMenuToggle) mobileMenuToggle.onclick = toggleMobileMenu;
    });
</script>
