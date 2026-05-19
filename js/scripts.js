/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
//
// Scripts
//

window.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const sidebarToggle = body.querySelector('#sidebarToggle');
    const overlay = document.getElementById('mobileSidenavOverlay');
    const layout = document.getElementById('layoutSidenav');
    const nav = document.getElementById('layoutSidenav_nav');
    const sidebarLinks = Array.from(document.querySelectorAll('#layoutSidenav_nav .nav-link'));
    const supportsPointerEvents = 'PointerEvent' in window;

    const isMobileViewport = () => window.innerWidth < 992;
    const isSidebarOpen = () => body.classList.contains('sb-sidenav-toggled');

    const syncSidebarState = () => {
        const mobileNavOpen = isMobileViewport() && isSidebarOpen();

        body.classList.toggle('mobile-nav-open', mobileNavOpen);

        if (overlay) {
            overlay.hidden = !mobileNavOpen;
            overlay.setAttribute('aria-hidden', mobileNavOpen ? 'false' : 'true');
        }
    };

    const closeSidebar = () => {
        if (!isSidebarOpen()) {
            syncSidebarState();
            return;
        }

        body.classList.remove('sb-sidenav-toggled');
        localStorage.setItem('sb|sidebar-toggle', 'false');
        syncSidebarState();
    };

    const toggleSidebar = () => {
        body.classList.toggle('sb-sidenav-toggled');
        localStorage.setItem('sb|sidebar-toggle', body.classList.contains('sb-sidenav-toggled'));
        syncSidebarState();
    };

    const shouldIgnoreOutsideTap = (target) => {
        if (!target) {
            return false;
        }

        if (nav && nav.contains(target)) {
            return true;
        }

        if (sidebarToggle && sidebarToggle.contains(target)) {
            return true;
        }

        const bootstrapBackdrop = target.closest('.modal, .modal-backdrop, .offcanvas, .offcanvas-backdrop, .dropdown-menu, .dropdown-toggle');
        return Boolean(bootstrapBackdrop);
    };

    const handleOutsideInteraction = (event) => {
        if (!isMobileViewport() || !isSidebarOpen()) {
            return;
        }

        if (shouldIgnoreOutsideTap(event.target)) {
            return;
        }

        closeSidebar();
    };

    if (overlay) {
        const overlayCloseHandler = (event) => {
            event.preventDefault();
            event.stopPropagation();
            closeSidebar();
        };

        overlay.addEventListener('click', overlayCloseHandler);
        if (supportsPointerEvents) {
            overlay.addEventListener('pointerdown', overlayCloseHandler);
        } else {
            overlay.addEventListener('touchstart', overlayCloseHandler, { passive: false });
        }
    }

    sidebarLinks.forEach((link) => {
        link.addEventListener('click', () => {
            if (isMobileViewport()) {
                window.setTimeout(closeSidebar, 10);
            }
        });
    });

    if (layout && nav) {
        layout.addEventListener('click', (event) => {
            if (!isMobileViewport() || !isSidebarOpen()) {
                return;
            }

            if (shouldIgnoreOutsideTap(event.target)) {
                return;
            }

            closeSidebar();
        });
    }

    if (supportsPointerEvents) {
        document.addEventListener('pointerdown', handleOutsideInteraction, true);
    } else {
        document.addEventListener('touchstart', handleOutsideInteraction, true);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isMobileViewport() && isSidebarOpen()) {
            closeSidebar();
        }
    });

    window.addEventListener('resize', syncSidebarState);

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', (event) => {
            event.preventDefault();
            toggleSidebar();
        });
    }

    syncSidebarState();
});
