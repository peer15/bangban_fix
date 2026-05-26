import './theme';

function initMobileSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (!sidebar || !overlay) {
        return;
    }

    const open = () => {
        sidebar.classList.add('is-open');
        overlay.classList.remove('hidden');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('sidebar-open');
    };

    const close = () => {
        sidebar.classList.remove('is-open');
        overlay.classList.add('hidden');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('sidebar-open');
    };

    const toggle = () => {
        if (sidebar.classList.contains('is-open')) {
            close();
        } else {
            open();
        }
    };

    window.toggleAppSidebar = toggle;
    window.closeAppSidebar = close;

    overlay.addEventListener('click', close);

    document.querySelectorAll('[data-sidebar-close]').forEach((el) => {
        el.addEventListener('click', close);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            close();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            close();
        }
    });
}

document.addEventListener('DOMContentLoaded', initMobileSidebar);
