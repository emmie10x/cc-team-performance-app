import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.getElementById('appSidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (!sidebar) {
        return;
    }

    const STORAGE_KEY = 'cc_sidebar_collapsed';

    // Restore the user's previous sidebar state.
    const savedState = localStorage.getItem(STORAGE_KEY);

    if (savedState === 'true') {
        document.body.classList.add('sidebar-collapsed');
    } else {
        document.body.classList.remove('sidebar-collapsed');
    }

    // Collapse / expand button.
    if (sidebarToggle) {

        sidebarToggle.addEventListener('click', (event) => {

            event.preventDefault();

            document.body.classList.toggle('sidebar-collapsed');

            const isCollapsed =
                document.body.classList.contains('sidebar-collapsed');

            localStorage.setItem(
                STORAGE_KEY,
                isCollapsed ? 'true' : 'false'
            );

            sidebarToggle.setAttribute(
                'aria-label',
                isCollapsed
                    ? 'Expand sidebar'
                    : 'Collapse sidebar'
            );

            sidebarToggle.setAttribute(
                'title',
                isCollapsed
                    ? 'Expand sidebar'
                    : 'Collapse sidebar'
            );
        });
    }

});