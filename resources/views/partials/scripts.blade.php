<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebarToggle = document.getElementById('adminSidebarToggle');
        const sidebar = document.getElementById('adminSidebar');

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function () {
                const isHidden = sidebar.classList.toggle('hidden');
                sidebarToggle.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        const userMenuToggle = document.getElementById('userMenuToggle');
        const userMenuDropdown = document.getElementById('userMenuDropdown');

        if (userMenuToggle && userMenuDropdown) {
            userMenuToggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const isHidden = userMenuDropdown.classList.toggle('hidden');
                userMenuToggle.setAttribute('aria-expanded', String(!isHidden));
            });

            document.addEventListener('click', function (event) {
                if (!userMenuDropdown.contains(event.target) && !userMenuToggle.contains(event.target)) {
                    userMenuDropdown.classList.add('hidden');
                    userMenuToggle.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    userMenuDropdown.classList.add('hidden');
                    userMenuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>
