(function () {
    'use strict';

    const toggleBtn = document.getElementById('adminSidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
        document.addEventListener('click', function (e) {
            if (window.innerWidth < 992 && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }

    document.querySelectorAll('.jsg-confirm-delete').forEach(function (el) {
        el.addEventListener('submit', function (e) {
            const msg = el.dataset.confirm || 'Are you sure you want to delete this item? This action cannot be undone.';
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });
})();
